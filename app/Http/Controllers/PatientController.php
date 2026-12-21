<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function show($id)
    {
        $patient = auth()->user()->patient;

        if (!$patient || $patient->id != $id) {
           abort(403);
        } 

        $patient->load('user', 'rendezVous.medecin.user');

        return view('patients.show', compact('patient'));
    }
}
