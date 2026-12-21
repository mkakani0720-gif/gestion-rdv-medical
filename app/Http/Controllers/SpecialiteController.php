<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialite;

class SpecialiteController extends Controller
{
    // Liste publique des spécialités
    public function index()
    {
        $specialites = Specialite::all();

        return view('specialites.index', compact('specialites'));
    }

    // Liste des spécialités pour la gestion administrative
    public function adminIndex()
    {
        $specialites = Specialite::all();

        return view('specialites.index', compact('specialites'));
    }

    // Formulaire d'ajout
    public function create()
    {
        return view('specialites.create');
    }

    // Ajouter une spécialité
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom',
            'description' => 'nullable|string',
        ]);

        Specialite::create([
            'nom' => $request->nom,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.specialites.index')
            ->with('success', 'Spécialité ajoutée avec succès.');
    }

    // Formulaire de modification
    public function edit($id)
    {
        $specialite = Specialite::findOrFail($id);

        return view('specialites.edit', compact('specialite'));
    }

    // Modifier une spécialité
    public function update(Request $request, $id)
    {
        $specialite = Specialite::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom,' . $id,
            'description' => 'nullable|string',
        ]);

        $specialite->update([
            'nom' => $request->nom,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.specialites.index')
            ->with('success', 'Spécialité modifiée avec succès.');
    }

    // Supprimer une spécialité
    public function destroy($id)
    {
        $specialite = Specialite::findOrFail($id);

        if ($specialite->medecins()->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer cette spécialité car elle est utilisée par des médecins.'
            );
        }

        $specialite->delete();

        return redirect()->route('admin.specialites.index')
            ->with('success', 'Spécialité supprimée avec succès.');
    }
}
