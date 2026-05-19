@extends('layouts.teacher')
@section('title', $module->title)
@section('content')

<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
        <a href="{{ route('teacher.modules.index') }}" class="btn btn-ghost btn-sm">Back</a>
        <div>
            <div class="section-title" style="margin-bottom:4px;">{{ $module->title }}</div>
            <div style="font-size:13px;color:var(--muted);">Module {{ $module->order }} - {{ $module->lessons->count() }} lesson(s)</div>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('teacher.modules.edit', $module->id) }}" class="btn btn-ghost">Edit Module</a>
        @if($module->quiz)
            <a href="{{ route('teacher.quiz.questions', $module->quiz->id) }}" class="btn btn-primary">Manage Quiz</a>
        @else
            <a href="{{ route('teacher.quiz.create', $module->id) }}" class="btn btn-primary">Create Quiz</a>
        @endif
    </div>
</div>

<div class="grid-3 mb-6">
    <div class="card">
        <div class="stat-num">{{ $module->lessons->count() }}</div>
        <div class="stat-label">Lessons</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $module->quiz ? $module->quiz->questions->count() : 0 }}</div>
        <div class="stat-label">Quiz Questions</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $module->is_active ? 'Live' : 'Draft' }}</div>
        <div class="stat-label">Status</div>
    </div>
</div>

<div class="card mb-6">
    <div class="section-title">Module Details</div>
    <p style="font-size:13px;color:rgba(255,255,255,0.78);line-height:1.6;">
        {{ $module->description ?: 'No description added yet.' }}
    </p>
</div>

<div class="card mb-6">
    <div class="section-title">Add Lesson</div>
    <form method="POST" action="{{ route('teacher.modules.addLesson', $module->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Lesson Title</label>
                <input class="form-input" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Type</label>
                <select class="form-select" name="type" id="lesson-type" required>
                    <option value="video" @selected(old('type') === 'video')>Video Link</option>
                    <option value="pdf" @selected(old('type') === 'pdf')>PDF File</option>
                    <option value="ppt" @selected(old('type') === 'ppt')>PowerPoint File</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Order</label>
                <input class="form-input" type="number" name="order" value="{{ old('order', $module->lessons->count() + 1) }}" min="1" required>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group" id="video-url-group" style="grid-column:span 2;">
                <label class="form-label">Video URL</label>
                <input class="form-input" type="url" name="video_url" id="video-url" value="{{ old('video_url') }}" placeholder="https://example.com/video">
            </div>
            <div class="form-group" id="upload-file-group">
                <label class="form-label">Upload File</label>
                <input class="form-input" type="file" name="file" id="lesson-file" accept=".pdf,.ppt,.pptx">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Add Lesson</button>
    </form>
</div>

<div class="card">
    <div class="section-title">Lessons</div>
    <table>
        <thead>
            <tr><th>#</th><th>Title</th><th>Type</th><th>Content</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($module->lessons as $lesson)
                <tr>
                    <td style="color:var(--blue-accent);font-weight:700;">{{ $lesson->order }}</td>
                    <td style="font-weight:500;">{{ $lesson->title }}</td>
                    <td>{{ strtoupper($lesson->type) }}</td>
                    <td style="color:var(--muted);">
                        @if($lesson->video_url)
                            <a href="{{ $lesson->video_url }}" target="_blank" style="color:var(--blue-accent);">Open video</a>
                        @elseif($lesson->file_path)
                            <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" style="color:var(--blue-accent);">Open file</a>
                        @else
                            No content
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('teacher.lessons.delete', $lesson->id) }}" onsubmit="return confirm('Delete this lesson?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:28px;">No lessons yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@section('scripts')
<script>
    const lessonType = document.getElementById('lesson-type');
    const videoGroup = document.getElementById('video-url-group');
    const fileGroup = document.getElementById('upload-file-group');
    const videoInput = document.getElementById('video-url');
    const fileInput = document.getElementById('lesson-file');

    function syncLessonFields() {
        const isVideo = lessonType.value === 'video';

        videoGroup.style.display = isVideo ? 'block' : 'none';
        fileGroup.style.display = isVideo ? 'none' : 'block';

        videoInput.required = isVideo;
        fileInput.required = !isVideo;

        if (isVideo) {
            fileInput.value = '';
        } else {
            videoInput.value = '';
        }
    }

    lessonType.addEventListener('change', syncLessonFields);
    syncLessonFields();
</script>
@endsection
