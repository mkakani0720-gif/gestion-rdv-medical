<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\Specialite;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'Médecins' => Medecin::count(),
            'Patients' => Patient::count(),
            'Spécialités' => Specialite::count(),
            'Rendez-vous' => RendezVous::count(),
        ];

        $parStatut = RendezVous::selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('admin.dashboard', compact('stats', 'parStatut'));
    }

    // Tous les rendez-vous (lecture seule)
    public function rendezVous(Request $request)
    {
        $statut = $request->query('statut');

        $rendezVous = RendezVous::with('patient.user', 'medecin.user')
            ->when($statut, fn ($query) => $query->where('statut', $statut))
            ->orderByDesc('date_rendez_vous')
            ->orderByDesc('heure_debut')
            ->paginate(15)
            ->withQueryString();

        return view('admin.rendez_vous', compact('rendezVous', 'statut'));
    }

    public function medecin()
    {
        return view('medecin.dashboard');
    }

    public function patient()
    {
        return view('patient.dashboard');
    }
}
