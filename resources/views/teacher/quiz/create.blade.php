@extends('layouts.teacher')
@section('title', 'Create Quiz')
@section('content')

<div style="max-width:560px;">
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('teacher.modules.show', $module->id) }}" class="btn btn-ghost btn-sm">Back</a>
        <div>
            <div class="section-title" style="margin-bottom:4px;">Create Quiz</div>
            <div style="font-size:13px;color:var(--muted);">{{ $module->title }}</div>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('teacher.quiz.store', $module->id) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Quiz Title</label>
                <input class="form-input" name="title" value="{{ old('title', $module->title.' Quiz') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Quiz Type</label>
                <select class="form-select" name="type" required>
                    <option value="module_assessment" @selected(old('type') === 'module_assessment')>Module Assessment</option>
                    <option value="final_exam" @selected(old('type') === 'final_exam')>Final Exam</option>
                </select>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Passing Score</label>
                    <input class="form-input" type="number" name="passing_score" value="{{ old('passing_score', 7) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Total Points</label>
                    <input class="form-input" type="number" name="total_points" value="{{ old('total_points', 10) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Randomize</label>
                    <select class="form-select" name="randomize">
                        <option value="0">No</option>
                        <option value="1" @selected(old('randomize') == 1)>Yes</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-full">Create Quiz</button>
        </form>
    </div>
</div>

@endsection
