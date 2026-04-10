<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'nom', 'prenom', 'email', 'date_naissance',
        'telephone', 'password', 'role', 'client_id', 'entreprise_demandee',
        'compte_valide'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'date_naissance' => 'date',
        'password'       => 'hashed',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isCollab(): bool { return $this->role === 'collaborateur'; }
    public function isClient(): bool { return $this->role === 'client'; }
}