<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Stages</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { margin:0; padding:0; font-family: 'Segoe UI', sans-serif; background: #f4f6f9; color: #2c3e50; }
        .header { background:#1abc9c; color:#fff; padding:20px 30px; text-align:center; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        .header h1 { margin-bottom:5px; }
        .header span { font-size:14px; color:#ecf0f1; }
        .cards-container { display:flex; flex-wrap:wrap; gap:20px; padding:20px; justify-content:center; }
        .card { background:#fff; flex:1 1 200px; max-width:250px; padding:20px; border-radius:10px; text-align:center; box-shadow:0 2px 8px rgba(0,0,0,0.1); transition:0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow:0 4px 12px rgba(0,0,0,0.15); }
        .card h3 { margin-bottom:10px; font-size:16px; color:#16a085; }
        .card p { font-size:24px; font-weight:bold; color:#34495e; }
        .table-container { padding:0 20px 30px 20px; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        table thead { background:#16a085; color:#fff; }
        table th, table td { padding:12px 10px; border-bottom:1px solid #eee; text-align:left; }
        table tr:hover { background:#f1f1f1; }
        table a, table button { background:none; border:none; color:#16a085; cursor:pointer; margin-right:5px; }
        table a:hover, table button:hover { text-decoration:underline; }
        .btn { padding:10px 15px; border:none; border-radius:6px; cursor:pointer; background:#16a085; color:#fff; transition:0.3s; }
        .btn:hover { background:#1abc9c; }
        section { margin-bottom:40px; }
        section h2 { margin-bottom:15px; color:#2c3e50; border-left:4px solid #16a085; padding-left:10px; }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>Gestion des Stages</h1>
        <span>Utilisateur : {{ auth()->user()->name }} | Rôle : {{ ucfirst(auth()->user()->role) }}</span>
    </div>

    <!-- Cartes du dashboard pour l'admin -->
    <div class="cards-container">
    @php 
        $role = auth()->user()->role; 
    @endphp

    @if($role == 'admin')
        <div class="card">
            <h3>Étudiants</h3>
            <p>{{ isset($etudiants) ? $etudiants->count() : 0 }}</p>
        </div>
        <div class="card">
            <h3>Enseignants</h3>
            <p>{{ isset($enseignants) ? $enseignants->count() : 0 }}</p>
        </div>
        <div class="card">
            <h3>Stages</h3>
            <p>{{ isset($stages) ? $stages->count() : 0 }}</p>
        </div>
        <div class="card">
            <h3>Affectations</h3>
            <p>{{ isset($affectations) ? $affectations->count() : 0 }}</p>
        </div>
    @endif
</div>


    <!-- Contenu principal -->
    <div class="table-container">
        @yield('content')
    </div>

</body>
</html>
