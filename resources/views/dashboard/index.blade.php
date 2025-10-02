@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Tableau de bord ({{ ucfirst($role) }})</h1>

    {{-- ADMIN --}}
    @if($role === 'admin')
        {{-- Étudiants --}}
        <div class="mb-4">
            <h3>Étudiants</h3>
            <a href="{{ route('etudiants.create') }}" class="btn btn-primary mb-2">➕ Ajouter Étudiant</a>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                        <tr>
                            <td>{{ $etudiant->nom }}</td>
                            <td>{{ $etudiant->email }}</td>
                            <td>
                                <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-sm btn-warning">✏️</a>
                                <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet étudiant ?')">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Enseignants --}}
        <div class="mb-4">
            <h3>Enseignants</h3>
            <a href="{{ route('enseignants.create') }}" class="btn btn-primary mb-2">➕ Ajouter Enseignant</a>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enseignants as $enseignant)
                        <tr>
                            <td>{{ $enseignant->nom }}</td>
                            <td>{{ $enseignant->email }}</td>
                            <td>
                                <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="btn btn-sm btn-warning">✏️</a>
                                <form action="{{ route('enseignants.destroy', $enseignant->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet enseignant ?')">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Stages --}}
        <div class="mb-4">
            <h3>Stages</h3>
            <a href="{{ route('stages.create') }}" class="btn btn-primary mb-2">➕ Ajouter Stage</a>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Sujet</th>
                        <th>Lieu</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stages as $stage)
                        <tr>
                            <td>{{ $stage->sujet }}</td>
                            <td>{{ $stage->lieu }}</td>
                            <td>
                                <a href="{{ route('stages.edit', $stage->id) }}" class="btn btn-sm btn-warning">✏️</a>
                                <form action="{{ route('stages.destroy', $stage->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce stage ?')">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Affectations --}}
        <div class="mb-4">
            <h3>Affectations</h3>
            <a href="{{ route('affectations.create') }}" class="btn btn-primary mb-2">➕ Nouvelle Affectation</a>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Enseignant</th>
                        <th>Stage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($affectations as $affectation)
                        <tr>
                            <td>{{ $affectation->etudiant->nom ?? 'Non défini' }}</td>
                            <td>{{ $affectation->enseignant->nom ?? 'Non défini' }}</td>
                            <td>{{ $affectation->stage->sujet ?? 'Non défini' }}</td>
                            <td>
                                <a href="{{ route('affectations.edit', $affectation->id) }}" class="btn btn-sm btn-warning">✏️</a>
                                <form action="{{ route('affectations.destroy', $affectation->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette affectation ?')">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- ENSEIGNANT --}}
    @if($role === 'enseignant')
        <h3>Mes Affectations</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Stage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($affectations as $affectation)
                    <tr>
                        <td>{{ $affectation->etudiant->nom ?? 'Non défini' }}</td>
                        <td>{{ $affectation->stage->sujet ?? 'Non défini' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ETUDIANT --}}
    @if($role === 'etudiant')
        <h3>Mon Affectation</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Enseignant</th>
                    <th>Stage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($affectations as $affectation)
                    <tr>
                        <td>{{ $affectation->enseignant->nom ?? 'Non défini' }}</td>
                        <td>{{ $affectation->stage->sujet ?? 'Non défini' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
