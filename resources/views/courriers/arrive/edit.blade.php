<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ORMVATF — Modifier Courrier</title>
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
.breadcrumb{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted);margin-bottom:20px;}
.breadcrumb a{color:var(--primary);text-decoration:none;}
.breadcrumb i{font-size:10px;}
.form-card{background:var(--white);border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow);overflow:hidden;}
.form-card-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;}
.form-card-icon{width:40px;height:40px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:16px;}
.form-card-title{font-size:15px;font-weight:600;}
.form-card-sub{font-size:12px;color:var(--text-muted);margin-top:2px;}
.form-body{padding:24px;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.form-group{margin-bottom:0;}
.form-group.full{grid-column:1/-1;}
.form-group label{display:block;font-size:12px;font-weight:600;color:var(--text);margin-bottom:6px;}
.form-group label span{color:var(--red);}
.form-control{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;font-family:'Inter',sans-serif;color:var(--text);outline:none;transition:.2s;background:#f8fafc;}
.form-control:focus{border-color:var(--primary);background:var(--white);box-shadow:0 0 0 3px rgba(79,70,229,.08);}
.form-control.is-invalid{border-color:var(--red);}
.invalid-feedback{font-size:11px;color:var(--red);margin-top:4px;}
.file-current{background:#f8fafc;border:1px solid var(--border);border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:13px;}
.file-zone{border:2px dashed var(--border);border-radius:8px;padding:20px;text-align:center;cursor:pointer;transition:.2s;background:#f8fafc;}
.file-zone:hover{border-color:var(--primary);background:var(--primary-light);}
.file-zone i{font-size:20px;color:var(--text-muted);margin-bottom:6px;display:block;}
.file-zone p{font-size:13px;color:var(--text-muted);}
.form-footer{padding:16px 24px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:10px;background:#f8fafc;}
.btn-primary{display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-primary:hover{background:var(--primary-dark);}
.btn-secondary{display:inline-flex;align-items:center;gap:6px;background:var(--white);color:var(--text-muted);border:1.5px solid var(--border);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;font-family:'Inter',sans-serif;}
.btn-secondary:hover{border-color:var(--primary);color:var(--primary);}
.alert-error{background:var(--red-bg);border:1px solid rgba(239,68,68,.2);color:var(--red);padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;}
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
      <div class="topbar-left"><h1>Modifier courrier</h1><p>{{ $arrive->reference }}</p></div>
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
        <a href="{{ route('arrive.show', $arrive->id) }}">{{ $arrive->reference }}</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Modifier</span>
      </div>
      @if($errors->any())
        <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> Veuillez corriger les erreurs.</div>
      @endif
      <form method="POST" action="{{ route('arrive.update', $arrive->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-card">
          <div class="form-card-header">
            <div class="form-card-icon"><i class="fa-solid fa-pen"></i></div>
            <div><div class="form-card-title">Modifier le courrier</div><div class="form-card-sub">Référence : {{ $arrive->reference }}</div></div>
          </div>
          <div class="form-body">
            <div class="form-grid">
              <div class="form-group">
                <label>Objet <span>*</span></label>
                <input type="text" name="objet" class="form-control {{ $errors->has('objet')?'is-invalid':'' }}" value="{{ old('objet', $arrive->objet) }}" required>
                @error('objet')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Expéditeur <span>*</span></label>
                <input type="text" name="expediteur" class="form-control {{ $errors->has('expediteur')?'is-invalid':'' }}" value="{{ old('expediteur', $arrive->expediteur) }}" required>
                @error('expediteur')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Date d'arrivée <span>*</span></label>
                <input type="date" name="date_arrivee" class="form-control" value="{{ old('date_arrivee', $arrive->date_arrivee) }}" required>
              </div>
              <div class="form-group">
                <label>Priorité <span>*</span></label>
                <select name="priorite" class="form-control" required>
                  <option value="normal" {{ old('priorite',$arrive->priorite)=='normal'?'selected':'' }}>Normal</option>
                  <option value="urgent" {{ old('priorite',$arrive->priorite)=='urgent'?'selected':'' }}>Urgent</option>
                  <option value="confidentiel" {{ old('priorite',$arrive->priorite)=='confidentiel'?'selected':'' }}>Confidentiel</option>
                </select>
              </div>
              <div class="form-group">
                <label>Statut <span>*</span></label>
                <select name="statut" class="form-control" required>
                  <option value="nouveau" {{ old('statut',$arrive->statut)=='nouveau'?'selected':'' }}>Nouveau</option>
                  <option value="lu" {{ old('statut',$arrive->statut)=='lu'?'selected':'' }}>Lu</option>
                  <option value="traite" {{ old('statut',$arrive->statut)=='traite'?'selected':'' }}>Traité</option>
                </select>
              </div>
              <div class="form-group full">
                <label>Fichier PDF</label>
                @if($arrive->fichier)
                  <div class="file-current"><i class="fa-solid fa-file-pdf" style="color:#ef4444"></i> Fichier actuel disponible — <a href="{{ Storage::url($arrive->fichier) }}" target="_blank" style="color:var(--primary)">Voir</a></div>
                @endif
                <div class="file-zone" onclick="document.getElementById('fichier').click()">
                  <i class="fa-solid fa-arrow-up-from-bracket"></i>
                  <p id="file-name">Cliquez pour remplacer le fichier (optionnel)</p>
                  <input type="file" id="fichier" name="fichier" accept=".pdf" style="display:none" onchange="document.getElementById('file-name').textContent=this.files[0]?.name||'Cliquez pour remplacer'">
                </div>
              </div>
            </div>
          </div>
          <div class="form-footer">
            <a href="{{ route('arrive.show', $arrive->id) }}" class="btn-secondary"><i class="fa-solid fa-xmark"></i> Annuler</a>
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
