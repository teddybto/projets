@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier Étudiant</h1>
    <form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $etudiant->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ $etudiant->prenom }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $etudiant->email }}">
        </div>
        <div class="mb-3">
            <label>Numéro Étudiant</label>
            <input type="text" name="num_etudiant" class="form-control" value="{{ $etudiant->num_etudiant }}" required>
        </div>
        <button class="btn btn-primary">Modifier</button>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection
