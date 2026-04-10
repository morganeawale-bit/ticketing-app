<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    protected $fillable = [
        'client_id', 'ref', 'nom', 'description',
        'collaborateur_nom', 'heures_total',
        'heures_consomme', 'taux_horaire'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getHeuresRestantesAttribute()
    {
        return $this->heures_total - $this->heures_consomme;
    }

    public function getPourcentageAttribute()
    {
        if ($this->heures_total == 0) return 0;
        return round(($this->heures_consomme / $this->heures_total) * 100);
    }
}