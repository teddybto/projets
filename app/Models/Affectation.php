<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Affectation extends Model
{
    use HasFactory;

    protected $fillable = ['etudiant_id','enseignant_id','stage_id'];

    // Étudiant (user avec role='etudiant')
    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    // Enseignant (user avec role='enseignant')
    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    // Stage
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}
