@extends('layouts.student')
@section('title', 'My Certificate')
@section('content')

<div class="page">

  {{-- Heading --}}
  <div class="greeting" style="margin-bottom:32px;padding-bottom:24px;">
    <div class="greeting-text">
      <div class="greeting-sub">Achievement</div>
      <div class="greeting-title">My <em>Certificate</em></div>
      <div class="greeting-copy">Your official HyperEdge HTML Certification credential.</div>
    </div>
  </div>

  @if($certificate)
    <div style="max-width:620px;">

      {{-- Certificate card (dark, like the cert-card in dashboard) --}}
      <div style="background:linear-gradient(135deg,var(--ink) 0%,#1e1c16 100%);border-radius:16px;padding:40px;position:relative;overflow:hidden;margin-bottom:20px;">
        {{-- Decorative glow --}}
        <div style="position:absolute;top:-60px;right:-60px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(43,79,255,0.25),transparent 70%);pointer-events:none;"></div>
        <div style="position:absolute;bottom:-50px;left:-30px;width:160px;height:160px;border-radius:50%;background:radial-gradient(circle,rgba(43,79,255,0.1),transparent 70%);pointer-events:none;"></div>

        <div style="position:relative;z-index:1;">
          <div style="font-size:9px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:rgba(255,255,255,0.35);margin-bottom:24px;">
            Certificate of Completion
          </div>

          <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-bottom:6px;">This certifies that</div>
          <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:32px;font-weight:800;letter-spacing:-0.04em;color:#fff;margin-bottom:6px;">
            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
          </div>
          <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-bottom:24px;">has successfully completed the</div>

          <div style="font-size:18px;font-weight:700;color:var(--accent);letter-spacing:-0.02em;margin-bottom:28px;">
            HyperEdge Academy — HTML Developer Certification
          </div>

          {{-- Certificate code box --}}
          <div style="display:inline-block;background:rgba(43,79,255,0.15);border:1px solid rgba(43,79,255,0.3);border-radius:10px;padding:14px 28px;margin-bottom:24px;">
            <div style="font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.35);margin-bottom:6px;">Certificate Code</div>
            <div style="font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;letter-spacing:0.15em;color:#fff;">
              {{ $certificate->certificate_code }}
            </div>
          </div>

          <div style="font-size:12px;color:rgba(255,255,255,0.35);">
            Issued {{ $certificate->issued_at->format('F j, Y') }}
            &nbsp;·&nbsp;
            📧 Sent to {{ Auth::user()->email }}
          </div>
        </div>
      </div>

      {{-- Info card --}}
      <div class="section-card">
        <div class="section-header">
          <div class="section-title">Certificate Details</div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div>
            <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Recipient</div>
            <div style="font-size:14px;font-weight:600;color:var(--ink);">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
          </div>
          <div>
            <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Program</div>
            <div style="font-size:14px;font-weight:600;color:var(--ink);">HTML Developer Certification</div>
          </div>
          <div>
            <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Date Issued</div>
            <div style="font-size:14px;font-weight:600;color:var(--ink);">{{ $certificate->issued_at->format('F j, Y') }}</div>
          </div>
          <div>
            <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">Certificate Code</div>
            <div style="font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:700;color:var(--accent);">{{ $certificate->certificate_code }}</div>
          </div>
        </div>
      </div>
    </div>

  @else
    {{-- Not yet earned --}}
    <div class="section-card" style="max-width:540px;text-align:center;padding:56px 36px;">
      <div style="width:64px;height:64px;border-radius:16px;background:var(--surface2);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 20px;">🏅</div>
      <div style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:8px;">Not Yet Earned</div>
      <div style="font-size:22px;font-weight:800;letter-spacing:-0.03em;color:var(--ink);margin-bottom:10px;">Certificate Pending</div>
      <div style="font-size:13px;color:var(--ink3);line-height:1.7;margin-bottom:28px;">
        Complete all modules and pass the final exam to earn your official
        HTML Developer Certificate.
      </div>
      <a href="{{ route('student.dashboard') }}"
        style="display:inline-flex;align-items:center;gap:8px;padding:10px 24px;background:var(--accent);color:#fff;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;letter-spacing:0.1px;transition:background 0.2s;"
        onmouseover="this.style.background='var(--accent2)'"
        onmouseout="this.style.background='var(--accent)'">
        Continue Learning →
      </a>
    </div>
  @endif

</div>

@endsection