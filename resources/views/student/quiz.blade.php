@extends('layouts.student')
@section('title', $quiz->title)
@section('content')

<div style="max-width:720px;margin:0 auto;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
        <a href="{{ route('student.dashboard') }}" class="btn btn-ghost btn-sm">← Back</a>
        <div>
            <h1 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;">{{ $quiz->title }}</h1>
            <p style="color:var(--muted);font-size:13px;margin-top:2px;">
                {{ $questions->count() }} questions &middot; Passing score: {{ $quiz->passing_score }}/{{ $quiz->total_points }}
                @if($attemptCount > 0) &middot; Attempt #{{ $attemptCount + 1 }} @endif
            </p>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;background:rgba(245,158,11,0.06);border-color:rgba(245,158,11,0.2);">
        <div style="font-size:13px;color:#fcd34d;display:flex;align-items:center;gap:8px;">
            <span>⚠</span>
            <span>Answers will not be shown after submission. Only your score will be displayed.</span>
        </div>
    </div>

    <form method="POST" action="{{ route('student.quiz.submit', $quiz->id) }}">
        @csrf
        @foreach($questions as $i => $question)
        <div class="card" style="margin-bottom:14px;">
            <div style="font-size:13px;color:var(--muted);margin-bottom:8px;">Question {{ $i + 1 }} of {{ $questions->count() }}</div>
            <div style="font-size:15px;font-weight:600;margin-bottom:16px;line-height:1.5;">{{ $question->question_text }}</div>
            @foreach(['a','b','c','d'] as $letter)
            <label style="display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:8px;border:0.5px solid rgba(255,255,255,0.08);margin-bottom:8px;cursor:pointer;transition:all 0.15s;" onmouseover="this.style.borderColor='rgba(46,127,255,0.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.08)'">
                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $letter }}" required style="accent-color:var(--blue-glow);">
                <span style="font-size:13px;">
                    <strong style="color:var(--blue-accent);margin-right:6px;">{{ strtoupper($letter) }}.</strong>
                    {{ $question->{'choice_'.$letter} }}
                </span>
            </label>
            @endforeach
        </div>
        @endforeach

        <div style="display:flex;justify-content:flex-end;margin-top:8px;">
            <button type="submit" class="btn btn-primary" style="padding:12px 28px;font-size:15px;" onclick="return confirm('Submit your answers? This cannot be undone.')">
                Submit Quiz →
            </button>
        </div>
    </form>
</div>

@endsection
