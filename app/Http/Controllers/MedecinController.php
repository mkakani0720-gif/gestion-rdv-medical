<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Medecin;
use App\Models\User;
use App\Models\Specialite;

class MedecinController extends Controller
{
    // Liste publique des médecins
    public function index(Request $request)
    {
        return $this->liste($request);
    }

    // Profil public d'un médecin
    public function show($id)
    {
        $medecin = Medecin::with(
            'user',
            'specialite',
            'disponibilites'
        )->findOrFail($id);

        return view('medecins.show', compact('medecin'));
    }

    // Liste des médecins pour la gestion administrative
    public function adminIndex(Request $request)
    {
        return $this->liste($request);
    }

    // Liste avec recherche par nom et filtre par spécialité
    private function liste(Request $request)
    {
        $recherche = trim((string) $request->query('q'));
        $specialiteId = $request->query('specialite');

        $medecins = Medecin::with('user', 'specialite')
            ->when($recherche !== '', fn ($query) => $query->whereHas(
                'user',
                fn ($user) => $user->where('name', 'like', "%{$recherche}%")
            ))
            ->when($specialiteId, fn ($query) => $query->where('specialite_id', $specialiteId))
            ->get();

        $specialites = Specialite::orderBy('nom')->get();

        return view('medecins.index', compact('medecins', 'specialites', 'recherche', 'specialiteId'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $specialites = Specialite::all();

        return view('medecins.create', compact('specialites'));
    }

    // Ajouter un médecin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'specialite_id' => 'required|exists:specialites,id',
            'telephone' => 'nullable|string|max:20',
            'adresse_cabinet' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'medecin',
            ]);

            Medecin::create([
                'user_id' => $user->id,
                'specialite_id' => $validated['specialite_id'],
                'telephone' => $validated['telephone'] ?? null,
                'adresse_cabinet' => $validated['adresse_cabinet'] ?? null,
            ]);
        });

        return redirect()->route('admin.medecins.index')
            ->with('success', 'Médecin ajouté avec succès.');
    }

    // Formulaire de modification
    public function edit($id)
    {
        $medecin = Medecin::with('user')->findOrFail($id);

        $specialites = Specialite::all();

        return view('medecins.edit', compact(
            'medecin',
            'specialites'
        ));
    }

    // Modifier un médecin
    public function update(Request $request, $id)
    {
        $medecin = Medecin::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $medecin->user_id,
            'password' => 'nullable|string|min:8|confirmed',
            'specialite_id' => 'required|exists:specialites,id',
            'telephone' => 'nullable|string|max:20',
            'adresse_cabinet' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($medecin, $validated) {

            $medecin->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (!empty($validated['password'])) {
                $medecin->user->update([
                    'password' => Hash::make($validated['password']),
                ]);
            }

            $medecin->update([
                'specialite_id' => $validated['specialite_id'],
                'telephone' => $validated['telephone'] ?? null,
                'adresse_cabinet' => $validated['adresse_cabinet'] ?? null,
            ]);
        });

        return redirect()->route('admin.medecins.index')
            ->with('success', 'Médecin modifié avec succès.');
    }

    // Supprimer un médecin
    public function destroy($id)
    {
        $medecin = Medecin::with('user')->findOrFail($id);

        if ($medecin->rendezVous()->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer ce médecin car il possède des rendez-vous.'
            );
        }

        $medecin->user->delete();

        return redirect()->route('admin.medecins.index')
            ->with('success', 'Médecin supprimé avec succès.');
    }
}
