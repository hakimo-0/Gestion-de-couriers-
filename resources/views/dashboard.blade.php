<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Gestion du Courrier</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--primary:#4f46e5;--primary-dark:#3730a3;--primary-light:#eef2ff;--sidebar-bg:#1e1b4b;--sidebar-hover:#2d2a5e;--sidebar-active:#4f46e5;--bg:#f1f5f9;--white:#ffffff;--text:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--green:#10b981;--green-bg:#ecfdf5;--amber:#f59e0b;--amber-bg:#fffbeb;--red:#ef4444;--red-bg:#fef2f2;--blue:#3b82f6;--blue-bg:#eff6ff;--shadow:0 1px 3px rgba(0,0,0,.08);--shadow-md:0 4px 6px rgba(0,0,0,.07);--r:12px;}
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
.nav-item i{width:18px;text-align:center;font-size:13px;flex-shrink:0;}
.nav-badge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;font-weight:700;padding:2px 6px;border-radius:10px;}
.sb-footer{padding:12px 10px;border-top:1px solid rgba(255,255,255,.08);}
.logout-btn{display:flex;align-items:center;gap:10px;width:100%;padding:9px 10px;border-radius:8px;background:transparent;border:none;color:rgba(255,255,255,.5);font-size:13px;font-weight:500;cursor:pointer;transition:all .18s;font-family:'Inter',sans-serif;}
.logout-btn:hover{background:rgba(239,68,68,.15);color:#ef4444;}
.logout-btn i{width:18px;text-align:center;}
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;box-shadow:var(--shadow);}
.topbar-left h1{font-size:16px;font-weight:600;color:var(--text);}
.topbar-left p{font-size:12px;color:var(--text-muted);margin-top:1px;}
.topbar-right{display:flex;align-items:center;gap:12px;}
.top-date{font-size:12px;color:var(--text-muted);background:var(--bg);border:1px solid var(--border);border-radius:6px;padding:5px 10px;}
.top-user{display:flex;align-items:center;gap:8px;}
.top-avatar{width:32px;height:32px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;}
.top-user-name{font-size:13px;font-weight:600;}
.top-user-role{font-size:11px;color:var(--text-muted);}
.content{flex:1;overflow-y:auto;padding:24px 28px;}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
.stat-card{background:var(--white);border-radius:var(--r);padding:20px;border:1px solid var(--border);box-shadow:var(--shadow);transition:all .2s;}
.stat-card:hover{box-shadow:var(--shadow-md);transform:translateY(-1px);}
.stat-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;}
.stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.stat-icon.blue{background:var(--blue-bg);color:var(--blue);}
.stat-icon.green{background:var(--green-bg);color:var(--green);}
.stat-icon.amber{background:var(--amber-bg);color:var(--amber);}
.stat-icon.purple{background:var(--primary-light);color:var(--primary);}
.stat-trend{font-size:11px;font-weight:500;padding:3px 8px;border-radius:20px;display:flex;align-items:center;gap:3px;}
.stat-trend.up{background:var(--green-bg);color:var(--green);}
.stat-trend.warn{background:var(--amber-bg);color:var(--amber);}
.stat-val{font-size:30px;font-weight:700;color:var(--text);line-height:1;}
.stat-label{font-size:12px;color:var(--text-muted);margin-top:4px;}
.table-card{background:var(--white);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow);overflow:hidden;margin-bottom:24px;}
.table-head-bar{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.section-title{font-size:15px;font-weight:600;color:var(--text);}
.section-sub{font-size:12px;color:var(--text-muted);margin-top:2px;}
.btn-primary{display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-primary:hover{background:var(--primary-dark);}
table{width:100%;border-collapse:collapse;}
thead tr{background:#f8fafc;}
th{padding:10px 16px;text-align:left;font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);}
td{padding:13px 16px;border-bottom:1px solid var(--border);font-size:13px;}
td.bold{font-weight:500;color:var(--text);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#f8fafc;}
.ref{font-family:monospace;font-size:12px;color:var(--text-muted);}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500;}
.badge.nouveau{background:var(--amber-bg);color:var(--amber);}
.badge.lu{background:var(--blue-bg);color:var(--blue);}
.badge.traite{background:var(--green-bg);color:var(--green);}
.badge.urgent{background:var(--red-bg);color:var(--red);}
.badge.normal{background:#f1f5f9;color:var(--text-muted);}
.badge.confidentiel{background:var(--amber-bg);color:var(--amber);}
.action-btn{padding:5px 12px;border-radius:6px;font-size:12px;border:1px solid var(--border);background:transparent;color:var(--text-muted);cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;display:inline-flex;align-items:center;gap:4px;}
.action-btn:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-light);}
.empty{text-align:center;padding:40px;color:var(--text-muted);}
.empty i{font-size:32px;margin-bottom:10px;display:block;color:var(--border);}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.info-card{background:var(--white);border:1px solid var(--border);border-radius:var(--r);padding:20px;box-shadow:var(--shadow);}
.info-card-title{font-size:13px;font-weight:600;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
.info-card-title i{color:var(--primary);}
.info-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border);font-size:12px;}
.info-row:last-child{border-bottom:none;}
.info-row-label{color:var(--text-muted);}
.info-row-val{font-weight:500;}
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
      <div>
        <div class="sb-user-name">{{ auth()->user()->username }}</div>
        <div class="sb-user-role">{{ auth()->user()->role }}</div>
      </div>
    </div>
    <nav class="sb-nav">
      <div class="nav-section-label">Principal</div>
      <a href="{{ route('dashboard') }}" class="nav-item active"><i class="fa-solid fa-chart-pie"></i> Tableau de bord</a>
      <a href="{{ route('arrive.index') }}" class="nav-item">
        <i class="fa-solid fa-inbox"></i> Courrier arrivé
        @if($stats['en_attente'] > 0)<span class="nav-badge">{{ $stats['en_attente'] }}</span>@endif
      </a>
      <a href="{{ route('depart.index') }}" class="nav-item"><i class="fa-solid fa-paper-plane"></i> Courrier départ</a>
      @if(auth()->user()->role === 'directeur')
      <div class="nav-section-label">Administration</div>
      <a href="{{ route('users.index') }}" class="nav-item"><i class="fa-solid fa-users"></i> Utilisateurs</a>
      <a href="{{ route('rapports.index') }}" class="nav-item"><i class="fa-solid fa-chart-bar"></i> Rapports</a>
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
      <div class="topbar-left">
        <h1>Tableau de bord</h1>
        <p>Vue d'ensemble — {{ now()->format('d/m/Y') }}</p>
      </div>
      <div class="topbar-right">
        <span class="top-date"><i class="fa-regular fa-clock" style="margin-right:5px"></i>{{ now()->format('H:i') }}</span>
        <div class="top-user">
          <div class="top-avatar">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</div>
          <div>
            <div class="top-user-name">{{ auth()->user()->username }}</div>
            <div class="top-user-role">{{ ucfirst(auth()->user()->role) }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-top"><div class="stat-icon blue"><i class="fa-solid fa-inbox"></i></div><span class="stat-trend up"><i class="fa-solid fa-arrow-up"></i> Total</span></div>
          <div class="stat-val">{{ $stats['total_arrive'] }}</div><div class="stat-label">Courriers reçus</div>
        </div>
        <div class="stat-card">
          <div class="stat-top"><div class="stat-icon green"><i class="fa-solid fa-paper-plane"></i></div><span class="stat-trend up"><i class="fa-solid fa-arrow-up"></i> Total</span></div>
          <div class="stat-val">{{ $stats['total_depart'] }}</div><div class="stat-label">Courriers envoyés</div>
        </div>
        <div class="stat-card">
          <div class="stat-top"><div class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div><span class="stat-trend warn"><i class="fa-solid fa-circle-exclamation"></i> Urgent</span></div>
          <div class="stat-val">{{ $stats['en_attente'] }}</div><div class="stat-label">En attente</div>
        </div>
        <div class="stat-card">
          <div class="stat-top"><div class="stat-icon purple"><i class="fa-solid fa-circle-check"></i></div><span class="stat-trend up"><i class="fa-solid fa-check"></i> OK</span></div>
          <div class="stat-val">{{ $stats['traites'] }}</div><div class="stat-label">Traités</div>
        </div>
      </div>

      <div class="table-card">
        <div class="table-head-bar">
          <div>
            <div class="section-title">Derniers courriers reçus</div>
            <div class="section-sub">Les 5 derniers courriers enregistrés</div>
          </div>
          @if(auth()->user()->role === 'directeur')
            <a href="{{ route('arrive.create') }}" class="btn-primary"><i class="fa-solid fa-plus"></i> Nouveau courrier</a>
          @endif
        </div>
        <table>
          <thead>
            <tr>
              <th>Référence</th><th>Objet</th><th>Expéditeur</th>
              <th>Date arrivée</th><th>Priorité</th><th>Statut</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($derniers as $c)
            <tr>
              <td><span class="ref">{{ $c->reference }}</span></td>
              <td class="bold">{{ $c->objet }}</td>
              <td>{{ $c->expediteur }}</td>
              <td>{{ \Carbon\Carbon::parse($c->date_arrivee)->format('d/m/Y') }}</td>
              <td><span class="badge {{ $c->priorite }}">{{ ucfirst($c->priorite) }}</span></td>
              <td><span class="badge {{ $c->statut }}">{{ ucfirst($c->statut) }}</span></td>
              <td>
                <a href="{{ route('arrive.show', $c->id) }}" class="action-btn">
                  <i class="fa-solid fa-eye"></i> Voir
                </a>
              </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty"><i class="fa-regular fa-folder-open"></i>Aucun courrier enregistré pour le moment</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="table-card" style="margin-top:16px;">
        <div class="table-head-bar">
          <div>
            <div class="section-title">Suivi des derniers envois</div>
            <div class="section-sub">Statut chez le destinataire (vu / traité)</div>
          </div>
          <a href="{{ route('depart.index') }}" class="btn-primary"><i class="fa-solid fa-list"></i> Voir tout</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>Référence</th><th>Objet</th><th>Destinataire</th>
              <th>Date départ</th><th>Priorité</th><th>Statut</th>
            </tr>
          </thead>
          <tbody>
            @forelse($envois as $e)
            <tr>
              <td><span class="ref">{{ $e->reference }}</span></td>
              <td class="bold">{{ $e->objet }}</td>
              <td>{{ $e->destinataire }}</td>
              <td>{{ \Carbon\Carbon::parse($e->date_depart)->format('d/m/Y') }}</td>
              <td><span class="badge {{ $e->priorite }}">{{ ucfirst($e->priorite) }}</span></td>
              <td>
                @if($e->reception_statut)
                  <span class="badge {{ $e->reception_statut }}">{{ ucfirst($e->reception_statut) }}</span>
                @else
                  <span style="font-size:12px;color:var(--text-muted);">—</span>
                @endif
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty"><i class="fa-regular fa-folder-open"></i>Aucun envoi récent</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="grid-2">
        <div class="info-card">
          <div class="info-card-title"><i class="fa-solid fa-circle-info"></i> Informations système</div>
          <div class="info-row"><span class="info-row-label">Utilisateur connecté</span><span class="info-row-val">{{ auth()->user()->username }}</span></div>
          <div class="info-row"><span class="info-row-label">Rôle</span><span class="info-row-val">{{ ucfirst(auth()->user()->role) }}</span></div>
          <div class="info-row"><span class="info-row-label">Email</span><span class="info-row-val">{{ auth()->user()->email }}</span></div>
          <div class="info-row"><span class="info-row-label">Date connexion</span><span class="info-row-val">{{ now()->format('d/m/Y H:i') }}</span></div>
        </div>
        <div class="info-card">
          <div class="info-card-title"><i class="fa-solid fa-chart-simple"></i> Résumé rapide</div>
          <div class="info-row"><span class="info-row-label">Total courriers</span><span class="info-row-val">{{ $stats['total_arrive'] + $stats['total_depart'] }}</span></div>
          <div class="info-row">
            <span class="info-row-label">Taux de traitement</span>
            <span class="info-row-val" style="color:var(--green)">
              @if($stats['total_arrive'] > 0){{ round(($stats['traites']/$stats['total_arrive'])*100) }}%@else 0%@endif
            </span>
          </div>
          <div class="info-row"><span class="info-row-label">En attente</span><span class="info-row-val" style="color:var(--amber)">{{ $stats['en_attente'] }} courrier(s)</span></div>
          <div class="info-row"><span class="info-row-label">Départ ce mois</span><span class="info-row-val">{{ $stats['total_depart'] }}</span></div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
