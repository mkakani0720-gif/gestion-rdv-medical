<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                 ->constrained('patients')
                 ->restrictOnDelete();

            $table->foreignId('medecin_id')
                 ->constrained('medecins')
                 ->restrictOnDelete();

            $table->date('date_rendez_vous');
            $table->time('heure_debut');
            $table->time('heure_fin');

            $table->text('motif')->nullable();

            $table->string('statut')->default('en_attente');

            $table->timestamps();

            $table->index(['medecin_id', 'date_rendez_vous']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
