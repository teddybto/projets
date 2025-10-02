<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Affectation;
use App\Models\Stage;

class AuthController extends Controller
{
    // Afficher le formulaire de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traitement du login
    public function login(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirection selon le rôle
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('dashboard.index');
            } elseif ($user->role === 'enseignant') {
                return redirect()->route('dashboard.index'); // On gérera le filtrage dans le dashboard
            } elseif ($user->role === 'etudiant') {
                return redirect()->route('dashboard.index'); // On gérera le filtrage dans le dashboard
            }
        }

        return back()->withErrors([
            'email' => 'Les identifiants sont invalides.',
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
