@extends('layouts.student')
@section('title', 'Quiz Result')
@section('content')

<div style="max-width:560px;margin:60px auto;text-align:center;">
    @php $passed = session('passed'); $score = session('score'); $total = session('total'); @endphp

    <div style="font-size:64px;margin-bottom:16px;">{{ $passed ? '🎉' : '😔' }}</div>
    <h1 style="font-family:'Syne',sans-serif;font-size:28px;font-weight:800;margin-bottom:8px;">
        {{ $passed ? 'You Passed!' : 'Not Quite Yet' }}
    </h1>
    <p style="color:var(--muted);font-size:15px;margin-bottom:32px;">
        {{ $passed ? 'Great job! The next module is now unlocked.' : 'You can retake this quiz. Keep studying!' }}
    </p>

    <div class="card" style="margin-bottom:24px;">
        <div style="font-size:13px;color:var(--muted);margin-bottom:6px;">Your Score</div>
        <div style="font-family:'Syne',sans-serif;font-size:52px;font-weight:800;color:{{ $passed ? '#22c55e' : '#ef4444' }};">
            {{ $score }}<span style="font-size:24px;color:var(--muted);">/{{ $total }}</span>
        </div>
        <div style="font-size:14px;color:var(--muted);margin-top:6px;">
            Passing score: {{ $quiz->passing_score }}/{{ $total }}
        </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:center;">
        <a href="{{ route('student.dashboard') }}" class="btn btn-primary" style="padding:12px 24px;">
            {{ $passed ? 'Continue →' : '← Back to Dashboard' }}
        </a>
        @if(!$passed)
        <a href="{{ route('student.quiz.show', $quiz->id) }}" class="btn btn-ghost" style="padding:12px 24px;">Retake Quiz</a>
        @endif
    </div>
</div>

@endsection
