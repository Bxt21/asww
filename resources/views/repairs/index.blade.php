@extends('layouts.app')

@section('title', 'My Repair Requests')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">My Repair Requests</h1>
        <p class="text-muted mb-0">A list of all your repair complaints and their status.</p>
    </div>
    <a href="{{ route('repairs.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Repair Request
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Complaint</th>
                        <th>Date/Time</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($repairs as $repair)
                    <tr>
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
                            <a href="{{ route('repairs.show', $repair) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No repair requests found. <a href="{{ route('repairs.create') }}">Create one now</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
