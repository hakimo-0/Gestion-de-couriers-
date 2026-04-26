<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Détails Courrier</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--primary:#4f46e5;--primary-dark:#3730a3;--primary-light:#eef2ff;--sidebar-bg:#1e1b4b;--sidebar-hover:#2d2a5e;--sidebar-active:#4f46e5;--bg:#f1f5f9;--white:#fff;--text:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--green:#10b981;--green-bg:#ecfdf5;--amber:#f59e0b;--amber-bg:#fffbeb;--red:#ef4444;--red-bg:#fef2f2;--blue:#3b82f6;--blue-bg:#eff6ff;--shadow:0 1px 3px rgba(0,0,0,.08);}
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
.breadcrumb{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted);margin-bottom:20px;}
.breadcrumb a{color:var(--primary);text-decoration:none;}
.breadcrumb i{font-size:10px;}
.detail-header{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:24px;margin-bottom:20px;box-shadow:var(--shadow);display:flex;align-items:flex-start;justify-content:space-between;}
.detail-ref{font-family:monospace;font-size:13px;background:#f1f5f9;padding:4px 10px;border-radius:6px;color:var(--text-muted);margin-bottom:10px;display:inline-block;}
.detail-title{font-size:20px;font-weight:700;margin-bottom:8px;}
.detail-meta{display:flex;gap:12px;flex-wrap:wrap;}
.badge{display:inline-flex;align-items:center;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:500;}
.badge.nouveau{background:var(--amber-bg);color:var(--amber);}
.badge.lu{background:var(--blue-bg);color:var(--blue);}
.badge.traite{background:var(--green-bg);color:var(--green);}
.badge.urgent{background:var(--red-bg);color:var(--red);}
.badge.normal{background:#f1f5f9;color:var(--text-muted);}
.badge.confidentiel{background:var(--amber-bg);color:var(--amber);}
.detail-actions{display:flex;gap:8px;}
.btn-primary{display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-primary:hover{background:var(--primary-dark);}
.btn-secondary{display:inline-flex;align-items:center;gap:6px;background:var(--white);color:var(--text-muted);border:1.5px solid var(--border);border-radius:8px;padding:9px 18px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-secondary:hover{border-color:var(--primary);color:var(--primary);}
.btn-danger{display:inline-flex;align-items:center;gap:6px;background:var(--red-bg);color:var(--red);border:1.5px solid rgba(239,68,68,.2);border-radius:8px;padding:9px 18px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-danger:hover{background:var(--red);color:#fff;}
.grid-2{display:grid;grid-template-columns:2fr 1fr;gap:20px;}
.info-card{background:var(--white);border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow);overflow:hidden;margin-bottom:20px;}
.info-card-header{padding:16px 20px;border-bottom:1px solid var(--border);font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}
.info-card-header i{color:var(--primary);}
.info-card-body{padding:20px;}
.info-row{display:flex;padding:10px 0;border-bottom:1px solid var(--border);}
.info-row:last-child{border-bottom:none;}
.info-label{width:160px;flex-shrink:0;font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;padding-top:1px;}
.info-value{font-size:13px;color:var(--text);font-weight:500;}
.statut-btns{display:flex;gap:8px;flex-wrap:wrap;}
.statut-btn{padding:7px 14px;border-radius:8px;font-size:12px;font-weight:500;cursor:pointer;border:1.5px solid var(--border);background:var(--white);font-family:'Inter',sans-serif;transition:.18s;}
.statut-btn.active-nouveau{background:var(--amber-bg);border-color:var(--amber);color:var(--amber);}
.statut-btn.active-lu{background:var(--blue-bg);border-color:var(--blue);color:var(--blue);}
.statut-btn.active-traite{background:var(--green-bg);border-color:var(--green);color:var(--green);}
.statut-btn:hover{border-color:var(--primary);}
.pdf-preview{background:#f8fafc;border:2px dashed var(--border);border-radius:8px;padding:24px;text-align:center;}
.pdf-preview i{font-size:36px;color:#ef4444;margin-bottom:10px;display:block;}
.pdf-preview p{font-size:13px;color:var(--text-muted);margin-bottom:12px;}
.alert-success{background:var(--green-bg);border:1px solid rgba(16,185,129,.2);color:var(--green);padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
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
      <a href="{{ route('arrive.index') }}" class="nav-item active"><i class="fa-solid fa-inbox"></i> Courrier arrivé</a>
      <a href="{{ route('depart.index') }}" class="nav-item"><i class="fa-solid fa-paper-plane"></i> Courrier départ</a>
      @if(auth()->user()->role === 'directeur')
      <div class="nav-section-label">Administration</div>
      <a href="#" class="nav-item"><i class="fa-solid fa-users"></i> Utilisateurs</a>
      @endif
    </nav>
    <div class="sb-footer"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button></form></div>
  </aside>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left"><h1>Détails du courrier</h1><p>{{ $arrive->reference }}</p></div>
      <div style="display:flex;align-items:center;gap:8px;">
        <div class="top-avatar">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</div>
        <div><div class="top-user-name">{{ auth()->user()->username }}</div><div class="top-user-role">{{ ucfirst(auth()->user()->role) }}</div></div>
      </div>
    </div>
    <div class="content">
      <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="{{ route('arrive.index') }}">Courrier arrivé</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>{{ $arrive->reference }}</span>
      </div>
      @if(session('success'))
        <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
      @endif
      <div class="detail-header">
        <div>
          <div class="detail-ref">{{ $arrive->reference }}</div>
          <div class="detail-title">{{ $arrive->objet }}</div>
          <div class="detail-meta">
            <span class="badge {{ $arrive->statut }}">{{ ucfirst($arrive->statut) }}</span>
            <span class="badge {{ $arrive->priorite }}">{{ ucfirst($arrive->priorite) }}</span>
          </div>
        </div>
        <div class="detail-actions">
          <a href="{{ route('arrive.edit', $arrive->id) }}" class="btn-primary"><i class="fa-solid fa-pen"></i> Modifier</a>
          <a href="{{ route('arrive.index') }}" class="btn-secondary"><i class="fa-solid fa-arrow-left"></i> Retour</a>
          <form method="POST" action="{{ route('arrive.destroy', $arrive->id) }}" onsubmit="return confirm('Supprimer ?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i></button>
          </form>
        </div>
      </div>
      <div class="grid-2">
        <div>
          <div class="info-card">
            <div class="info-card-header"><i class="fa-solid fa-circle-info"></i> Informations</div>
            <div class="info-card-body">
              <div class="info-row"><div class="info-label">Référence</div><div class="info-value" style="font-family:monospace">{{ $arrive->reference }}</div></div>
              <div class="info-row"><div class="info-label">Objet</div><div class="info-value">{{ $arrive->objet }}</div></div>
              <div class="info-row"><div class="info-label">Expéditeur</div><div class="info-value">{{ $arrive->expediteur }}</div></div>
              <div class="info-row"><div class="info-label">Date arrivée</div><div class="info-value">{{ \Carbon\Carbon::parse($arrive->date_arrivee)->format('d/m/Y') }}</div></div>
              <div class="info-row"><div class="info-label">Priorité</div><div class="info-value"><span class="badge {{ $arrive->priorite }}">{{ ucfirst($arrive->priorite) }}</span></div></div>
              <div class="info-row"><div class="info-label">Enregistré par</div><div class="info-value">{{ $arrive->user->username ?? 'N/A' }}</div></div>
              <div class="info-row"><div class="info-label">Date création</div><div class="info-value">{{ $arrive->created_at->format('d/m/Y H:i') }}</div></div>
            </div>
          </div>
          <div class="info-card">
            <div class="info-card-header"><i class="fa-solid fa-rotate"></i> Changer le statut</div>
            <div class="info-card-body">
              <div class="statut-btns">
                <form method="POST" action="{{ route('arrive.update', $arrive->id) }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="objet" value="{{ $arrive->objet }}">
                  <input type="hidden" name="expediteur" value="{{ $arrive->expediteur }}">
                  <input type="hidden" name="date_arrivee" value="{{ $arrive->date_arrivee }}">
                  <input type="hidden" name="priorite" value="{{ $arrive->priorite }}">
                  <input type="hidden" name="statut" value="nouveau">
                  <button type="submit" class="statut-btn {{ $arrive->statut=='nouveau'?'active-nouveau':'' }}"><i class="fa-solid fa-circle-dot"></i> Nouveau</button>
                </form>
                <form method="POST" action="{{ route('arrive.update', $arrive->id) }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="objet" value="{{ $arrive->objet }}">
                  <input type="hidden" name="expediteur" value="{{ $arrive->expediteur }}">
                  <input type="hidden" name="date_arrivee" value="{{ $arrive->date_arrivee }}">
                  <input type="hidden" name="priorite" value="{{ $arrive->priorite }}">
                  <input type="hidden" name="statut" value="lu">
                  <button type="submit" class="statut-btn {{ $arrive->statut=='lu'?'active-lu':'' }}"><i class="fa-solid fa-eye"></i> Lu</button>
                </form>
                <form method="POST" action="{{ route('arrive.update', $arrive->id) }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="objet" value="{{ $arrive->objet }}">
                  <input type="hidden" name="expediteur" value="{{ $arrive->expediteur }}">
                  <input type="hidden" name="date_arrivee" value="{{ $arrive->date_arrivee }}">
                  <input type="hidden" name="priorite" value="{{ $arrive->priorite }}">
                  <input type="hidden" name="statut" value="traite">
                  <button type="submit" class="statut-btn {{ $arrive->statut=='traite'?'active-traite':'' }}"><i class="fa-solid fa-check"></i> Traité</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <div>
          <div class="info-card">
            <div class="info-card-header"><i class="fa-solid fa-file-pdf"></i> Document</div>
            <div class="info-card-body">
              @if($arrive->fichier)
                <div class="pdf-preview">
                  <i class="fa-solid fa-file-pdf"></i>
                  <p>Document disponible</p>
                  <a href="{{ Storage::url($arrive->fichier) }}" target="_blank" class="btn-primary"><i class="fa-solid fa-eye"></i> Voir le PDF</a>
                </div>
              @else
                <div class="pdf-preview">
                  <i class="fa-regular fa-file" style="color:var(--text-muted)"></i>
                  <p>Aucun document joint</p>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
