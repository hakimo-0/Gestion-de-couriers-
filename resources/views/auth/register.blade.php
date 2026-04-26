<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF - Inscription</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--primary:#4f46e5;--primary-dark:#3730a3;--bg:#f1f5f9;--white:#fff;--text:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--red:#ef4444;--red-bg:#fef2f2;--green:#10b981;--green-bg:#ecfdf5;}
body{font-family:'Inter',sans-serif;background:var(--bg);min-height:100vh;display:flex;}
.left-panel{width:42%;background:#1e1b4b;display:flex;flex-direction:column;justify-content:space-between;padding:3.5rem;position:relative;overflow:hidden;}
.left-panel::before{content:'';position:absolute;width:400px;height:400px;background:radial-gradient(circle,rgba(99,102,241,.2),transparent 70%);top:-100px;left:-100px;}
.logo{display:flex;align-items:center;gap:10px;z-index:1;}
.logo-icon{width:40px;height:40px;border-radius:10px;background:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:15px;color:#fff;}
.logo-name{font-size:16px;font-weight:700;color:#fff;}
.logo-sub{font-size:11px;color:rgba(255,255,255,.4);}
.left-content{z-index:1;}
.left-content h1{font-size:2.5rem;font-weight:700;color:#fff;line-height:1.2;margin-bottom:1rem;}
.left-content h1 span{color:#818cf8;}
.left-content p{color:rgba(255,255,255,.5);line-height:1.8;font-size:0.95rem;}
.stats{display:flex;gap:2rem;z-index:1;}
.stat-val{font-size:1.4rem;font-weight:700;color:#818cf8;}
.stat-label{font-size:0.7rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:1px;margin-top:2px;}
.right-panel{flex:1;display:flex;align-items:center;justify-content:center;padding:2rem;overflow-y:auto;}
.form-box{width:100%;max-width:400px;}
.form-box h2{font-size:1.8rem;font-weight:700;color:var(--text);margin-bottom:6px;}
.subtitle{font-size:13px;color:var(--text-muted);margin-bottom:24px;}
.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:12px;font-weight:600;color:var(--text);margin-bottom:6px;}
.form-control{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;font-family:'Inter',sans-serif;color:var(--text);outline:none;transition:.2s;background:#f8fafc;}
.form-control:focus{border-color:var(--primary);background:var(--white);box-shadow:0 0 0 3px rgba(79,70,229,.08);}
.code-group{position:relative;}
.code-group .form-control{padding-right:40px;}
.code-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:13px;}
.code-hint{font-size:11px;color:var(--text-muted);margin-top:5px;display:flex;align-items:center;gap:5px;}
.btn{width:100%;padding:11px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:.18s;font-family:'Inter',sans-serif;}
.btn:hover{background:var(--primary-dark);}
.divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:var(--text-muted);font-size:12px;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--border);}
.footer-text{text-align:center;font-size:13px;color:var(--text-muted);}
.footer-text a{color:var(--primary);text-decoration:none;font-weight:500;}
.alert-error{background:var(--red-bg);border:1px solid rgba(239,68,68,.2);color:var(--red);padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.alert-success{background:var(--green-bg);border:1px solid rgba(16,185,129,.2);color:var(--green);padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;}
@media(max-width:768px){.left-panel{display:none;}.right-panel{padding:1.5rem;}}
</style>
</head>
<body>
<div class="left-panel">
  <div class="logo">
    <div class="logo-icon">OR</div>
    <div><div class="logo-name">ORMVATF</div><div class="logo-sub">Gestion du Courrier</div></div>
  </div>
  <div class="left-content">
    <h1>Créez votre<br><span>compte.</span></h1>
    <p>Rejoignez la plateforme de gestion du courrier de l'ORMVATF.</p>
  </div>
  <div class="stats">
    <div><div class="stat-val">2min</div><div class="stat-label">Inscription</div></div>
    <div><div class="stat-val">100%</div><div class="stat-label">Sécurisé</div></div>
  </div>
</div>
<div class="right-panel">
  <div class="form-box">
    <h2>Inscription</h2>
    <p class="subtitle">Remplissez vos informations ci-dessous.</p>
    @if($errors->any())
      <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</div>
    @endif
    @if(session('success'))
      <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" class="form-control" placeholder="Votre nom" value="{{ old('username') }}" required>
      </div>
      <div class="form-group">
        <label>Adresse Email</label>
        <input type="email" name="email" class="form-control" placeholder="nom@ormvatf.ma" value="{{ old('email') }}" required>
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="password" class="form-control" placeholder="Minimum 8 caractères" required>
      </div>
      <div class="form-group">
        <label>Confirmer mot de passe</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="........" required>
      </div>
      <div class="form-group">
        <label>Code administrateur <span style="color:var(--text-muted);font-weight:400">(optionnel)</span></label>
        <div class="code-group">
          <input type="password" name="code_admin" id="code_admin" class="form-control" placeholder="Laissez vide si vous êtes secrétaire">
          <button type="button" class="code-toggle" onclick="toggleCode()"><i class="fa-solid fa-eye" id="eye-icon"></i></button>
        </div>
        <div class="code-hint"><i class="fa-solid fa-circle-info"></i> Uniquement pour les directeurs — laissez vide sinon</div>
      </div>
      <button type="submit" class="btn">Créer le compte</button>
    </form>
    <div class="divider">ou</div>
    <div class="footer-text">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></div>
  </div>
</div>
<script>
function toggleCode(){
  const input = document.getElementById('code_admin');
  const icon = document.getElementById('eye-icon');
  if(input.type === 'password'){
    input.type = 'text';
    icon.className = 'fa-solid fa-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'fa-solid fa-eye';
  }
}
</script>
</body>
</html>
