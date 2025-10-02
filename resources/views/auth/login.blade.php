<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { display:flex; justify-content:center; align-items:center; height:100vh; font-family:sans-serif; background:#f0f0f0; }
        form { background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.2); width:300px; }
        input { width:100%; margin:10px 0; padding:8px; border-radius:5px; border:1px solid #ccc; }
        button { width:100%; padding:10px; background:#1abc9c; border:none; color:#fff; border-radius:5px; cursor:pointer; }
        button:hover { background:#16a085; }
        .error { color:red; font-size:14px; margin-top:5px; }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <h2>Connexion</h2>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        @error('email')<div class="error">{{ $message }}</div>@enderror

        <input type="password" name="password" placeholder="Mot de passe" required>
        @error('password')<div class="error">{{ $message }}</div>@enderror

        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
