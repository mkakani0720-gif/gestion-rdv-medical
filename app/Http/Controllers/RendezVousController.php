<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RendezVous;
use App\Models\Medecin;
use App\Models\Patient;
use App\Notifications\StatutRendezVousModifie;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RendezVousController extends Controller
{
    // Duree fixe de chaque rendez-vous : 60 minutes
    private const DUREE_RENDEZ_VOUS = 60;


    // ========================================
    // 1. RENDEZ-VOUS DU PATIENT
    // ========================================

    public function index()
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403);
        }

        $tous = RendezVous::with('medecin.user', 'medecin.specialite')
            ->where('patient_id', $patient->id)
            ->orderBy('date_rendez_vous')
            ->orderBy('heure_debut')
            ->get();

        [$aVenir, $historique] = $tous->partition->estAVenir();
        $historique = $historique->reverse();

        return view('rendez_vous.index', compact('aVenir', 'historique'));
    }


    // ========================================
    // 2. FORMULAIRE DE RESERVATION
    // ========================================

    public function create()
    {
        $medecins = Medecin::with([
            'user',
            'specialite'
        ])->get();

        return view('rendez_vous.create', compact('medecins'));
    }


    // ========================================
    // 3. RECUPERER LES CRENEAUX DISPONIBLES
    // ========================================

    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'date_rendez_vous' => 'required|date|after_or_equal:today',
        ]);

        $slots = $this->getAvailableSlots(
            $validated['medecin_id'],
            $validated['date_rendez_vous']
        );

        return response()->json($slots);
    }


    // ========================================
    // 4. GENERER LES CRENEAUX DE 60 MINUTES
    // ========================================

    private function getAvailableSlots($medecinId, $date)
    {
        // Convertir la date
        $dateCarbon = Carbon::parse($date);

        // Jour de la semaine : 0 = dimanche, 6 = samedi
        $jourSemaine = $dateCarbon->dayOfWeek;

        // Recuperer les disponibilites actives du medecin
        $disponibilites = DB::table('disponibilites')
            ->where('medecin_id', $medecinId)
            ->where('jour_semaine', $jourSemaine)
            ->where('active', true)
            ->orderBy('heure_debut')
            ->get();

        // Tableau des creneaux disponibles
        $slots = [];

        foreach ($disponibilites as $disponibilite) {

            // Heure de debut de disponibilite
            $debut = Carbon::parse(
                $date . ' ' . $disponibilite->heure_debut
            );

            // Heure de fin de disponibilite
            $fin = Carbon::parse(
                $date . ' ' . $disponibilite->heure_fin
            );

            // Verifier que la disponibilite est correcte
            if ($fin->lessThanOrEqualTo($debut)) {
                continue;
            }

            // Generer les creneaux de 60 minutes
            while (
                $debut->copy()
                    ->addMinutes(self::DUREE_RENDEZ_VOUS)
                    ->lte($fin)
            ) {

                $heureDebut = $debut->format('H:i:s');

                $heureFin = $debut->copy()
                    ->addMinutes(self::DUREE_RENDEZ_VOUS)
                    ->format('H:i:s');


                // Verifier si le creneau est dans le futur
                $debutDateTime = Carbon::parse(
                    $date . ' ' . $heureDebut
                );

                if ($debutDateTime->isFuture()) {

                    // Verifier si le creneau est deja reserve
                    $occupe = RendezVous::where(
                        'medecin_id',
                        $medecinId
                    )
                    ->whereDate('date_rendez_vous', $date)
                    ->whereIn('statut', [
                        'en_attente',
                        'accepte'
                    ])
                    ->where('heure_debut', '<', $heureFin)
                    ->where('heure_fin', '>', $heureDebut)
                    ->exists();


                    // Ajouter le creneau s'il est libre
                    if (!$occupe) {

                        $cle = $debutDateTime->format('H:i');

                        $slots[$cle] = [
                            'heure_debut' => $debutDateTime->format('H:i'),
                            'heure_fin' => $debut->copy()
                                ->addMinutes(self::DUREE_RENDEZ_VOUS)
                                ->format('H:i'),
                        ];
                    }
                }

                // Passer au creneau suivant
                $debut->addMinutes(self::DUREE_RENDEZ_VOUS);
            }
        }

        // Trier les creneaux par heure
        ksort($slots);

        // Retourner un tableau simple
        return array_values($slots);
    }


    // ========================================
    // 5. ENREGISTRER UN RENDEZ-VOUS
    // ========================================

    public function store(Request $request)
    {
        // Valider les donnees envoyees par le formulaire
        $validated = $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'date_rendez_vous' => 'required|date|after_or_equal:today',
            'heure_debut' => 'required|date_format:H:i',
            'motif' => 'nullable|string|max:1000',
        ]);


        // Recuperer le patient connecte
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403);
        }


        // Transaction pour proteger l'enregistrement
        DB::transaction(function () use ($validated, $patient) {

            // Verrouiller le medecin pendant la reservation
            $medecin = Medecin::where(
                'id',
                $validated['medecin_id']
            )
            ->lockForUpdate()
            ->firstOrFail();


            // Calculer automatiquement l'heure de fin
            $debut = Carbon::parse(
                $validated['date_rendez_vous'] . ' ' .
                $validated['heure_debut']
            );

            $fin = $debut->copy()
                ->addMinutes(self::DUREE_RENDEZ_VOUS);

            $heureFin = $fin->format('H:i:s');


            // Recalculer les creneaux disponibles
            // pour verifier que le choix est toujours valide
            $slots = $this->getAvailableSlots(
                $medecin->id,
                $validated['date_rendez_vous']
            );


            // Verifier si l'heure choisie existe dans la liste
            $creneauValide = collect($slots)->contains(
                function ($slot) use ($validated) {

                    return $slot['heure_debut'] ===
                        $validated['heure_debut'];

                }
            );


            // Refuser si le creneau n'est plus disponible
            if (!$creneauValide) {

                throw ValidationException::withMessages([
                    'heure_debut' =>
                        'Ce creneau n’est plus disponible. Choisissez une autre heure.',
                ]);
            }


            // Un patient ne peut pas avoir deux rendez-vous en meme temps
            Patient::whereKey($patient->id)->lockForUpdate()->first();

            $dejaPris = $patient->rendezVous()
                ->whereDate('date_rendez_vous', $validated['date_rendez_vous'])
                ->whereIn('statut', ['en_attente', 'accepte'])
                ->where('heure_debut', '<', $heureFin)
                ->where('heure_fin', '>', $debut->format('H:i:s'))
                ->exists();

            if ($dejaPris) {
                throw ValidationException::withMessages([
                    'heure_debut' =>
                        'Vous avez deja un rendez-vous a cette heure.',
                ]);
            }


            // Creer le rendez-vous
            $patient->rendezVous()->create([

                'medecin_id' => $medecin->id,

                'date_rendez_vous' =>
                    $validated['date_rendez_vous'],

                'heure_debut' =>
                    $validated['heure_debut'],

                'heure_fin' => $heureFin,

                'motif' => $validated['motif'] ?? null,

                'statut' => 'en_attente',

            ]);

        });


        // Redirection apres reservation
        return redirect()
            ->route('rendez-vous.index')
            ->with('success', 'Rendez-vous reserve avec succes.');
    }


    // ========================================
    // 6. RENDEZ-VOUS DU MEDECIN
    // ========================================

    public function medecinIndex()
    {
        $medecin = Auth::user()->medecin;

        if (!$medecin) {
            abort(403);
        }

        $tous = RendezVous::with('patient.user')
            ->where('medecin_id', $medecin->id)
            ->orderBy('date_rendez_vous')
            ->orderBy('heure_debut')
            ->get();

        [$aVenir, $autres] = $tous->partition->estAVenir();

        // Consultations acceptées dont l'heure est passée : à marquer comme terminées
        [$aCloturer, $historique] = $autres->partition(
            fn ($rdv) => $rdv->statut === 'accepte'
        );
        $historique = $historique->reverse();

        return view(
            'medecin.rendez_vous.index',
            compact('aVenir', 'aCloturer', 'historique')
        );
    }


    // ========================================
    // 7. ACCEPTER, REFUSER, ANNULER OU TERMINER
    // ========================================

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'statut' => 'required|in:accepte,refuse,annule,termine',
        ]);


        $medecin = Auth::user()->medecin;

        if (!$medecin) {
            abort(403);
        }


        // Recuperer uniquement les rendez-vous de ce medecin
        $rendezVous = RendezVous::where(
            'medecin_id',
            $medecin->id
        )->findOrFail($id);


        $nouveau = $validated['statut'];

        // Changements autorises selon l'etat actuel et la date
        $autorise = match ($nouveau) {
            'accepte', 'refuse' => $rendezVous->statut === 'en_attente' && !$rendezVous->estPasse(),
            'annule' => $rendezVous->statut === 'accepte' && !$rendezVous->estPasse(),
            'termine' => $rendezVous->statut === 'accepte' && $rendezVous->estPasse(),
        };

        if (!$autorise) {

            return back()->with(
                'error',
                'Ce changement de statut n’est pas possible pour ce rendez-vous.'
            );

        }


        // Modifier le statut
        $rendezVous->update([
            'statut' => $nouveau,
        ]);


        // Prevenir le patient par email
        if ($nouveau !== 'termine') {
            try {
                $rendezVous->patient->user->notify(new StatutRendezVousModifie($rendezVous));
            } catch (\Throwable $e) {
                // Un probleme d'email ne doit pas bloquer l'action
                report($e);
            }
        }


        return back()->with(
            'success',
            'Statut du rendez-vous modifie.'
        );
    }


    // ========================================
    // 8. ANNULER UN RENDEZ-VOUS
    // ========================================

    public function cancel($id)
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403);
        }


        // Recuperer uniquement les rendez-vous du patient connecte
        $rendezVous = RendezVous::where(
            'patient_id',
            $patient->id
        )->findOrFail($id);


        // Seuls les rendez-vous en attente peuvent etre annules
        if (!$rendezVous->estAVenir()) {

            return back()->with(
                'error',
                'Seuls les rendez-vous a venir peuvent etre annules.'
            );

        }


        // Modifier le statut en annule
        $rendezVous->update([
            'statut' => 'annule',
        ]);


        return back()->with(
            'success',
            'Rendez-vous annule avec succes.'
        );
    }

}
