@extends('layouts.teacher')
@section('title', 'Dashboard')
@section('topbar-title', 'Teacher Dashboard')
@section('content')

<style>
  :root {
    --teal:        #0d9488;
    --teal2:       #0f766e;
    --teal3:       #14b8a6;
    --teal-light:  #f0fdfa;
    --teal-border: rgba(13,148,136,0.2);
    --slate:       #1e293b;
    --slate2:      #273548;
    --slate-light: #f1f5f9;
    --slate-border:rgba(30,41,59,0.15);
  }

  .dash-wrap {
    max-width: 1140px;
    margin: 0 auto;
    padding-bottom: 64px;
  }

  /* ── PAGE HEADER ───────────────────────── */
  .dash-header {
    padding: 40px 0 28px;
    border-bottom: 2px solid var(--ink);
    margin-bottom: 36px;
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: end;
    gap: 20px;
    opacity: 0;
    transform: translateY(16px);
  }
  .dash-headline {
    font-family: 'Syne', sans-serif;
    font-size: 38px;
    font-weight: 800;
    letter-spacing: -0.05em;
    color: var(--ink);
    line-height: 1;
    margin-bottom: 6px;
  }
  .dash-headline span { color: var(--teal); }
  .dash-sub { font-size: 13px; color: var(--muted); }
  .dash-cta {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 11px 22px;
    background: var(--slate);
    color: #fff;
    border-radius: var(--r);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    letter-spacing: -0.01em;
  }
  .dash-cta:hover { background: var(--slate2); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(30,41,59,0.18); }

  /* ── KPI STRIP ──────────────────────────── */
  .kpi-strip {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden;
    margin-bottom: 36px;
    background: var(--surface);
    opacity: 0;
    transform: translateY(12px);
  }
  .kpi {
    padding: 28px 24px;
    border-right: 1px solid var(--border);
    transition: background 0.2s;
    position: relative;
    overflow: hidden;
  }
  .kpi:last-child { border-right: none; }
  .kpi:hover { background: var(--bg); }
  .kpi-label {
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 14px;
  }
  .kpi-value {
    font-family: 'Syne', sans-serif;
    font-size: 46px;
    font-weight: 800;
    letter-spacing: -0.06em;
    color: var(--ink);
    line-height: 1;
  }
  .kpi-value.teal  { color: var(--teal2); }
  .kpi-value.slate { color: var(--slate); }
  .kpi-accent {
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--teal);
  }

  /* ── MAIN LAYOUT ────────────────────────── */
  .dash-grid {
    display: grid;
    grid-template-columns: 1fr 220px;
    gap: 28px;
    align-items: start;
  }

  /* ── SECTION HEADING ────────────────────── */
  .section-label {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border);
    opacity: 0;
  }
  .section-label-text {
    font-family: 'Syne', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--ink);
  }
  .section-count {
    font-size: 10px;
    color: var(--muted);
    font-weight: 400;
    margin-left: 6px;
  }
  .section-label-link {
    font-size: 11px;
    color: var(--muted);
    text-decoration: none;
    transition: color 0.2s;
  }
  .section-label-link:hover { color: var(--teal); }

  /* ── MODULE ROWS ────────────────────────── */
  .module-row {
    display: grid;
    grid-template-columns: 50px 1fr auto;
    align-items: center;
    gap: 18px;
    padding: 14px 0;
    border-bottom: 1px solid var(--border);
    opacity: 0;
    transform: translateX(-12px);
  }
  .module-row:last-child { border-bottom: none; }

  .mod-num {
    width: 50px;
    height: 50px;
    border-radius: var(--r);
    background: var(--teal-light);
    border: 1px solid var(--teal-border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: var(--teal2);
    letter-spacing: -0.03em;
    flex-shrink: 0;
  }
  .mod-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 3px;
    letter-spacing: -0.01em;
  }
  .mod-meta { font-size: 12px; color: var(--muted); }
  .mod-meta .dot { color: var(--muted2); margin: 0 4px; }

  .mod-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    border: 1px solid var(--border);
    border-radius: var(--r);
    font-size: 11px;
    font-weight: 600;
    color: var(--teal2);
    text-decoration: none;
    background: var(--teal-light);
    transition: all 0.18s;
    white-space: nowrap;
    font-family: 'DM Sans', sans-serif;
  }
  .mod-btn:hover {
    border-color: var(--teal);
    background: #ccfbf1;
    transform: translateY(-1px);
  }

  .empty-state {
    padding: 36px;
    text-align: center;
    border: 1px dashed var(--border2);
    border-radius: var(--r);
    color: var(--muted);
    font-size: 13px;
  }
  .empty-state a {
    color: var(--teal2);
    text-decoration: none;
    font-weight: 600;
  }
  .empty-state a:hover { text-decoration: underline; }

  /* ── QUICK ACTIONS ──────────────────────── */
  .actions-panel { opacity: 0; transform: translateX(12px); }
  .actions-head {
    font-family: 'Syne', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--ink);
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border);
  }
  .action-list { display: flex; flex-direction: column; gap: 6px; }
  .action-link {
    display: block;
    padding: 12px 14px;
    border: 1px solid var(--border);
    border-radius: var(--r);
    text-decoration: none;
    transition: all 0.18s;
  }
  .action-link:hover { border-color: var(--border2); background: var(--surface2); }
  .action-link.primary {
    background: var(--teal);
    border-color: var(--teal);
  }
  .action-link.primary:hover { background: var(--teal2); border-color: var(--teal2); }
  .action-eyebrow {
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 2px;
  }
  .action-link.primary .action-eyebrow { color: rgba(255,255,255,0.45); }
  .action-text {
    font-size: 12px;
    font-weight: 600;
    color: var(--ink2);
    letter-spacing: -0.01em;
  }
  .action-link.primary .action-text { color: #fff; }
</style>

<div class="dash-wrap">

  {{-- Header --}}
  <div class="dash-header" id="dh">
    <div>
      <div class="dash-headline">{{ $teacher->first_name }}'s Classroom<span>.</span></div>
      <div class="dash-sub">Manage your modules, lessons, and quizzes.</div>
    </div>
    <a href="{{ route('teacher.modules.create') }}" class="dash-cta">+ New Module</a>
  </div>

  {{-- KPIs --}}
  <div class="kpi-strip" id="ks">
    <div class="kpi">
      <div class="kpi-accent"></div>
      <div class="kpi-label">Your Modules</div>
      <div class="kpi-value teal">{{ $modules->count() }}</div>
    </div>
    <div class="kpi">
      <div class="kpi-label">Quizzes Created</div>
      <div class="kpi-value">{{ $totalQuizzes }}</div>
    </div>
    <div class="kpi">
      <div class="kpi-label">Total Students</div>
      <div class="kpi-value slate">{{ $totalStudents }}</div>
    </div>
  </div>

  {{-- Main Grid --}}
  <div class="dash-grid">

    {{-- Modules --}}
    <div>
      <div class="section-label" id="sl-mods">
        <div class="section-label-text">
          Modules
          <span class="section-count">{{ $modules->count() }}</span>
        </div>
        <a href="{{ route('teacher.modules.index') }}" class="section-label-link">View all →</a>
      </div>

      @forelse($modules as $module)
        <div class="module-row mod-row">
          <div class="mod-num">{{ str_pad($module->order, 2, '0', STR_PAD_LEFT) }}</div>
          <div>
            <div class="mod-title">{{ $module->title }}</div>
            <div class="mod-meta">
              {{ $module->lessons_count }} {{ Str::plural('lesson', $module->lessons_count) }}
              @if($module->quiz)
                <span class="dot">·</span>Quiz attached
              @endif
            </div>
          </div>
          <a href="{{ route('teacher.modules.show', $module->id) }}" class="mod-btn">Manage →</a>
        </div>
      @empty
        <div class="empty-state">
          No modules yet.<br>
          <a href="{{ route('teacher.modules.create') }}">Create your first module →</a>
        </div>
      @endforelse
    </div>

    {{-- Quick Actions --}}
    <div class="actions-panel" id="ap">
      <div class="actions-head">Quick Actions</div>
      <div class="action-list">
        <a href="{{ route('teacher.modules.create') }}" class="action-link primary">
          <div class="action-eyebrow">Modules</div>
          <div class="action-text">Create New Module</div>
        </a>
        <a href="{{ route('teacher.modules.index') }}" class="action-link">
          <div class="action-eyebrow">Modules</div>
          <div class="action-text">View All Modules</div>
        </a>
      </div>
    </div>

  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
  tl.to('#dh',      { opacity: 1, y: 0, duration: 0.6 })
    .to('#ks',      { opacity: 1, y: 0, duration: 0.5 }, '-=0.25')
    .to('#sl-mods', { opacity: 1, duration: 0.3 }, '-=0.1')
    .to('.mod-row', { opacity: 1, x: 0, duration: 0.35, stagger: 0.07 }, '-=0.1')
    .to('#ap',      { opacity: 1, x: 0, duration: 0.4 }, '-=0.45');
});
</script>

@endsection