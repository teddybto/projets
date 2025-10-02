@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">➕ Ajouter un Étudiant</h4>
                </div>

                <div class="card-body">
                    {{-- Affichage des erreurs --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('etudiants.store') }}" method="POST">
                        @csrf

                        {{-- Champs sur une ligne --}}
                        <div class="row mb-3 align-items-center">
                            <div class="col-md-1 text-end">
                                <label for="nom" class="form-label mb-0">Nom *</label>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
                            </div>

                            <div class="col-md-1 text-end">
                                <label for="prenom" class="form-label mb-0">Prénom</label>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}">
                            </div>

                            <div class="col-md-1 text-end">
                                <label for="email" class="form-label mb-0">Email</label>
                            </div>
                            <div class="col-md-3">
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2 text-end">
                                <label for="num_etudiant" class="form-label mb-0">Numéro Étudiant *</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="num_etudiant" id="num_etudiant" class="form-control" value="{{ old('num_etudiant') }}" required>
                            </div>
                        </div>

                        {{-- Boutons centrés en bas --}}
                        <div class="text-center mt-4">
                            <a href="{{ route('dashboard.index') }}" class="btn btn-secondary me-2">⬅️ Retour</a>
                            <button type="submit" class="btn btn-success">Enregistrer ✅</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
