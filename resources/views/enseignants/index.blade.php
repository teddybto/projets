@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Enseignants</h1>
    <a href="{{ route('enseignants.create') }}" class="btn btn-primary mb-3">➕ Ajouter Enseignant</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enseignants as $enseignant)
                <tr>
                    <td>{{ $enseignant->nom }}</td>
                    <td>{{ $enseignant->prenom }}</td>
                    <td>{{ $enseignant->email }}</td>
                    <td>
                        <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="btn btn-warning btn-sm">✏️</a>
                        <form action="{{ route('enseignants.destroy', $enseignant->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet enseignant ?')">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
