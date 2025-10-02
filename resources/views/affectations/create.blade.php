@extends('layouts.app')

@section('content')
<h2>➕ Ajouter une Affectation</h2>

<form action="{{ route('affectations.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Étudiant</label>
        <select name="etudiant_id" class="form-control" required>
            <option value="">-- Sélectionner un étudiant --</option>
            @foreach($etudiants as $e)
                <option value="{{ $e->id }}">{{ $e->nom }} {{ $e->prenom }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Stage</label>
        <select name="stage_id" class="form-control" required>
            <option value="">-- Sélectionner un stage --</option>
            @foreach($stages as $s)
                <option value="{{ $s->id }}">{{ $s->name }} - {{ $s->sujet }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Encadrant</label>
        <select name="enseignant_id" class="form-control" required>
            <option value="">-- Sélectionner un encadrant --</option>
            @foreach($enseignants as $t)
                <option value="{{ $t->id }}">{{ $t->nom }} {{ $t->prenom }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success mt-3">Ajouter Affectation</button>
    <a href="{{ route('dashboard.index') }}" class="btn btn-secondary mt-3">Annuler</a>
</form>
@endsection
