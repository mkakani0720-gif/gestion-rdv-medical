<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;


class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_rendez_vous',
        'heure_debut',
        'heure_fin',
        'motif',
        'statut',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin(): BelongsTo
    {
        return $this->belongsTo(Medecin::class);
    }

    // Date et heure de début du rendez-vous
    public function debut(): Carbon
    {
        return Carbon::parse(substr($this->date_rendez_vous, 0, 10) . ' ' . $this->heure_debut);
    }

    public function estPasse(): bool
    {
        return $this->debut()->isPast();
    }

    // En attente ou accepté, et pas encore commencé
    public function estAVenir(): bool
    {
        return in_array($this->statut, ['en_attente', 'accepte']) && !$this->estPasse();
    }

    // Statut affiché : une demande restée sans réponse après sa date est expirée
    public function statutAffiche(): string
    {
        return $this->statut === 'en_attente' && $this->estPasse() ? 'expire' : $this->statut;
    }
}
