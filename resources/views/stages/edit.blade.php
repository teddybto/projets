@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le stage</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stages.update', $stage->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-2">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" value="{{ old('name', $stage->name) }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label for="sujet">Sujet</label>
            <input type="text" id="sujet" name="sujet" value="{{ old('sujet', $stage->sujet) }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label for="lieu">Lieu</label>
            <input type="text" id="lieu" name="lieu" value="{{ old('lieu', $stage->lieu) }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('stages.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
