<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialite;


class SpecialiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $specialites = [
            [
                'nom' => 'Cardiologie',
                'description' => 'Specialite des maladies du coeur',
            ],
            [
                'nom' => 'Dermatologie',
                'description' => 'Specialite des maladies de la peau',
            ],
            [
                'nom' => 'Pediatrie',
                'description' => 'Specialite medicale des enfants',
            ],
            [
                'nom' => 'Ophtalmologie',
                'description' => 'Specialite des maladies des yeux',
            ],
            [
                'nom' => 'Dentisterie',
                'description' => 'Specialite des soins dentaires',
            ],
            [
                'nom' => 'Gynecologie',
                'description' => 'Specialite de la sante feminine',
            ],
        ];

        foreach ($specialites as $specialite) {
            Specialite::firstOrCreate(
                ['nom' => $specialite['nom']],
                ['description' => $specialite['description']]
            );
        }
    }
    
}
