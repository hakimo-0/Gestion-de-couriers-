<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Rapports</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--primary:#4f46e5;--primary-dark:#3730a3;--primary-light:#eef2ff;--sidebar-bg:#1e1b4b;--sidebar-hover:#2d2a5e;--sidebar-active:#4f46e5;--bg:#f1f5f9;--white:#fff;--text:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--green:#10b981;--green-bg:#ecfdf5;--amber:#f59e0b;--amber-bg:#fffbeb;--red:#ef4444;--red-bg:#fef2f2;--shadow:0 1px 3px rgba(0,0,0,.08);}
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
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
.stat-card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:18px;box-shadow:var(--shadow);}
.stat-icon{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:12px;}
.stat-icon.blue{background:#eff6ff;color:#3b82f6;}
.stat-icon.green{background:var(--green-bg);color:var(--green);}
.stat-icon.amber{background:var(--amber-bg);color:var(--amber);}
.stat-icon.red{background:var(--red-bg);color:var(--red);}
.stat-val{font-size:26px;font-weight:700;line-height:1;}
.stat-label{font-size:11px;color:var(--text-muted);margin-top:4px;}
.grid-2{display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;}
.card{background:var(--white);border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow);overflow:hidden;}
.card-header{padding:16px 20px;border-bottom:1px solid var(--border);font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}
.card-header i{color:var(--primary);}
.card-body{padding:20px;}
.chart-wrap{position:relative;height:250px;}
.exp-row{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);}
.exp-row:last-child{border-bottom:none;}
.exp-rank{width:24px;height:24px;border-radius:50%;background:var(--primary-light);color:var(--primary);font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.exp-name{flex:1;font-size:13px;font-weight:500;}
.exp-bar-wrap{width:100px;background:#f1f5f9;border-radius:4px;height:6px;}
.exp-bar{height:6px;border-radius:4px;background:var(--primary);}
.exp-count{font-size:12px;font-weight:600;color:var(--primary);min-width:20px;text-align:right;}
.taux-card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:24px;box-shadow:var(--shadow);margin-bottom:20px;display:flex;align-items:center;gap:24px;}
.taux-circle{width:100px;height:100px;border-radius:50%;background:conic-gradient(var(--green) var(--pct), #e2e8f0 0);display:flex;align-items:center;justify-content:center;flex-shrink:0;position:relative;}
.taux-inner{width:70px;height:70px;border-radius:50%;background:var(--white);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;color:var(--green);}
.taux-info h3{font-size:18px;font-weight:700;margin-bottom:6px;}
.taux-info p{font-size:13px;color:var(--text-muted);line-height:1.6;}
.btn-print{display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:500;cursor:pointer;transition:.18s;font-family:'Inter',sans-serif;}
.btn-print:hover{background:var(--primary-dark);}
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
      <a href="{{ route('users.index') }}" class="nav-item"><i class="fa-solid fa-users"></i> Utilisateurs</a>
      <a href="{{ route('rapports.index') }}" class="nav-item active"><i class="fa-solid fa-chart-bar"></i> Rapports</a>
    </nav>
    <div class="sb-footer"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button></form></div>
  </aside>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left"><h1>Rapports</h1><p>Statistiques et analyses</p></div>
      <div style="display:flex;align-items:center;gap:12px;">
        <button onclick="window.print()" class="btn-print"><i class="fa-solid fa-print"></i> Imprimer</button>
        <div style="display:flex;align-items:center;gap:8px;">
          <div class="top-avatar">{{ strtoupper(substr(auth()->user()->username,0,1)) }}</div>
          <div><div class="top-user-name">{{ auth()->user()->username }}</div><div class="top-user-role">{{ ucfirst(auth()->user()->role) }}</div></div>
        </div>
      </div>
    </div>
    <div class="content">

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fa-solid fa-inbox"></i></div>
          <div class="stat-val">{{ $stats['total_arrive'] }}</div>
          <div class="stat-label">Total courriers reçus</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
          <div class="stat-val">{{ $stats['traites'] }}</div>
          <div class="stat-label">Traités</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div>
          <div class="stat-val">{{ $stats['en_attente'] }}</div>
          <div class="stat-label">En attente</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
          <div class="stat-val">{{ $stats['urgent'] }}</div>
          <div class="stat-label">Urgents</div>
        </div>
      </div>

      <!-- Taux traitement -->
      @php $pct = $stats['total_arrive'] > 0 ? round(($stats['traites']/$stats['total_arrive'])*100) : 0; @endphp
      <div class="taux-card">
        <div class="taux-circle" style="--pct:{{ $pct }}%">
          <div class="taux-inner">{{ $pct }}%</div>
        </div>
        <div class="taux-info">
          <h3>Taux de traitement</h3>
          <p>{{ $stats['traites'] }} courriers traités sur {{ $stats['total_arrive'] }} reçus.<br>
          {{ $stats['en_attente'] }} courrier(s) encore en attente de traitement.</p>
        </div>
      </div>

      <div class="grid-2">
        <!-- Graphique par mois -->
        <div class="card">
          <div class="card-header"><i class="fa-solid fa-chart-line"></i> Évolution par mois (6 derniers mois)</div>
          <div class="card-body">
            <div class="chart-wrap">
              <canvas id="chartMois"></canvas>
            </div>
          </div>
        </div>

        <!-- Top expéditeurs -->
        <div class="card">
          <div class="card-header"><i class="fa-solid fa-ranking-star"></i> Top expéditeurs</div>
          <div class="card-body">
            @php $maxExp = $topExpediteurs->max('total') ?: 1; @endphp
            @forelse($topExpediteurs as $i => $exp)
            <div class="exp-row">
              <div class="exp-rank">{{ $i+1 }}</div>
              <div class="exp-name">{{ $exp->expediteur }}</div>
              <div class="exp-bar-wrap">
                <div class="exp-bar" style="width:{{ round(($exp->total/$maxExp)*100) }}%"></div>
              </div>
              <div class="exp-count">{{ $exp->total }}</div>
            </div>
            @empty
            <div style="text-align:center;padding:20px;color:var(--text-muted);font-size:13px;">Aucune donnée</div>
            @endforelse
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<script>
const labels = @json(array_column($mois, 'label'));
const arrive = @json(array_column($mois, 'arrive'));
const depart = @json(array_column($mois, 'depart'));

new Chart(document.getElementById('chartMois'), {
  type: 'bar',
  data: {
    labels,
    datasets: [
      { label: 'Arrivé', data: arrive, backgroundColor: 'rgba(79,70,229,.7)', borderRadius: 6 },
      { label: 'Départ', data: depart, backgroundColor: 'rgba(16,185,129,.7)', borderRadius: 6 }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { position: 'bottom' } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});
</script>
</body>
</html>
