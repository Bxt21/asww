@extends('layouts.app')

@section('title', 'Admin - Repair Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow">
            <!-- Card Header -->
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Repair Request Details</h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.repairs.print', $repair) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="bi bi-printer"></i> Print
                    </a>
                    <a href="{{ route('admin.repairs.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <form action="{{ route('admin.repairs.update', $repair) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <!-- User Information -->
                        <div class="col-12">
                            <h5 class="border-bottom pb-2 mb-3">User Information</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">First Name</label>
                            <div class="p-3 bg-light rounded">{{ $repair->user->first_name ?: 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Last Name</label>
                            <div class="p-3 bg-light rounded">{{ $repair->user->last_name ?: 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Rank</label>
                            <div class="p-3 bg-light rounded">{{ $repair->user->rank ?: 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Department</label>
                            <div class="p-3 bg-light rounded">{{ $repair->user->department ?: 'N/A' }}</div>
                        </div>

                        <!-- Repair Information -->
                        <div class="col-12 mt-4">
                            <h5 class="border-bottom pb-2 mb-3">Repair Information</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Repair Type</label>
                            <div class="p-3 bg-light rounded text-capitalize">{{ $repair->repair_type ?: 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Complaint Date & Time</label>
                            <div class="p-3 bg-light rounded">{{ $repair->complaint_date_time->format('M d, Y H:i') }}</div>
                        </div>

                        <!-- Complaint -->
                        <div class="col-12">
                            <label class="form-label fw-bold">Complaint</label>
                            <div class="p-3 bg-light rounded">{{ $repair->complaint }}</div>
                        </div>

                        <!-- Diagnosis Status -->
                        <div class="col-md-6">
                            <label for="diagnosis_status" class="form-label fw-bold">Diagnosis Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('diagnosis_status') is-invalid @enderror" id="diagnosis_status" name="diagnosis_status" required>
                                <option value="declined" {{ $repair->diagnosis_status === 'declined' ? 'selected' : '' }}>Declined</option>
                                <option value="in_progress" {{ $repair->diagnosis_status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $repair->diagnosis_status === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('diagnosis_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date Release -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date Release</label>
                            @if($repair->date_release)
                                <div class="p-3 bg-light rounded">
                                    <strong>{{ $repair->date_release->format('M d, Y') }}</strong>
                                </div>
                                <small class="text-muted">Automatically set when marked as done</small>
                            @else
                                <div class="p-3 bg-warning bg-opacity-10 rounded text-muted">Not yet released</div>
                                <small class="text-muted">Will be automatically set to today's date when you press "Done" button</small>
                            @endif
                        </div>

                        <!-- Diagnosis -->
                        <div class="col-12">
                            <label for="diagnosis" class="form-label fw-bold">Diagnosis</label>
                            <textarea class="form-control @error('diagnosis') is-invalid @enderror" id="diagnosis" name="diagnosis" rows="4" placeholder="Write diagnosis here...">{{ old('diagnosis', $repair->diagnosis) }}</textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Recommendations -->
                        <div class="col-12">
                            <label for="recommendations" class="form-label fw-bold">Recommendations</label>
                            <textarea class="form-control @error('recommendations') is-invalid @enderror" id="recommendations" name="recommendations" rows="3" placeholder="Write recommendations here...">{{ old('recommendations', $repair->recommendations) }}</textarea>
                            @error('recommendations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Received By -->
                        <div class="col-md-6">
                            <label for="received_by" class="form-label fw-bold">Received By (Admin)</label>
                            @if($repair->received_by)
                                <div class="p-3 bg-light rounded">
                                    <strong>{{ $repair->received_by }}</strong>
                                </div>
                            @else
                                <div class="p-3 bg-warning bg-opacity-10 rounded text-muted">Not yet received</div>
                                <small class="text-muted">Will be automatically set when status changes to "In Progress"</small>
                            @endif
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <div>
                            @if($repair->diagnosis_status !== 'completed')
                                <form action="{{ route('admin.repairs.done', $repair) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to mark this repair as done? Date release will be automatically set to today.');">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Mark as Done
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-success mb-0">
                                    <i class="bi bi-check-circle-fill"></i> <strong>Repair Completed</strong>
                                    @if($repair->date_release)
                                        <br><small>Released on: {{ $repair->date_release->format('M d, Y') }}</small>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.repairs.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Repair</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
