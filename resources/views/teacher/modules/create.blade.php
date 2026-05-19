@extends('layouts.teacher')
@section('title', 'Create Module')
@section('content')

<div style="max-width:560px;">
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('teacher.modules.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        <div class="section-title" style="margin-bottom:0;">New Module</div>
    </div>
    <div class="card">
        <form method="POST" action="{{ route('teacher.modules.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Module Title</label>
                <input class="form-input" name="title" value="{{ old('title') }}" placeholder="e.g. Introduction to HTML" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-textarea" name="description" placeholder="What will students learn in this module?">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Module Order (1 = first)</label>
                <input class="form-input" type="number" name="order" value="{{ old('order', 1) }}" min="1" required>
            </div>
            <button type="submit" class="btn-full">Create Module</button>
        </form>
    </div>
</div>

@endsection
