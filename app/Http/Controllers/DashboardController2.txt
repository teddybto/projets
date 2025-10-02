<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Stage;
use App\Models\Affectation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Affiche le dashboard selon le rôle
    public function index()
    {
        $user = Auth::user();
        $role = $user->role; // 'admin', 'enseignant', 'etudiant'

        // Initialisation des collections pour éviter les erreurs
        $etudiants = collect();
        $enseignants = collect();
        $stages = collect();
        $affectations = collect();

        // ADMIN : toutes les données
        if ($role === 'admin') {
            $etudiants = Etudiant::all();
            $enseignants = Enseignant::all();
            $stages = Stage::all();
            $affectations = Affectation::with(['etudiant', 'enseignant', 'stage'])->get();
        }

        // ENSEIGNANT : ses étudiants et ses affectations
        if ($role === 'enseignant' && $user->enseignant) {
            $enseignantId = $user->enseignant->id;

            $etudiants = Etudiant::whereHas('affectations', function($q) use ($enseignantId) {
                $q->where('enseignant_id', $enseignantId);
            })->get();

            $enseignants = collect([$user->enseignant]);

            $stages = Stage::whereHas('affectations', function($q) use ($enseignantId) {
                $q->where('enseignant_id', $enseignantId);
            })->get();

            $affectations = Affectation::with(['etudiant', 'enseignant', 'stage'])
                                ->where('enseignant_id', $enseignantId)
                                ->get();
        }

        // ETUDIANT : ses stages et affectations
        if ($role === 'etudiant' && $user->etudiant) {
            $etudiantId = $user->etudiant->id;

            $etudiants = collect([$user->etudiant]);

            $stages = Stage::whereHas('affectations', function($q) use ($etudiantId) {
                $q->where('etudiant_id', $etudiantId);
            })->get();

            $affectations = Affectation::with(['etudiant', 'enseignant', 'stage'])
                                ->where('etudiant_id', $etudiantId)
                                ->get();
        }

        return view('dashboard.index', compact('etudiants','enseignants','stages','affectations','role'));
    }

    // Fournit les données pour les graphiques
    public function chartsData()
    {
        $user = Auth::user();
        $role = $user->role;

        $affectations = Affectation::with(['stage','enseignant']);

        if ($role === 'enseignant' && $user->enseignant) {
            $affectations = $affectations->where('enseignant_id', $user->enseignant->id);
        }

        if ($role === 'etudiant' && $user->etudiant) {
            $affectations = $affectations->where('etudiant_id', $user->etudiant->id);
        }

        $affectations = $affectations->get();

        $bySubject = $affectations->groupBy(fn($a) => $a->stage->sujet ?? 'Sans sujet')->map->count();
        $byPlace   = $affectations->groupBy(fn($a) => $a->stage->lieu ?? 'Sans lieu')->map->count();
        $byTeacher = $affectations->groupBy(fn($a) => $a->enseignant->nom ?? 'Sans nom')->map->count();

        return response()->json([
            'bySubject' => $bySubject,
            'byPlace'   => $byPlace,
            'byTeacher' => $byTeacher
        ]);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
