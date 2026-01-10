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
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Complaint</label>
                        <div class="p-3 bg-light rounded">{{ $repair->complaint }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date & Time</label>
                        <div class="p-3 bg-light rounded">{{ $repair->complaint_date_time->format('M d, Y H:i') }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Specifications</label>
                        <div class="p-3 bg-light rounded">{{ $repair->specs ?: 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Diagnosis Status</label>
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

                    @if($repair->delivery_method)
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Delivery Method</label>
                        <div class="p-3 bg-light rounded">
                            @if($repair->delivery_method === 'pickup')
                                <span class="badge bg-primary"><i class="bi bi-box-arrow-in-down"></i> Pick Up</span>
                                <small class="d-block text-muted mt-1">You will pick up at office</small>
                            @else
                                <span class="badge bg-info"><i class="bi bi-truck"></i> Ship</span>
                                <small class="d-block text-muted mt-1">Item will be shipped to you</small>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if($repair->diagnosis)
                    <div class="col-12">
                        <label class="form-label fw-bold">Diagnosis</label>
                        <div class="p-3 bg-light rounded">{{ $repair->diagnosis }}</div>
                    </div>
                    @endif

                    @if($repair->recommendations)
                    <div class="col-12">
                        <label class="form-label fw-bold">Recommendations</label>
                        <div class="p-3 bg-light rounded">{{ $repair->recommendations }}</div>
                    </div>
                    @endif

                    @if($repair->date_release)
                    <div class="col-12">
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <div class="flex-shrink-0 me-3">
                                <i class="bi bi-check-circle-fill fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading mb-1">
                                    @if($repair->delivery_method === 'pickup')
                                        <i class="bi bi-box-arrow-in-down"></i> Ready for Pick Up!
                                    @elseif($repair->delivery_method === 'ship')
                                        <i class="bi bi-truck"></i> Ready to Ship!
                                    @else
                                        <i class="bi bi-check-circle"></i> Ready!
                                    @endif
                                </h5>
                                <p class="mb-1">Your repair has been completed and is ready for {{ $repair->delivery_method === 'pickup' ? 'pickup' : ($repair->delivery_method === 'ship' ? 'shipping' : 'retrieval') }}.</p>
                                <p class="mb-0"><strong>Release Date:</strong> {{ $repair->date_release->format('M d, Y') }}</p>
                                @if($repair->delivery_method === 'pickup')
                                    <small class="text-muted">You can pick up your item at the office.</small>
                                @elseif($repair->delivery_method === 'ship')
                                    <small class="text-muted">Your item will be shipped to you soon.</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($repair->delivery_method === 'ship' && $repair->shipping_receipt_path)
                    <div class="col-12">
                        <div class="card border-info">
                            <div class="card-header bg-info bg-opacity-10">
                                <h6 class="mb-0">
                                    <i class="bi bi-file-earmark-text"></i> Shipping Receipt
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3">Your shipping receipt is available below. This receipt is securely encrypted.</p>
                                @php
                                    $receiptPath = $repair->shipping_receipt_path;
                                    $fileExtension = pathinfo($receiptPath, PATHINFO_EXTENSION);
                                @endphp
                                @if(in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $receiptPath) }}" 
                                             alt="Shipping receipt" 
                                             class="img-fluid rounded shadow" 
                                             style="max-width: 500px;">
                                    </div>
                                    <a href="{{ asset('storage/' . $receiptPath) }}" target="_blank" class="btn btn-primary">
                                        <i class="bi bi-download"></i> Download Receipt
                                    </a>
                                @else
                                    <div class="alert alert-info">
                                        <i class="bi bi-file-earmark-pdf"></i> 
                                        <strong>Shipping Receipt Available</strong>
                                        <p class="mb-2">Your shipping receipt is ready for download.</p>
                                        <a href="{{ asset('storage/' . $receiptPath) }}" target="_blank" class="btn btn-primary">
                                            <i class="bi bi-download"></i> Download Receipt ({{ strtoupper($fileExtension) }})
                                        </a>
                                    </div>
                                @endif
                                <p class="text-muted mt-3 mb-0">
                                    <small><i class="bi bi-lock-fill"></i> Receipt information is encrypted for your security</small>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($repair->office_concern)
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Office Concern</label>
                        <div class="p-3 bg-light rounded">{{ $repair->office_concern }}</div>
                    </div>
                    @endif

                    @if($repair->received_by)
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Received By</label>
                        <div class="p-3 bg-light rounded">{{ $repair->received_by }}</div>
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

                    @if($repair->photo_path)
                    <div class="col-12">
                        <label class="form-label fw-bold">Photo</label>
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $repair->photo_path) }}" 
                                 alt="Repair item photo" 
                                 class="img-fluid rounded shadow" 
                                 style="max-width: 500px;">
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
