<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'admin', 'enseignant', 'etudiant'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relation pour les enseignants
    public function affectationsEnseignant()
    {
        return $this->hasMany(Affectation::class, 'enseignant_id');
    }

    // Relation pour les étudiants
    public function affectationsEtudiant()
    {
        return $this->hasMany(Affectation::class, 'etudiant_id');
    }
}
