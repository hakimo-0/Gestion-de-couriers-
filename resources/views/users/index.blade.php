<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Utilisateurs</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--primary:#4f46e5;--primary-dark:#3730a3;--primary-light:#eef2ff;--sidebar-bg:#1e1b4b;--sidebar-hover:#2d2a5e;--sidebar-active:#4f46e5;--bg:#f1f5f9;--white:#fff;--text:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--green:#10b981;--green-bg:#ecfdf5;--red:#ef4444;--red-bg:#fef2f2;--shadow:0 1px 3px rgba(0,0,0,.08);}
html,body{height:100%;font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);font-size:14px;}
.layout{display:flex;height:100vh;overflow:hidden;}
.sidebar{width:260px;flex-shrink:0;background:var(--sidebar-bg);display:flex;flex-direction:column;overflow-y:auto;}
.sb-header{padding:24px 20px 20px;border-bottom:1px solid rgba(255,255,255,.08);}
.sb-logo{display:flex;align-items:center;gap:10px;}
.sb-logo-icon{width:38px;height:38px;border-radius:10px;background:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;}
.sb-logo-name{font-size:15px;font-weight:700;color:#fff;}
.sb-logo-sub{font-size:10px;color:rgba(255,255,255,.4);margin-top:1px;}
.sb-user{padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:12px;}
.sb-avatar{width:38px;height:38px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:600;color:#fff;}
.sb-user-name{font-size:13px;font-weight:600;color:#fff;}
.sb-user-role{font-size:10px;color:rgba(255,255,255,.45);margin-top:2px;text-transform:uppercase;letter-spacing:.5px;}
.sb-nav{flex:1;padding:12px 10px;}
.nav-section-label{font-size:9px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.3);padding:12px 10px 6px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;color:rgba(255,255,255,.6);font-size:13px;font-weight:500;text-decoration:none;transition:all .18s;margin-bottom:2px;}
.nav-item:hover{background:var(--sidebar-hover);color:#fff;}
.nav-item.active{background:var(--sidebar-active);color:#fff;}
.nav-item i{width:18px;text-align:center;font-size:13px;}
.sb-footer{padding:12px 10px;border-top:1px solid rgba(255,255,255,.08);}
.logout-btn{display:flex;align-items:center;gap:10px;width:100%;padding:9px 10px;border-radius:8px;background:transparent;border:none;color:rgba(255,255,255,.5);font-size:13px;font-weight:500;cursor:pointer;transition:all .18s;font-family:'Inter',sans-serif;}
.logout-btn:hover{background:rgba(239,68,68,.15);color:#ef4444;}
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;box-shadow:var(--shadow);}
.topbar-left h1{font-size:16px;font-weight:600;}
.topbar-left p{font-size:12px;color:var(--text-muted);margin-top:1px;}
.top-avatar{width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;}
.top-user-name{font-size:13px;font-weight:600;}
.top-user-role{font-size:11px;color:var(--text-muted);}
.content{flex:1;overflow-y:auto;padding:24px 28px;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
.page-title{font-size:18px;font-weight:700;}
.page-sub{font-size:13px;color:var(--text-muted);margin-top:3px;}
.users-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;}
.user-card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:20px;box-shadow:var(--shadow);transition:.2s;}
.user-card:hover{box-shadow:0 4px 12px rgba(0,0,0,.08);}
.user-card-top{display:flex;align-items:center;gap:14px;margin-bottom:16px;}
.user-avatar{width:48px;height:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:#fff;flex-shrink:0;}
.user-avatar.directeur{background:var(--primary);}
.user-avatar.secretaire{background:#0891b2;}
.user-info-name{font-size:14px;font-weight:600;}
.user-info-email{font-size:12px;color:var(--text-muted);margin-top:2px;}
.user-card-body{border-top:1px solid var(--border);padding-top:14px;display:flex;align-items:center;justify-content:space-between;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:500;}
.badge.directeur{background:var(--primary-light);color:var(--primary);}
.badge.secretaire{background:#e0f2fe;color:#0891b2;}
.badge.active{background:var(--green-bg);color:var(--green);}
.badge.inactive{background:var(--red-bg);color:var(--red);}
.badge.moi{background:#f1f5f9;color:var(--text-muted);}
.user-date{font-size:11px;color:var(--text-muted);}
.btn-toggle{padding:6px 14px;border-radius:8px;font-size:12px;font-weight:500;cursor:pointer;border:none;font-family:'Inter',sans-serif;transition:.18s;}
.btn-toggle.disable{background:var(--red-bg);color:var(--red);}
.btn-toggle.disable:hover{background:var(--red);color:#fff;}
.btn-toggle.enable{background:var(--green-bg);color:var(--green);}
.btn-toggle.enable:hover{background:var(--green);color:#fff;}
.alert-success{background:var(--green-bg);border:1px solid rgba(16,185,129,.2);color:var(--green);padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.alert-error{background:var(--red-bg);border:1px solid rgba(239,68,68,.2);color:var(--red);padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.stats-bar{display:flex;gap:12px;margin-bottom:20px;}
.stat-mini{background:var(--white);border:1px solid var(--border);border-radius:10px;padding:14px 20px;display:flex;align-items:center;gap:12px;box-shadow:var(--shadow);}
.stat-mini-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;}
.stat-mini-icon.purple{background:var(--primary-light);color:var(--primary);}
.stat-mini-icon.blue{background:#e0f2fe;color:#0891b2;}
.stat-mini-icon.green{background:var(--green-bg);color:var(--green);}
.stat-mini-val{font-size:20px;font-weight:700;}
.stat-mini-label{font-size:11px;color:var(--text-muted);}
</style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="sb-header"><div class="sb-logo"><div><div class="sb-logo-name">ORMVATF</div><div class="sb-logo-sub">Gestion du Courrier</div></div></div></div>
    <div class="sb-user">
      <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</div>
      <div><div class="sb-user-name">{{ auth()->user()->username }}</div><div class="sb-user-role">{{ auth()->user()->role }}</div></div>
    </div>
    <nav class="sb-nav">
      <div class="nav-section-label">Principal</div>
      <a href="{{ route('dashboard') }}" class="nav-item"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
      <a href="{{ route('arrive.index') }}" class="nav-item"><i class="fa-solid fa-inbox"></i> Courrier arrivé</a>
      <a href="{{ route('depart.index') }}" class="nav-item"><i class="fa-solid fa-paper-plane"></i> Courrier départ</a>
      <div class="nav-section-label">Administration</div>
      <a href="{{ route('users.index') }}" class="nav-item active"><i class="fa-solid fa-users"></i> Utilisateurs</a>
      <a href="{{ route('rapports.index') }}" class="nav-item"><i class="fa-solid fa-chart-bar"></i> Rapports</a>
    </nav>
    <div class="sb-footer"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button></form></div>
  </aside>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left"><h1>Utilisateurs</h1><p>Gestion des comptes</p></div>
      <div style="display:flex;align-items:center;gap:8px;">
        <div class="top-avatar">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</div>
        <div><div class="top-user-name">{{ auth()->user()->username }}</div><div class="top-user-role">{{ ucfirst(auth()->user()->role) }}</div></div>
      </div>
    </div>
    <div class="content">
      @if(session('success'))
        <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
      @endif
      <div class="stats-bar">
        <div class="stat-mini">
          <div class="stat-mini-icon purple"><i class="fa-solid fa-users"></i></div>
          <div><div class="stat-mini-val">{{ $users->count() }}</div><div class="stat-mini-label">Total</div></div>
        </div>
        <div class="stat-mini">
          <div class="stat-mini-icon purple"><i class="fa-solid fa-user-tie"></i></div>
          <div><div class="stat-mini-val">{{ $users->where('role','directeur')->count() }}</div><div class="stat-mini-label">Directeurs</div></div>
        </div>
        <div class="stat-mini">
          <div class="stat-mini-icon blue"><i class="fa-solid fa-user"></i></div>
          <div><div class="stat-mini-val">{{ $users->where('role','secretaire')->count() }}</div><div class="stat-mini-label">Secrétaires</div></div>
        </div>
        <div class="stat-mini">
          <div class="stat-mini-icon green"><i class="fa-solid fa-circle-check"></i></div>
          <div><div class="stat-mini-val">{{ $users->where('active',true)->count() }}</div><div class="stat-mini-label">Actifs</div></div>
        </div>
      </div>
      <div class="page-header">
        <div><div class="page-title">Comptes enregistrés</div><div class="page-sub">{{ $users->count() }} utilisateur(s)</div></div>
      </div>
      <div class="users-grid">
        @foreach($users as $user)
        <div class="user-card">
          <div class="user-card-top">
            <div class="user-avatar {{ $user->role }}">{{ strtoupper(substr($user->username,0,1)) }}</div>
            <div>
              <div class="user-info-name">
                {{ $user->username }}
                @if($user->id === auth()->id())
                  <span style="font-size:11px;color:var(--text-muted);font-weight:400">(Vous)</span>
                @endif
              </div>
              <div class="user-info-email">{{ $user->email }}</div>
            </div>
          </div>
          <div class="user-card-body">
            <div style="display:flex;flex-direction:column;gap:6px;">
              <span class="badge {{ $user->role }}">
                <i class="fa-solid {{ $user->role === 'directeur' ? 'fa-user-tie' : 'fa-user' }}"></i>
                {{ ucfirst($user->role) }}
              </span>
              <span class="badge {{ $user->active ? 'active' : 'inactive' }}">
                <i class="fa-solid {{ $user->active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                {{ $user->active ? 'Actif' : 'Désactivé' }}
              </span>
              <span class="user-date"><i class="fa-regular fa-calendar"></i> {{ $user->created_at->format('d/m/Y') }}</span>
            </div>
            @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('users.toggle', $user->id) }}">
              @csrf
              <button type="submit" class="btn-toggle {{ $user->active ? 'disable' : 'enable' }}">
                <i class="fa-solid {{ $user->active ? 'fa-ban' : 'fa-check' }}"></i>
                {{ $user->active ? 'Désactiver' : 'Activer' }}
              </button>
            </form>
            @else
            <span class="badge moi">Votre compte</span>
            @endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
</body>
</html>
