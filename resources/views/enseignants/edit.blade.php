@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier Enseignant</h1>
    <form action="{{ route('enseignants.update', $enseignant->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $enseignant->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ $enseignant->prenom }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $enseignant->email }}">
        </div>
        <button class="btn btn-primary">Modifier</button>
        <a href="{{ route('enseignants.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection
