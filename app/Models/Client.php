<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['nom'];

    public function projets()
    {
        return $this->hasMany(Projet::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}