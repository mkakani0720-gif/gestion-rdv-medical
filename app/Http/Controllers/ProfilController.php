<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $regles = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ];

        if ($user->role === 'patient') {
            $regles += [
                'telephone' => 'nullable|string|max:20',
                'date_naissance' => 'nullable|date|before:today',
                'adresse' => 'nullable|string|max:255',
            ];
        } elseif ($user->role === 'medecin') {
            $regles += [
                'telephone' => 'nullable|string|max:20',
                'adresse_cabinet' => 'nullable|string|max:255',
            ];
        }

        $donnees = $request->validate($regles);

        DB::transaction(function () use ($user, $donnees) {
            $user->update([
                'name' => $donnees['name'],
                'email' => $donnees['email'],
            ]);

            $fiche = match ($user->role) {
                'patient' => $user->patient,
                'medecin' => $user->medecin,
                default => null,
            };

            $fiche?->update(collect($donnees)->except(['name', 'email'])->all());
        });

        return back()->with('success', 'Profil mis à jour.');
    }

    public function password(Request $request)
    {
        $donnees = $request->validate([
            'mot_de_passe_actuel' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $request->user()->update([
            'password' => Hash::make($donnees['password']),
        ]);

        return back()->with('success', 'Mot de passe modifié.');
    }
}
