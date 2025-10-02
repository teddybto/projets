<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Stage;
use App\Models\Affectation;

class DashboardController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::all();
        $enseignants = Enseignant::all();
        $stages = Stage::all();
        $affectations = Affectation::with(['etudiant','enseignant','stage'])->get();

        return view('dashboard.index', compact('etudiants','enseignants','stages','affectations'));
    }

    public function chartsData()
    {
        $bySubject = Affectation::with('stage')
            ->get()
            ->groupBy(fn($a) => $a->stage->sujet ?? 'Sans sujet')
            ->map->count();

        $byPlace = Affectation::with('stage')
            ->get()
            ->groupBy(fn($a) => $a->stage->lieu ?? 'Sans lieu')
            ->map->count();

        $byTeacher = Affectation::with('enseignant')
            ->get()
            ->groupBy(fn($a) => $a->enseignant->nom ?? 'Sans nom')
            ->map->count();

        return response()->json([
            'bySubject' => $bySubject,
            'byPlace' => $byPlace,
            'byTeacher' => $byTeacher
        ]);
    }
}


