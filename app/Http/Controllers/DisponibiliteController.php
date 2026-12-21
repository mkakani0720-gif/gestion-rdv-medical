<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disponibilite;

class DisponibiliteController extends Controller
{
    public function index($medecinId)
    {
        $disponibilites = Disponibilite::where('medecin_id', $medecinId)
            ->where('active', true)
            ->get();

        return response()->json($disponibilites);
    }
    public function mesDisponibilites()
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403);
        }

        $disponibilites = $medecin->disponibilites()
            ->where('active', true)
            ->get();

        return view('medecin.disponibilites.index', compact('disponibilites'));
    }

    // Ajouter une disponibilité
    public function store(Request $request)
    {
        $request->validate([
            'jour_semaine' => 'required|integer|min:0|max:6',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ]);

        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403);
        }
        
        $conflit = $medecin->disponibilites()
            ->where('jour_semaine', $request->jour_semaine)
            ->where('active', true)
            ->where('heure_debut', '<', $request->heure_fin)
            ->where('heure_fin', '>', $request->heure_debut)
            ->exists();

        if ($conflit) {
             return back()->withErrors([
                 'heure_debut' => 'Cette période chevauche une disponibilité existante.'
            ])->withInput();
        }

        $medecin->disponibilites()->create([
            'jour_semaine' => $request->jour_semaine,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'active' => true,
        ]);

        return redirect()->route('medecin.disponibilites.index')
            ->with('success', 'Disponibilité ajoutée avec succès.');
    }

    // Supprimer une disponibilité appartenant au médecin connecté
    public function destroy($id)
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403);
        }

        $disponibilite = $medecin->disponibilites()->findOrFail($id);

        // Refuser la suppression si des rendez-vous à venir sont dans cette plage
        $concernes = $medecin->rendezVous()
            ->whereIn('statut', ['en_attente', 'accepte'])
            ->get()
            ->filter(function ($rdv) use ($disponibilite) {
                return !$rdv->estPasse()
                    && $rdv->debut()->dayOfWeek == $disponibilite->jour_semaine
                    && substr($rdv->heure_debut, 0, 5) < substr($disponibilite->heure_fin, 0, 5)
                    && substr($rdv->heure_fin, 0, 5) > substr($disponibilite->heure_debut, 0, 5);
            })
            ->count();

        if ($concernes > 0) {
            return back()->with(
                'error',
                "Suppression impossible : $concernes rendez-vous à venir dans cette plage. Refusez-les ou annulez-les d'abord."
            );
        }

        $disponibilite->delete();

        return redirect()->route('medecin.disponibilites.index')
            ->with('success', 'Disponibilité supprimée avec succès.');
    }
}
