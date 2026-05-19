@extends('layouts.teacher')
@section('title', 'Quiz Questions')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
        <a href="{{ route('teacher.modules.show', $quiz->module->id) }}" class="btn btn-ghost btn-sm">Back</a>
        <div>
            <div class="section-title" style="margin-bottom:4px;">{{ $quiz->title }}</div>
            <div style="font-size:13px;color:var(--muted);">{{ $quiz->module->title }} • {{ $quiz->questions->count() }} question(s)</div>
        </div>
    </div>
</div>

<div class="grid-3 mb-6">
    <div class="card">
        <div class="stat-num">{{ $quiz->questions->count() }}</div>
        <div class="stat-label">Questions</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $quiz->passing_score }}</div>
        <div class="stat-label">Passing Score</div>
    </div>
    <div class="card">
        <div class="stat-num">{{ $quiz->total_points }}</div>
        <div class="stat-label">Total Points</div>
    </div>
</div>

<div class="card mb-6">
    <div class="section-title">Add Question</div>
    <form method="POST" action="{{ route('teacher.quiz.addQuestion', $quiz->id) }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Question</label>
            <textarea class="form-textarea" name="question_text" required>{{ old('question_text') }}</textarea>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Choice A</label>
                <input class="form-input" name="choice_a" value="{{ old('choice_a') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Choice B</label>
                <input class="form-input" name="choice_b" value="{{ old('choice_b') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Choice C</label>
                <input class="form-input" name="choice_c" value="{{ old('choice_c') }}" required>
            </div>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Choice D</label>
                <input class="form-input" name="choice_d" value="{{ old('choice_d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Correct Answer</label>
                <select class="form-select" name="correct_answer" required>
                    <option value="a">A</option>
                    <option value="b">B</option>
                    <option value="c">C</option>
                    <option value="d">D</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Points</label>
                <input class="form-input" type="number" name="points" value="{{ old('points', 1) }}" min="1" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Add Question</button>
    </form>
</div>

<div class="card">
    <div class="section-title">Questions</div>
    <table>
        <thead>
            <tr><th>Question</th><th>Answer</th><th>Points</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($quiz->questions as $question)
                <tr>
                    <td style="font-weight:500;">{{ $question->question_text }}</td>
                    <td style="color:var(--blue-accent);font-weight:700;">{{ strtoupper($question->correct_answer) }}</td>
                    <td>{{ $question->points }}</td>
                    <td>
                        <form method="POST" action="{{ route('teacher.quiz.deleteQuestion', $question->id) }}" onsubmit="return confirm('Delete this question?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:28px;">No questions yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
