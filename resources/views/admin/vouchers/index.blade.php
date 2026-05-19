@extends('layouts.admin')
@section('title', 'Vouchers')
@section('content')

<div class="grid-2 mb-6" style="align-items:start;">

    {{-- Generate vouchers --}}
    <div class="card">
        <div class="section-title mb-4">Generate Vouchers</div>
        <form method="POST" action="{{ route('admin.vouchers.generate') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Assign to Student (optional)</label>
                <select class="form-select" name="assigned_to">
                    <option value="">— Unassigned —</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->full_name }} ({{ $student->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Quantity</label>
                <input class="form-input" type="number" name="quantity" value="1" min="1" max="50" required>
            </div>
            <button type="submit" class="btn-full">Generate</button>
        </form>
    </div>

    {{-- Pending approvals --}}
    <div class="card">
        <div class="section-title mb-4">Pending Approvals</div>
        @php $pending = $vouchers->where('is_paid', true)->where('is_approved', false); @endphp
        @forelse($pending as $v)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:0.5px solid var(--border);">
            <div style="flex:1;">
                <div style="font-size:13px;font-weight:600;color:#fcd34d;">{{ $v->code }}</div>
                <div style="font-size:12px;color:var(--muted);">{{ $v->assignedTo?->full_name ?? 'Unassigned' }}</div>
            </div>
            <form method="POST" action="{{ route('admin.vouchers.approve', $v->id) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-success btn-sm">Approve</button>
            </form>
        </div>
        @empty
        <p style="font-size:13px;color:var(--muted);text-align:center;padding:20px 0;">No pending approvals.</p>
        @endforelse
    </div>
</div>

{{-- All vouchers table --}}
<div class="card">
    <div class="section-title mb-4">All Vouchers</div>
    <table>
        <thead>
            <tr><th>Code</th><th>Assigned To</th><th>Paid</th><th>Approved</th><th>Used</th><th>Created</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($vouchers as $v)
            <tr>
                <td><code style="font-family:monospace;font-size:12px;color:var(--blue-accent);">{{ $v->code }}</code></td>
                <td style="color:var(--muted);">{{ $v->assignedTo?->full_name ?? '—' }}</td>
                <td><span class="badge {{ $v->is_paid ? 'badge-active' : 'badge-inactive' }}">{{ $v->is_paid ? 'Yes' : 'No' }}</span></td>
                <td><span class="badge {{ $v->is_approved ? 'badge-approved' : 'badge-pending' }}">{{ $v->is_approved ? 'Yes' : 'Pending' }}</span></td>
                <td><span class="badge {{ $v->is_used ? 'badge-inactive' : 'badge-active' }}">{{ $v->is_used ? 'Used' : 'Available' }}</span></td>
                <td style="color:var(--muted);">{{ $v->created_at->format('M j, Y') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.vouchers.destroy', $v->id) }}" onsubmit="return confirm('Delete this voucher?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:28px;">No vouchers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
