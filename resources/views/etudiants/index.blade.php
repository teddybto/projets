@extends('layouts.app')

@section('content')
<div class="container">
    <h1>➕ Ajouter un Étudiant</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('etudiants.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label for="num_etudiant" class="form-label">Numéro Étudiant *</label>
            <input type="text" name="num_etudiant" id="num_etudiant" class="form-control" value="{{ old('num_etudiant') }}" required>
        </div>

        <p class="text-muted">
            Le mot de passe sera généré automatiquement : première lettre du nom en majuscule + prénom en minuscules (sans accents).
        </p>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
