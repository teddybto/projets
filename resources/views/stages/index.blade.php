@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des stages</h1>

    <a href="{{ route('stages.create') }}" class="btn btn-primary mb-3">➕ Ajouter un stage</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Sujet</th>
                <th>Lieu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stages as $stage)
                <tr>
                    <td>{{ $stage->id }}</td>
                    <td>{{ $stage->name }}</td>
                    <td>{{ $stage->sujet }}</td>
                    <td>{{ $stage->lieu }}</td>
                    <td>
                        <a href="{{ route('stages.edit', $stage->id) }}" class="btn btn-sm btn-warning">✏️</a>
                        <form action="{{ route('stages.destroy', $stage->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce stage ?')">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            @if($stages->isEmpty())
                <tr><td colspan="5">Aucun stage trouvé.</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
