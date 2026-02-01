@extends('layouts.app')

@section('title', 'Repair Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Repair Request Details</h3>
                <a href="{{ route('repairs.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- User Information -->
                    <div class="col-12">
                        <h5 class="border-bottom pb-2 mb-3">Your Information</h5>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">First Name</label>
                        <div class="p-3 bg-light rounded">{{ auth()->user()->first_name ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Last Name</label>
                        <div class="p-3 bg-light rounded">{{ auth()->user()->last_name ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Rank</label>
                        <div class="p-3 bg-light rounded">{{ auth()->user()->rank ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Department</label>
                        <div class="p-3 bg-light rounded">{{ auth()->user()->department ?: 'N/A' }}</div>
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
                        <label class="form-label fw-bold">Date & Time</label>
                        <div class="p-3 bg-light rounded">{{ $repair->complaint_date_time->format('M d, Y H:i') }}</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Complaint</label>
                        <div class="p-3 bg-light rounded">{{ $repair->complaint }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <div class="p-3">
                            @if($repair->diagnosis_status === 'pending')
                                <span class="badge bg-warning fs-6">Pending</span>
                            @elseif($repair->diagnosis_status === 'declined')
                                <span class="badge bg-danger fs-6">Declined</span>
                            @elseif($repair->diagnosis_status === 'in_progress')
                                <span class="badge bg-info fs-6">In Progress</span>
                            @else
                                <span class="badge bg-success fs-6">Completed</span>
                            @endif
                        </div>
                    </div>

                    @if($repair->date_release)
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Release Date</label>
                        <div class="p-3 bg-light rounded">{{ $repair->date_release->format('M d, Y') }}</div>
                    </div>
                    @endif

                    @if($repair->diagnosis)
                    <div class="col-12 mt-3">
                        <h5 class="border-bottom pb-2 mb-3">Diagnosis</h5>
                        <div class="p-3 bg-light rounded">{{ $repair->diagnosis }}</div>
                    </div>
                    @endif

                    @if($repair->recommendations)
                    <div class="col-12">
                        <h5 class="border-bottom pb-2 mb-3">Recommendations</h5>
                        <div class="p-3 bg-light rounded">{{ $repair->recommendations }}</div>
                    </div>
                    @endif

                    @if($repair->date_release)
                    <div class="col-12 mt-3">
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <div class="flex-shrink-0 me-3">
                                <i class="bi bi-check-circle-fill fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading mb-1">
                                    <i class="bi bi-check-circle"></i> Repair Completed!
                                </h5>
                                <p class="mb-1">Your repair has been completed and is ready for pickup.</p>
                                <p class="mb-0"><strong>Release Date:</strong> {{ $repair->date_release->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($repair->diagnosis_status === 'completed')
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="bi bi-box-seam"></i> Items Received Confirmation</h6>
                            </div>
                            <div class="card-body">
                                @if($repair->items_received)
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Current Items Received:</label>
                                        <div class="p-3 bg-light rounded border">{{ $repair->items_received }}</div>
                                    </div>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateItemsModal">
                                        <i class="bi bi-pencil-square"></i> Update Items Received
                                    </button>
                                @else
                                    <div class="alert alert-warning mb-3">
                                        <strong><i class="bi bi-exclamation-triangle"></i> Action Required:</strong>
                                        <p class="mb-2 mt-2">Please confirm all items you received after the repair was completed. This helps us ensure everything was returned properly.</p>
                                    </div>
                                    <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#updateItemsModal">
                                        <i class="bi bi-check-circle-fill"></i> Confirm Items Received
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Items Received Modal -->
@if($repair->diagnosis_status === 'completed')
<div class="modal fade" id="updateItemsModal" tabindex="-1" aria-labelledby="updateItemsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="updateItemsModalLabel">
                    <i class="bi bi-box-seam"></i> {{ $repair->items_received ? 'Update' : 'Confirm' }} Items Received
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('repairs.update-items', $repair) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>Please list all items you received</strong> when the repair was returned to you. Be specific and include all components, accessories, and items that were returned.
                    </div>
                    <div class="mb-3">
                        <label for="items_received" class="form-label fw-bold">
                            Items Received <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('items_received') is-invalid @enderror" 
                                  id="items_received" name="items_received" rows="6" required
                                  placeholder="Example:&#10;1. Laptop (Model XYZ)&#10;2. Charger&#10;3. Original box&#10;4. Warranty card&#10;&#10;Or simply: All items received and complete">{{ old('items_received', $repair->items_received) }}</textarea>
                        @error('items_received')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            <i class="bi bi-lightbulb"></i> Tip: List each item separately or write "All items received and complete" if everything was returned.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> {{ $repair->items_received ? 'Update' : 'Confirm' }} Items Received
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
