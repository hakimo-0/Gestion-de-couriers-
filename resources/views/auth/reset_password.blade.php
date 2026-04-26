<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Nouveau mot de passe</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--primary:#4f46e5;--primary-dark:#3730a3;--bg:#f1f5f9;--white:#fff;--text:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--red:#ef4444;--red-bg:#fef2f2;--green:#10b981;--green-bg:#ecfdf5;}
body{font-family:'Inter',sans-serif;background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.card{background:var(--white);border-radius:16px;padding:40px;width:100%;max-width:420px;box-shadow:0 4px 24px rgba(0,0,0,.08);border:1px solid var(--border);}
.card-logo{display:flex;align-items:center;gap:10px;margin-bottom:28px;}
.logo-icon{width:40px;height:40px;border-radius:10px;background:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;}
.logo-name{font-size:16px;font-weight:700;color:var(--text);}
.logo-sub{font-size:11px;color:var(--text-muted);}
h2{font-size:22px;font-weight:700;color:var(--text);margin-bottom:6px;}
.subtitle{font-size:13px;color:var(--text-muted);margin-bottom:24px;line-height:1.5;}
.code-hint{background:#f8fafc;border:1px solid var(--border);border-radius:8px;padding:10px 14px;font-size:12px;color:var(--text-muted);margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:12px;font-weight:600;color:var(--text);margin-bottom:6px;}
.form-group input{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;font-family:'Inter',sans-serif;color:var(--text);outline:none;transition:.2s;background:var(--white);}
.form-group input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(79,70,229,.1);}
.code-input{font-size:22px!important;font-weight:700!important;letter-spacing:10px!important;text-align:center!important;}
.btn{width:100%;padding:11px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:.18s;font-family:'Inter',sans-serif;}
.btn:hover{background:var(--primary-dark);}
.alert-error{background:var(--red-bg);border:1px solid rgba(239,68,68,.2);color:var(--red);padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.alert-success{background:var(--green-bg);border:1px solid rgba(16,185,129,.2);color:var(--green);padding:14px;border-radius:8px;font-size:13px;margin-bottom:16px;text-align:center;}
.alert-success a{display:block;margin-top:10px;background:var(--green);color:#fff;padding:10px;border-radius:8px;text-decoration:none;font-weight:600;}
.resend{text-align:center;margin-top:14px;font-size:13px;color:var(--text-muted);}
.resend a{color:var(--primary);text-decoration:none;font-weight:500;}
.divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:var(--text-muted);font-size:12px;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--border);}
.footer-text{text-align:center;font-size:13px;color:var(--text-muted);}
.footer-text a{color:var(--primary);text-decoration:none;font-weight:500;}
</style>
</head>
<body>
<div class="card">
  <div class="card-logo">
    <div class="logo-icon">OR</div>
    <div>
      <div class="logo-name">ORMVATF</div>
      <div class="logo-sub">Gestion du Courrier</div>
    </div>
  </div>
  <h2>Nouveau mot de passe</h2>
  <p class="subtitle">Entrez le code reçu par email et votre nouveau mot de passe.</p>

  @if($errors->any())
    <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</div>
  @endif

  @if(session('success') && !session('code_sent'))    <div class="alert-success">
      <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
      <a href="{{ route('login') }}">Se connecter maintenant</a>
    </div>
  @else
    <div class="code-hint">
      <i class="fa-solid fa-envelope" style="color:var(--primary)"></i>
      Code envoyé à : <strong>{{ session('reset_email') }}</strong>
    </div>

    <form method="POST" action="{{ route('reset.password') }}">
      @csrf
      <div class="form-group">
        <label>Code de vérification</label>
        <input type="text" name="code" class="code-input" placeholder="000000" maxlength="6" autocomplete="off" required>
      </div>
      <div class="form-group">
        <label>Nouveau mot de passe</label>
        <input type="password" name="password" placeholder="Minimum 8 caractères" required>
      </div>
      <div class="form-group">
        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" placeholder="........" required>
      </div>
      <button type="submit" class="btn">Réinitialiser le mot de passe</button>
    </form>

    <div class="resend">
      Pas reçu ? <a href="{{ route('forgot.password') }}">Renvoyer le code</a>
    </div>
  @endif

  <div class="divider">ou</div>
  <div class="footer-text">
    <a href="{{ route('login') }}"><i class="fa-solid fa-arrow-left" style="font-size:11px"></i> Retour à la connexion</a>
  </div>
</div>
</body>
</html>
