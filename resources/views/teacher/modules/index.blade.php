@extends('layouts.teacher')
@section('title', 'Modules')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div class="section-title">All Modules</div>
    <a href="{{ route('teacher.modules.create') }}" class="btn btn-primary">+ New Module</a>
</div>

<div class="card">
    <table>
        <thead><tr><th>#</th><th>Title</th><th>Lessons</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($modules as $module)
            <tr>
                <td style="color:var(--blue-accent);font-weight:700;">{{ $module->order }}</td>
                <td style="font-weight:500;">{{ $module->title }}</td>
                <td style="color:var(--muted);">—</td>
                <td><span class="badge {{ $module->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $module->is_active ? 'Active' : 'Draft' }}</span></td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('teacher.modules.show', $module->id) }}" class="btn btn-ghost btn-sm">Manage</a>
                        <a href="{{ route('teacher.modules.edit', $module->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('teacher.modules.destroy', $module->id) }}" onsubmit="return confirm('Delete this module?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:28px;">No modules yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
