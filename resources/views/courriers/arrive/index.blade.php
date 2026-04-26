<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Courrier Arrivé</title>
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
.sb-logo-icon{width:38px;height:38px;border-radius:10px;background:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;flex-shrink:0;}
.sb-logo-name{font-size:15px;font-weight:700;color:#fff;}
.sb-logo-sub{font-size:10px;color:rgba(255,255,255,.4);margin-top:1px;}
.sb-user{padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:12px;}
.sb-avatar{width:38px;height:38px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:600;color:#fff;flex-shrink:0;}
.sb-user-name{font-size:13px;font-weight:600;color:#fff;}
.sb-user-role{font-size:10px;color:rgba(255,255,255,.45);margin-top:2px;text-transform:uppercase;letter-spacing:.5px;}
.sb-nav{flex:1;padding:12px 10px;}
.nav-section-label{font-size:9px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.3);padding:12px 10px 6px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;color:rgba(255,255,255,.6);font-size:13px;font-weight:500;text-decoration:none;transition:all .18s;margin-bottom:2px;}
.nav-item:hover{background:var(--sidebar-hover);color:#fff;}
.nav-item.active{background:var(--sidebar-active);color:#fff;}
.nav-item i{width:18px;text-align:center;font-size:13px;}
.nav-badge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;font-weight:700;padding:2px 6px;border-radius:10px;}
.sb-footer{padding:12px 10px;border-top:1px solid rgba(255,255,255,.08);}
.logout-btn{display:flex;align-items:center;gap:10px;width:100%;padding:9px 10px;border-radius:8px;background:transparent;border:none;color:rgba(255,255,255,.5);font-size:13px;font-weight:500;cursor:pointer;transition:all .18s;font-family:'Inter',sans-serif;}
.logout-btn:hover{background:rgba(239,68,68,.15);color:#ef4444;}
.logout-btn i{width:18px;text-align:center;}
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;box-shadow:var(--shadow);}
.topbar-left h1{font-size:16px;font-weight:600;}
.topbar-left p{font-size:12px;color:var(--text-muted);margin-top:1px;}
.topbar-right{display:flex;align-items:center;gap:12px;}
.top-avatar{width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;}
.top-user-name{font-size:13px;font-weight:600;}
.top-user-role{font-size:11px;color:var(--text-muted);}
.content{flex:1;overflow-y:auto;padding:24px 28px;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;}
.page-title{font-size:18px;font-weight:700;}
.page-sub{font-size:13px;color:var(--text-muted);margin-top:3px;}
.btn-primary{display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-primary:hover{background:var(--primary-dark);}
.filters{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:16px 20px;margin-bottom:20px;display:flex;gap:12px;align-items:center;flex-wrap:wrap;box-shadow:var(--shadow);}
.filter-input{padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;font-family:'Inter',sans-serif;color:var(--text);outline:none;transition:.2s;background:#f8fafc;}
.filter-input:focus{border-color:var(--primary);background:var(--white);}
.filter-input.search{flex:1;min-width:200px;}
.btn-filter{padding:8px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;background:var(--white);cursor:pointer;font-family:'Inter',sans-serif;color:var(--text-muted);display:flex;align-items:center;gap:6px;}
.btn-filter:hover{border-color:var(--primary);color:var(--primary);}
.table-card{background:var(--white);border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow);overflow:hidden;}
.table-info{padding:14px 20px;border-bottom:1px solid var(--border);font-size:12px;color:var(--text-muted);}
table{width:100%;border-collapse:collapse;}
thead tr{background:#f8fafc;}
th{padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);}
td{padding:13px 16px;border-bottom:1px solid var(--border);font-size:13px;color:var(--text-muted);}
td.bold{font-weight:500;color:var(--text);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#f8fafc;}
.ref{font-family:monospace;font-size:12px;background:#f1f5f9;padding:2px 8px;border-radius:4px;}
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500;}
.badge.nouveau{background:var(--amber-bg);color:var(--amber);}
.badge.lu{background:var(--blue-bg);color:var(--blue);}
.badge.traite{background:var(--green-bg);color:var(--green);}
.badge.urgent{background:var(--red-bg);color:var(--red);}
.badge.normal{background:#f1f5f9;color:var(--text-muted);}
.badge.confidentiel{background:var(--amber-bg);color:var(--amber);}
.actions{display:flex;gap:6px;}
.btn-sm{padding:5px 10px;border-radius:6px;font-size:12px;border:1px solid var(--border);background:transparent;color:var(--text-muted);cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;display:inline-flex;align-items:center;gap:4px;}
.btn-sm:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-light);}
.btn-sm.danger:hover{border-color:var(--red);color:var(--red);background:var(--red-bg);}
.empty{text-align:center;padding:50px;color:var(--text-muted);}
.empty i{font-size:36px;margin-bottom:12px;display:block;color:#cbd5e1;}
.alert-success{background:var(--green-bg);border:1px solid rgba(16,185,129,.2);color:var(--green);padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.pagination-wrap{padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;}
.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #888;
}

.search-box input {
    padding-left: 35px;
}
</style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="sb-header">
      <div class="sb-logo">
        
        <div><div class="sb-logo-name">ORMVATF</div><div class="sb-logo-sub">Gestion du Courrier</div></div>
      </div>
    </div>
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
    <div class="sb-footer">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
      </form>
    </div>
  </aside>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left"><h1>Courrier arrivé</h1><p>Gestion des courriers reçus</p></div>
      <div class="topbar-right">
        <div style="display:flex;align-items:center;gap:8px;">
          <div class="top-avatar">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</div>
          <div><div class="top-user-name">{{ auth()->user()->username }}</div><div class="top-user-role">{{ ucfirst(auth()->user()->role) }}</div></div>
        </div>
      </div>
    </div>
    <div class="content">
      @if(session('success'))
        <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
      @endif
      <div class="page-header">
        <div><div class="page-title">Courriers reçus</div><div class="page-sub">{{ $courriers->total() }} courrier(s) au total</div></div>
        <a href="{{ route('depart.create') }}" class="btn-primary">
          <i class="fa-solid fa-plus"></i> Nouveau courrier</a>
      </div>
      <form method="GET" class="filters">
        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="search" class="filter-input search"
              placeholder="Rechercher référence, objet, expéditeur..."
              value="{{ request('search') }}">
      </div>        <select name="statut" class="filter-input">
          <option value="">Tous les statuts</option>
          <option value="nouveau" {{ request('statut')=='nouveau'?'selected':'' }}>Nouveau</option>
          <option value="lu" {{ request('statut')=='lu'?'selected':'' }}>Lu</option>
          <option value="traite" {{ request('statut')=='traite'?'selected':'' }}>Traité</option>
        </select>
        <select name="priorite" class="filter-input">
          <option value="">Toutes priorités</option>
          <option value="normal" {{ request('priorite')=='normal'?'selected':'' }}>Normal</option>
          <option value="urgent" {{ request('priorite')=='urgent'?'selected':'' }}>Urgent</option>
          <option value="confidentiel" {{ request('priorite')=='confidentiel'?'selected':'' }}>Confidentiel</option>
        </select>
        <button type="submit" class="btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrer</button>
        <a href="{{ route('arrive.index') }}" class="btn-filter"><i class="fa-solid fa-xmark"></i> Reset</a>
      </form>
      <div class="table-card">
        <div class="table-info">Affichage de {{ $courriers->firstItem() ?? 0 }} à {{ $courriers->lastItem() ?? 0 }} sur {{ $courriers->total() }} résultats</div>
        <table>
          <thead><tr>
            <th>Référence</th><th>Objet</th><th>Expéditeur</th>
            <th>Date arrivée</th><th>Priorité</th><th>Statut</th><th>Actions</th>
          </tr></thead>
          <tbody>
            @forelse($courriers as $c)
            <tr>
              <td><span class="ref">{{ $c->reference }}</span></td>
              <td class="bold">{{ $c->objet }}</td>
              <td>{{ $c->expediteur }}</td>
              <td>{{ \Carbon\Carbon::parse($c->date_arrivee)->format('d/m/Y') }}</td>
              <td><span class="badge {{ $c->priorite }}">{{ ucfirst($c->priorite) }}</span></td>
              <td><span class="badge {{ $c->statut }}">{{ ucfirst($c->statut) }}</span></td>
              <td>
                <div class="actions">
                  <a href="{{ route('arrive.show', $c->id) }}" class="btn-sm">
                    <i class="fa-solid fa-eye"></i> Voir
                  </a>
                  <a href="{{ route('arrive.edit', $c->id) }}" class="btn-sm">
                    <i class="fa-solid fa-pen"></i> Modifier
                  </a>
                  <form method="POST" action="{{ route('arrive.destroy', $c->id) }}" 
                        onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-sm danger">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty"><i class="fa-regular fa-folder-open"></i>Aucun courrier trouvé</td></tr>
            @endforelse
          </tbody>
        </table>
        @if($courriers->hasPages())
        <div class="pagination-wrap">{{ $courriers->withQueryString()->links() }}</div>
        @endif
      </div>
    </div>
  </div>
</div>
</body>
</html>
