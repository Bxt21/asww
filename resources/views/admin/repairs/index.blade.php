@extends('layouts.app')

@section('title', 'Admin - All Repairs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">All Repair Requests</h1>
        <p class="text-muted mb-0">Manage all repair complaints from users.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-people"></i> Manage Users
        </a>
        <a href="{{ route('admin.repairs.print-history') }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-printer"></i> Print History
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Complaint</th>
                        <th>Date/Time</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($repairs as $repair)
                        <tr>
                            <td>
                                <strong>{{ $repair->user->full_name ?: $repair->user->name }}</strong>
                            </td>
                            <td>{{ Str::limit($repair->complaint, 50) }}</td>
                            <td>{{ $repair->complaint_date_time->format('M d, Y H:i') }}</td>
                            <td>
                                @if($repair->diagnosis_status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($repair->diagnosis_status === 'declined')
                                    <span class="badge bg-danger">Declined</span>
                                @elseif($repair->diagnosis_status === 'in_progress')
                                    <span class="badge bg-info">In Progress</span>
                                @else
                                    <span class="badge bg-success">Completed</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($repair->diagnosis_status === 'pending')
                                    <form action="{{ route('admin.repairs.accept', $repair) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success me-1">
                                            <i class="bi bi-check-circle"></i> Accept
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.repairs.decline', $repair) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger me-1" onclick="return confirm('Are you sure you want to decline this repair request?')">
                                            <i class="bi bi-x-circle"></i> Decline
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.repairs.show', $repair) }}" class="btn btn-sm btn-outline-primary">
                                        View & Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No repair requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
