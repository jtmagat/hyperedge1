@extends('layouts.admin')
@section('title', 'Add Facilitator')
@section('content')

<div style="max-width:480px;">
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('admin.teachers.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        <div class="section-title" style="margin-bottom:0;">New Facilitator Account</div>
    </div>

    <div class="card">
        <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">
            A temporary password will be emailed to the facilitator. They can change it after first login.
        </p>
        <form method="POST" action="{{ route('admin.teachers.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">First name</label>
                <input class="form-input" name="first_name" value="{{ old('first_name') }}" placeholder="Juan" required>
            </div>
            <div class="form-group">
                <label class="form-label">Last name</label>
                <input class="form-input" name="last_name" value="{{ old('last_name') }}" placeholder="dela Cruz" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email address</label>
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="facilitator@school.edu" required>
            </div>
            <button type="submit" class="btn-full" style="margin-top:8px;">Create & Send Credentials</button>
        </form>
    </div>
</div>

@endsection
