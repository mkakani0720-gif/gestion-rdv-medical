<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class MotDePasseController extends Controller
{
    public function demande()
    {
        return view('auth.mot_de_passe_oublie');
    }

    public function envoyer(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);
        }

        // Même message que le compte existe ou non
        return back()->with('success', 'Si un compte existe avec cet email, un lien de réinitialisation a été envoyé.');
    }

    public function formulaire(Request $request, string $token)
    {
        return view('auth.reinitialiser', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reinitialiser(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $statut = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($statut !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Lien invalide ou expiré. Refaites une demande.']);
        }

        return redirect()->route('login')->with('success', 'Mot de passe réinitialisé. Connectez-vous.');
    }
}
