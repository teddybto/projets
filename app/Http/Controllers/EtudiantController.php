<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        return view('etudiants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:etudiants,email',
            'num_etudiant' => 'required|string|unique:etudiants,num_etudiant'
        ]);

        // Générer le mot de passe automatiquement
        $mot_de_passe = $this->genererMotDePasse($request->nom, $request->prenom);

        Etudiant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'num_etudiant' => $request->num_etudiant,
            'password' => bcrypt($mot_de_passe),
        ]);

        return redirect()->route('etudiants.index')
                         ->with('success', "Étudiant ajouté. Mot de passe généré automatiquement : $mot_de_passe");
    }

    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:etudiants,email,' . $etudiant->id,
            'num_etudiant' => 'required|string|unique:etudiants,num_etudiant,' . $etudiant->id,
        ]);

        // Optionnel : régénérer le mot de passe si le nom/prénom change
        $mot_de_passe = $this->genererMotDePasse($request->nom, $request->prenom);

        $etudiant->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'num_etudiant' => $request->num_etudiant,
            'password' => bcrypt($mot_de_passe),
        ]);

        return redirect()->route('etudiants.index')
                         ->with('success', "Étudiant mis à jour. Nouveau mot de passe : $mot_de_passe");
    }

    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé');
    }

    // Méthode privée pour générer le mot de passe automatiquement
    private function genererMotDePasse($nom, $prenom)
    {
        $prenom = $prenom ?? '';

        // Supprime les accents et caractères spéciaux
        $prenom_sans_accents = iconv('UTF-8', 'ASCII//TRANSLIT', $prenom);
        $prenom_sans_accents = strtolower(preg_replace('/[^a-zA-Z]/', '', $prenom_sans_accents));

        return strtoupper(substr($nom, 0, 1)) . $prenom_sans_accents;
    }
}
