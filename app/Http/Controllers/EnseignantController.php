<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use Illuminate\Http\Request;

class EnseignantController extends Controller
{
    public function index()
    {
        $enseignants = Enseignant::all();
        return view('enseignants.index', compact('enseignants'));
    }

    public function create()
    {
        return view('enseignants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:enseignants,email',
        ]);

        // Générer mot de passe : première lettre du nom majuscule + prénom minuscule sans accent
        $prenom_sans_accent = iconv('UTF-8', 'ASCII//TRANSLIT', $request->prenom ?? '');
        $mot_de_passe = strtoupper(substr($request->nom, 0, 1)) . strtolower($prenom_sans_accent);

        Enseignant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => bcrypt($mot_de_passe),
        ]);

        return redirect()->route('enseignants.index')
                         ->with('success', "Enseignant ajouté. Mot de passe généré : $mot_de_passe");
    }

    public function edit(Enseignant $enseignant)
    {
        return view('enseignants.edit', compact('enseignant'));
    }

    public function update(Request $request, Enseignant $enseignant)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:enseignants,email,' . $enseignant->id,
        ]);

        // Régénérer mot de passe si tu veux
        $prenom_sans_accent = iconv('UTF-8', 'ASCII//TRANSLIT', $request->prenom ?? '');
        $mot_de_passe = strtoupper(substr($request->nom, 0, 1)) . strtolower($prenom_sans_accent);

        $enseignant->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => bcrypt($mot_de_passe),
        ]);

        return redirect()->route('enseignants.index')
                         ->with('success', "Enseignant modifié. Nouveau mot de passe : $mot_de_passe");
    }

    public function destroy(Enseignant $enseignant)
    {
        $enseignant->delete();
        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé');
    }
}
