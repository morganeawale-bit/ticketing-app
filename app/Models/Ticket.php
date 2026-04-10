<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'projet_id', 'titre', 'description', 'note_intervention',
        'statut', 'priorite', 'type_facturation',
        'temps_estime', 'temps_impute',
        'validation_client_statut', 'validation_client_commentaire',
        'validation_client_date',
        'collaborateur_id', 'note_refus_collab', 'statut_collab'
    ];

    protected $casts = [
        'validation_client_date' => 'datetime',
    ];

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

    public function collaborateur()
    {
        return $this->belongsTo(User::class, 'collaborateur_id');
    }

    public function getClientAttribute()
    {
        return $this->projet->client;
    }
}