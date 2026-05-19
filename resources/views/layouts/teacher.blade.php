<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Teacher') — HyperEdge Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}

:root {
  --bg:           #f9f8f5;
  --surface:      #ffffff;
  --surface2:     #f3f2ee;
  --surface3:     #eae9e3;

  --ink:          #0d1117;
  --ink2:         #1e2530;
  --ink3:         #4a5568;
  --muted:        #8896a7;
  --muted2:       #c8d0da;

  --border:       #e2e0d8;
  --border2:      #cccab8;

  --slate:        #1e293b;
  --slate2:       #273548;
  --slate-light:  #f1f5f9;

  --teal:         #0d9488;
  --teal2:        #0f766e;
  --teal3:        #14b8a6;
  --teal-light:   #f0fdfa;
  --teal-border:  rgba(13,148,136,0.2);

  --blue:         #2563eb;
  --blue-light:   #eff6ff;
  --blue-border:  rgba(37,99,235,0.2);

  --green:        #16a34a;
  --green-light:  #f0fdf4;
  --green-border: rgba(22,163,74,0.2);

  --amber:        #d97706;
  --amber-light:  #fffbeb;
  --amber-border: rgba(217,119,6,0.2);

  --red:          #dc2626;
  --red-light:    #fef2f2;
  --red-border:   rgba(220,38,38,0.2);

  --sidebar-w:    252px;
  --r:            8px;
  --r-lg:         12px;
}

html, body { height:100%; background:var(--bg); color:var(--ink); font-family:'DM Sans',sans-serif; }
body { display:flex; min-height:100vh; }

/* ── SIDEBAR ──────────────────────────────── */
.sidebar {
  width: var(--sidebar-w);
  background: var(--slate);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0; left: 0; bottom: 0;
  z-index: 100;
}

.sidebar-logo {
  padding: 24px 20px 20px;
  border-bottom: 1px solid rgba(255,255,255,0.06);
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
}
.logo-icon {
  width: 32px; height: 32px;
  border-radius: 7px;
  overflow: hidden;
  flex-shrink: 0;
}
.logo-icon img { width:100%; height:100%; object-fit:cover; }
.logo-text {
  font-family: 'Syne', sans-serif;
  font-size: 14px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.03em;
  flex: 1;
}
.teacher-chip {
  font-size: 8px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--teal3);
  background: rgba(13,148,136,0.12);
  border: 1px solid rgba(13,148,136,0.2);
  padding: 3px 7px;
  border-radius: 4px;
}

.sidebar-user {
  padding: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.06);
}
.user-row { display:flex; align-items:center; gap:11px; }
.user-av {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--teal), var(--blue));
  display: flex; align-items: center; justify-content: center;
  font-family: 'Syne', sans-serif;
  font-size: 13px;
  font-weight: 700;
  color: #fff;
  flex-shrink: 0;
}
.user-name { font-size: 13px; font-weight: 600; color: #fff; letter-spacing: -0.01em; }
.user-role { font-size: 9px; color: var(--teal3); font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-top: 1px; }

.sidebar-nav { flex:1; padding:12px; overflow-y:auto; }
.sidebar-nav::-webkit-scrollbar { display:none; }

.nav-section {
  font-size: 8px;
  font-weight: 700;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.18);
  padding: 0 8px;
  margin: 18px 0 5px;
}
.nav-section:first-child { margin-top: 4px; }

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 10px;
  border-radius: var(--r);
  margin-bottom: 1px;
  color: rgba(255,255,255,0.38);
  font-size: 13px;
  font-weight: 400;
  text-decoration: none;
  transition: all 0.15s;
}
.nav-item:hover { background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.75); }
.nav-item.active {
  background: rgba(13,148,136,0.12);
  color: var(--teal3);
  border: 1px solid rgba(13,148,136,0.18);
}

.sidebar-footer {
  padding: 12px;
  border-top: 1px solid rgba(255,255,255,0.06);
}
.logout-btn {
  display: flex; align-items: center; gap: 8px;
  width: 100%;
  padding: 8px 10px;
  background: none;
  border: 1px solid rgba(255,255,255,0.06);
  border-radius: var(--r);
  cursor: pointer;
  font-size: 12px;
  font-weight: 500;
  color: rgba(255,255,255,0.22);
  font-family: 'DM Sans', sans-serif;
  transition: all 0.2s;
}
.logout-btn:hover { border-color: rgba(220,38,38,0.35); color: #f87171; }

/* ── MAIN ─────────────────────────────────── */
.main { margin-left: var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-height:100vh; }

.topbar {
  padding: 0 32px;
  height: 54px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: var(--surface);
  position: sticky;
  top: 0;
  z-index: 40;
  animation: slideDown 0.4s ease;
}
@keyframes slideDown { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:none} }

.topbar-title {
  font-family: 'Syne', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: var(--ink);
  letter-spacing: -0.02em;
}
.topbar-right { display:flex; align-items:center; gap:8px; }
.tbar-date {
  font-family: 'JetBrains Mono', monospace;
  font-size: 10px;
  color: var(--muted);
  background: var(--surface2);
  border: 1px solid var(--border);
  padding: 5px 12px;
  border-radius: 20px;
}

/* ── BUTTONS ──────────────────────────────── */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  border-radius: var(--r);
  font-size: 12px;
  font-weight: 600;
  font-family: 'DM Sans', sans-serif;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.18s;
  border: 1px solid;
  letter-spacing: -0.01em;
  white-space: nowrap;
}
.btn-primary {
  background: var(--teal);
  color: #fff;
  border-color: var(--teal);
}
.btn-primary:hover { background: var(--teal2); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(13,148,136,0.22); }
.btn-ghost {
  background: var(--surface2);
  color: var(--ink3);
  border-color: var(--border);
}
.btn-ghost:hover { background: var(--surface3); border-color: var(--border2); }
.btn-slate {
  background: var(--slate);
  color: #fff;
  border-color: var(--slate);
}
.btn-slate:hover { background: var(--slate2); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30,41,59,0.18); }
.btn-danger {
  background: var(--red-light);
  color: var(--red);
  border-color: var(--red-border);
}
.btn-danger:hover { background: #fee2e2; }
.btn-sm { padding: 5px 11px; font-size: 11px; }

/* Full-width submit button */
.btn-full {
  display: block;
  width: 100%;
  padding: 11px 20px;
  background: var(--teal);
  color: #fff;
  border: none;
  border-radius: var(--r);
  font-size: 13px;
  font-weight: 600;
  font-family: 'DM Sans', sans-serif;
  cursor: pointer;
  text-align: center;
  transition: all 0.18s;
  letter-spacing: -0.01em;
  margin-top: 4px;
}
.btn-full:hover { background: var(--teal2); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(13,148,136,0.22); }

/* ── PAGE ─────────────────────────────────── */
.page { padding: 32px; animation: fadeUp 0.5s ease; }
@keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }

/* ── LAYOUT UTILITIES ─────────────────────── */
.flex { display: flex; }
.flex-col { flex-direction: column; }
.items-center { align-items: center; }
.justify-between { justify-content: space-between; }
.gap-2 { gap: 8px; }
.gap-3 { gap: 12px; }
.mb-4 { margin-bottom: 16px; }
.mb-6 { margin-bottom: 24px; }

/* 3-column grid */
.grid-3 {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
}

/* ── SECTION TITLE ───────────────────────── */
.section-title {
  font-family: 'Syne', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: var(--ink);
  letter-spacing: -0.02em;
  margin-bottom: 16px;
}

/* ── CARD ─────────────────────────────────── */
.card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  overflow: hidden;
  padding: 22px;
}
.card-head {
  padding: 18px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.card-title {
  font-family: 'Syne', sans-serif;
  font-size: 13px;
  font-weight: 700;
  color: var(--ink);
  letter-spacing: -0.02em;
}
.card-sub { font-size: 11px; color: var(--muted); margin-top: 2px; }

/* ── STAT CARDS ───────────────────────────── */
.stat-num {
  font-family: 'Syne', sans-serif;
  font-size: 28px;
  font-weight: 800;
  color: var(--ink);
  letter-spacing: -0.04em;
  line-height: 1;
  margin-bottom: 4px;
}
.stat-label {
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  color: var(--muted);
}

/* ── FORMS ────────────────────────────────── */
.form-group { margin-bottom: 16px; }
.form-group:last-of-type { margin-bottom: 20px; }

.form-label {
  display: block;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.4px;
  text-transform: uppercase;
  color: var(--ink3);
  margin-bottom: 6px;
}

.form-input,
.form-textarea,
.form-select {
  width: 100%;
  padding: 9px 13px;
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: var(--r);
  font-size: 13px;
  font-family: 'DM Sans', sans-serif;
  color: var(--ink);
  outline: none;
  transition: border-color 0.18s, box-shadow 0.18s;
}
.form-input:focus,
.form-textarea:focus,
.form-select:focus {
  border-color: var(--teal);
  box-shadow: 0 0 0 3px rgba(13,148,136,0.1);
  background: var(--surface);
}
.form-input::placeholder,
.form-textarea::placeholder {
  color: var(--muted2);
}

.form-textarea {
  min-height: 90px;
  resize: vertical;
  line-height: 1.6;
}

.form-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238896a7' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 32px;
  cursor: pointer;
}

/* File input styling */
.form-input[type="file"] {
  padding: 7px 13px;
  cursor: pointer;
  color: var(--ink3);
  font-size: 12px;
}
.form-input[type="file"]::-webkit-file-upload-button {
  padding: 4px 10px;
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 5px;
  font-size: 11px;
  font-family: 'DM Sans', sans-serif;
  font-weight: 600;
  color: var(--ink3);
  cursor: pointer;
  margin-right: 10px;
  transition: background 0.15s;
}
.form-input[type="file"]::-webkit-file-upload-button:hover {
  background: var(--surface3);
}

/* Number input — hide spin buttons */
.form-input[type="number"]::-webkit-inner-spin-button,
.form-input[type="number"]::-webkit-outer-spin-button {
  opacity: 0.4;
}

/* ── TABLE ────────────────────────────────── */
table { width:100%; border-collapse:collapse; font-size:12.5px; }
th {
  padding: 10px 22px;
  text-align: left;
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  color: var(--muted2);
  border-bottom: 1px solid var(--border);
  background: var(--surface2);
}
td {
  padding: 12px 22px;
  color: var(--ink3);
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
}
tr:last-child td { border-bottom: none; }
tr:hover td { background: var(--bg); }
.td-actions { display:flex; gap:6px; }

/* ── BADGES ───────────────────────────────── */
.badge {
  display: inline-block;
  padding: 2px 9px;
  border-radius: 20px;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.3px;
  text-transform: uppercase;
  border: 1px solid;
}
.badge-active  { background:var(--teal-light);   color:var(--teal2);  border-color:var(--teal-border); }
.badge-inactive{ background:var(--surface2);     color:var(--muted);  border-color:var(--border); }
.badge-done    { background:var(--green-light);  color:var(--green);  border-color:var(--green-border); }
.badge-prog    { background:var(--teal-light);   color:var(--teal2);  border-color:var(--teal-border); }
.badge-wait    { background:var(--amber-light);  color:var(--amber);  border-color:var(--amber-border); }
.badge-no      { background:var(--surface2);     color:var(--muted);  border-color:var(--border); }

/* ── PROGRESS ─────────────────────────────── */
.prog-bar { height: 4px; background: var(--surface2); border-radius: 2px; overflow:hidden; }
.prog-fill { height:100%; border-radius:2px; background: var(--teal); }
.prog-row { display:flex; align-items:center; gap:8px; }
.prog-txt { font-family:'JetBrains Mono',monospace; font-size:10px; color:var(--muted); min-width:28px; }

/* ── ALERTS ───────────────────────────────── */
.alert { padding:11px 16px; border-radius:var(--r); font-size:13px; margin-bottom:16px; border:1px solid; }
.alert-success { background:var(--green-light); border-color:var(--green-border); color:var(--green); }
.alert-error   { background:var(--red-light);   border-color:var(--red-border);   color:var(--red); }

/* Card inside page — remove padding overlap with table */
.card > table { margin: -22px; width: calc(100% + 44px); }
.card > .section-title + table { margin-top: 0; }
.card > .section-title { margin-bottom: 16px; }
</style>
</head>
<body>

<aside class="sidebar">
  <a href="{{ route('teacher.dashboard') }}" class="sidebar-logo">
    <div class="logo-icon"><img src="{{ asset('logo/hyperlogo.jpg') }}" alt="HyperEdge"></div>
    <div class="logo-text">HyperEdge</div>
    <span class="teacher-chip">Teacher</span>
  </a>

  <div class="sidebar-user">
    <div class="user-row">
      <div class="user-av">{{ Auth::user()->initials }}</div>
      <div>
        <div class="user-name">{{ Auth::user()->full_name }}</div>
        <div class="user-role">Instructor</div>
      </div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section">Overview</div>
    <a href="{{ route('teacher.dashboard') }}" class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
      ⊞ Dashboard
    </a>

    <div class="nav-section">Content</div>
    <a href="{{ route('teacher.modules.index') }}" class="nav-item {{ request()->routeIs('teacher.modules.*') ? 'active' : '' }}">
      📚 Modules
    </a>
    <a href="{{ route('teacher.modules.create') }}" class="nav-item">
      ＋ New Module
    </a>
  </nav>

  <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="logout-btn">↩ Sign out</button>
    </form>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <div class="topbar-title">@yield('topbar-title', 'Teacher Dashboard')</div>
    <div class="topbar-right">
      <div class="tbar-date">{{ now()->format('D · M j · Y') }}</div>
      <a href="{{ route('teacher.modules.create') }}" class="btn btn-primary">+ New Module</a>
    </div>
  </div>

  <div class="page">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error') || $errors->any())
      <div class="alert alert-error">{{ session('error') ?? $errors->first() }}</div>
    @endif
    @yield('content')
  </div>
</main>

</body>
</html>