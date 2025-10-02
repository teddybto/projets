@extends('layouts.app')

@section('content')
<h2>✏️ Modifier l'Affectation #{{ $affectation->id }}</h2>

<form action="{{ route('affectations.update', $affectation) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Étudiant</label>
        <select name="etudiant_id" class="form-control" required>
            <option value="">-- Sélectionner un étudiant --</option>
            @foreach($etudiants as $e)
                <option value="{{ $e->id }}" {{ $affectation->etudiant_id == $e->id ? 'selected' : '' }}>
                    {{ $e->nom }} {{ $e->prenom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Stage</label>
        <select name="stage_id" class="form-control" required>
            <option value="">-- Sélectionner un stage --</option>
            @foreach($stages as $s)
                <option value="{{ $s->id }}" {{ $affectation->stage_id == $s->id ? 'selected' : '' }}>
                    {{ $s->name }} - {{ $s->sujet }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Encadrant</label>
        <select name="enseignant_id" class="form-control" required>
            <option value="">-- Sélectionner un encadrant --</option>
            @foreach($enseignants as $t)
                <option value="{{ $t->id }}" {{ $affectation->enseignant_id == $t->id ? 'selected' : '' }}>
                    {{ $t->nom }} {{ $t->prenom }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary mt-3">Mettre à jour</button>
    <a href="{{ route('dashboard.index') }}" class="btn btn-secondary mt-3">Annuler</a>
</form>
@endsection
