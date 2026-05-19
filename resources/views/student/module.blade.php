@extends('layouts.student')
@section('title', $module->title)
@section('content')

<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="{{ route('student.dashboard') }}" class="btn btn-ghost btn-sm">← Back</a>
    <div>
        <h1 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;">Module {{ $module->order }}: {{ $module->title }}</h1>
        <p style="color:var(--muted);font-size:13px;margin-top:2px;">{{ $module->description }}</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">

    {{-- Lessons --}}
    <div>
        <div class="section-title" style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;margin-bottom:12px;">Lessons</div>
        @forelse($module->lessons as $lesson)
        @php $isDone = in_array($lesson->id, $completedLessons); @endphp
        <div class="card" style="margin-bottom:12px;display:flex;align-items:center;gap:16px;">
            <div style="width:36px;height:36px;border-radius:8px;background:{{ $isDone ? 'rgba(34,197,94,0.15)' : 'rgba(46,127,255,0.1)' }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
                {{ $isDone ? '✓' : ($lesson->type === 'video' ? '▶' : '📄') }}
            </div>
            <div style="flex:1;">
                <div style="font-weight:500;font-size:14px;margin-bottom:3px;">{{ $lesson->title }}</div>
                <div style="font-size:12px;color:var(--muted);">{{ strtoupper($lesson->type) }}</div>
            </div>
            <div style="display:flex;gap:8px;">
                @if($lesson->video_url)
                    <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-primary btn-sm" onclick="markComplete({{ $lesson->id }})">Watch →</a>
                @elseif($lesson->file_path)
                    <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" class="btn btn-ghost btn-sm" onclick="markComplete({{ $lesson->id }})">View →</a>
                @endif
                @if(!$isDone)
                <button onclick="markComplete({{ $lesson->id }}, this)" class="btn btn-ghost btn-sm">Mark Done</button>
                @endif
            </div>
        </div>
        @empty
        <div class="card" style="text-align:center;color:var(--muted);padding:32px;">No lessons yet.</div>
        @endforelse
    </div>

    {{-- Sidebar: Quiz --}}
    <div>
        @if($module->quiz)
        <div class="card" style="text-align:center;">
            <div style="font-size:28px;margin-bottom:8px;">📝</div>
            <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;margin-bottom:6px;">Module Assessment</div>
            <div style="font-size:13px;color:var(--muted);margin-bottom:16px;">
                {{ $module->quiz->questions->count() }} questions &middot; Pass {{ $module->quiz->passing_score }}/{{ $module->quiz->total_points }}
            </div>
            @if($progress->is_completed)
                <div style="color:#86efac;font-size:13px;font-weight:600;">✓ Passed — Next module unlocked!</div>
            @else
                <a href="{{ route('student.quiz.show', $module->quiz->id) }}" class="btn btn-primary" style="width:100%;justify-content:center;">
                    Take Assessment →
                </a>
            @endif
        </div>
        @else
        <div class="card" style="text-align:center;color:var(--muted);padding:28px;font-size:13px;">
            No quiz yet for this module.
        </div>
        @endif

        {{-- Completion status --}}
        <div class="card" style="margin-top:12px;">
            <div style="font-size:13px;font-weight:600;margin-bottom:10px;">Lesson Progress</div>
            @foreach($module->lessons as $lesson)
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <div style="width:14px;height:14px;border-radius:50%;background:{{ in_array($lesson->id, $completedLessons) ? '#22c55e' : 'rgba(255,255,255,0.1)' }};flex-shrink:0;"></div>
                <span style="font-size:12px;color:var(--muted);">{{ Str::limit($lesson->title, 30) }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
function markComplete(lessonId, btn) {
    fetch(`/student/lesson/${lessonId}/complete`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Content-Type': 'application/json' }
    }).then(() => { location.reload(); });
}
</script>
@endsection
