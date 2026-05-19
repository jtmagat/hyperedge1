@extends('layouts.teacher')
@section('title', 'Edit Module')
@section('content')

<div style="max-width:560px;">
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('teacher.modules.show', $module->id) }}" class="btn btn-ghost btn-sm">Back</a>
        <div class="section-title" style="margin-bottom:0;">Edit Module</div>
    </div>
    <div class="card">
        <form method="POST" action="{{ route('teacher.modules.update', $module->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Module Title</label>
                <input class="form-input" name="title" value="{{ old('title', $module->title) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-textarea" name="description">{{ old('description', $module->description) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Module Order</label>
                <input class="form-input" type="number" name="order" value="{{ old('order', $module->order) }}" min="1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-select" name="is_active">
                    <option value="1" @selected(old('is_active', $module->is_active) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', $module->is_active) == 0)>Draft</option>
                </select>
            </div>
            <button type="submit" class="btn-full">Save Changes</button>
        </form>
    </div>
</div>

@endsection
