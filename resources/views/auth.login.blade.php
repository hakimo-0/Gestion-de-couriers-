<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORMVATF - Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="left-panel">
  <div class="brand">
    <span class="brand-name">ORMVATF</span>
  </div>
  <div class="left-content">
    <h1>Acces<br><span>Securise.</span></h1>
    <p>Gerez vos projets et votre profil dans un environnement professionnel et protege.</p>
  </div>
  <div class="stats-container">
    <div class="stat-item"><div class="stat-value"></div><div class="stat-label"></div></div>
    <div class="stat-item"><div class="stat-value"></div><div class="stat-label"></div></div>
    <div class="stat-item"><div class="stat-value"></div><div class="stat-label"></div></div>
  </div>
</div>

<div class="right-panel">
  <div class="login-container">
    <h2>Connexion</h2>
    <p class="subtitle">Heureux de vous revoir sur ORMVATF</p>

    {{-- Hna Blade bdl PHP pur --}}
    @if ($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label>Adresse Email</label>
        <input type="email" name="email" 
               placeholder="nom@exemple.com"
               value="{{ old('email') }}" required>
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="password" 
               placeholder="........" required>
      </div>
      
      <div class="options-row">
        <label class="remember-me">
            <input type="checkbox" name="remember"> Se souvenir de moi
        </label>
        <a href="#" class="forgot-link">Oublie ?</a>
      </div>

      <button type="submit" class="btn-primary">Entrer dans l'espace</button>
    </form>

    <div class="ui-divider">ou</div>
    
    <div class="footer-text">
      Nouveau ici ? <a href="{{ route('register') }}">Creer un compte</a>
    </div>
  </div>
</div>

</body>
</html>