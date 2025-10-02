<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Stage;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    // Affichage des affectations (Dashboard)
    public function index()
    {
        // Charger toutes les affectations avec relations
        $affectations = Affectation::with(['etudiant', 'enseignant', 'stage'])->get();
        $etudiants = Etudiant::all();
        $enseignants = Enseignant::all();
        $stages = Stage::all();

        return view('dashboard.index', compact('affectations','etudiants','enseignants','stages'));
    }

    // Formulaire création affectation (optionnel)
    public function create()
    {
        $etudiants = Etudiant::all();
        $enseignants = Enseignant::all();
        $stages = Stage::all();
        return view('affectations.create', compact('etudiants','enseignants','stages'));
    }

    // Stocker une nouvelle affectation
    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'stage_id' => 'required|exists:stages,id',
        ]);

        Affectation::create($request->only('etudiant_id', 'enseignant_id', 'stage_id'));

        return redirect()->route('dashboard.index')->with('success', 'Affectation créée !');
    }

    // Formulaire édition affectation
    public function edit(Affectation $affectation)
    {
        $etudiants = Etudiant::all();
        $enseignants = Enseignant::all();
        $stages = Stage::all();

        return view('affectations.edit', compact('affectation','etudiants','enseignants','stages'));
    }

    // Mettre à jour une affectation
    public function update(Request $request, Affectation $affectation)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'stage_id' => 'required|exists:stages,id',
        ]);

        $affectation->update($request->only('etudiant_id', 'enseignant_id', 'stage_id'));

        return redirect()->route('dashboard.index')->with('success', 'Affectation mise à jour !');
    }

    // Supprimer une affectation
    public function destroy(Affectation $affectation)
    {
        $affectation->delete();
        return redirect()->back()->with('success', 'Affectation supprimée !');
    }
}
