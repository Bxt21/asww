@extends('layouts.app')

@section('title', 'Admin - Repair Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Repair Request Details</h3>
                <a href="{{ route('admin.repairs.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.repairs.update', $repair) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">User ID</label>
                            <div class="p-3 bg-light rounded">
                                <code>{{ hash('sha256', $repair->user_id . config('app.key')) }}</code>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Complaint Date & Time</label>
                            <div class="p-3 bg-light rounded">{{ $repair->complaint_date_time->format('M d, Y H:i') }}</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Complaint</label>
                            <div class="p-3 bg-light rounded">{{ $repair->complaint }}</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Specifications</label>
                            <div class="p-3 bg-light rounded">{{ $repair->specs ?: 'N/A' }}</div>
                        </div>

                        <div class="col-md-6">
                            <label for="diagnosis_status" class="form-label fw-bold">Diagnosis Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('diagnosis_status') is-invalid @enderror" 
                                    id="diagnosis_status" name="diagnosis_status" required>
                                <option value="declined" {{ $repair->diagnosis_status === 'declined' ? 'selected' : '' }}>Declined</option>
                                <option value="in_progress" {{ $repair->diagnosis_status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $repair->diagnosis_status === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('diagnosis_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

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

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Delivery Method</label>
                            <div class="p-3 bg-light rounded">
                                @if($repair->delivery_method === 'pickup')
                                    <span class="badge bg-primary"><i class="bi bi-box-arrow-in-down"></i> Pick Up</span>
                                    <small class="d-block text-muted mt-1">Customer will pick up at office</small>
                                @else
                                    <span class="badge bg-info"><i class="bi bi-truck"></i> Ship</span>
                                    <small class="d-block text-muted mt-1">Item will be shipped to customer</small>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="diagnosis" class="form-label fw-bold">Diagnosis</label>
                            <textarea class="form-control @error('diagnosis') is-invalid @enderror" 
                                      id="diagnosis" name="diagnosis" rows="4"
                                      placeholder="Write diagnosis here...">{{ old('diagnosis', $repair->diagnosis) }}</textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="recommendations" class="form-label fw-bold">Recommendations</label>
                            <textarea class="form-control @error('recommendations') is-invalid @enderror" 
                                      id="recommendations" name="recommendations" rows="3"
                                      placeholder="Write recommendations here...">{{ old('recommendations', $repair->recommendations) }}</textarea>
                            @error('recommendations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="office_concern" class="form-label fw-bold">Office Concern</label>
                            <input type="text" class="form-control @error('office_concern') is-invalid @enderror" 
                                   id="office_concern" name="office_concern"
                                   value="{{ old('office_concern', $repair->office_concern) }}">
                            @error('office_concern')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="received_by" class="form-label fw-bold">Received By (Admin ID)</label>
                            @if($repair->received_by)
                                <div class="p-3 bg-light rounded">
                                    <code>{{ $repair->received_by }}</code>
                                </div>
                                <small class="text-muted">Encrypted ID of admin who received the item</small>
                            @else
                                <div class="p-3 bg-warning bg-opacity-10 rounded text-muted">Not yet received</div>
                                <small class="text-muted">Will be automatically set when status changes to "In Progress"</small>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="photo" class="form-label fw-bold">Update Photo</label>
                            @if($repair->photo_path)
                                <div class="mb-3">
                                    <p class="text-muted mb-2">Current photo:</p>
                                    <img src="{{ asset('storage/' . $repair->photo_path) }}" 
                                         alt="Current photo" 
                                         class="img-fluid rounded shadow" 
                                         style="max-width: 500px;">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" name="photo" accept="image/*">
                            <small class="form-text text-muted">Upload a new photo to replace the current one</small>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($repair->delivery_method === 'ship')
                        <div class="col-12">
                            <div class="card border-info">
                                <div class="card-header bg-info bg-opacity-10">
                                    <label class="form-label fw-bold mb-0">
                                        <i class="bi bi-file-earmark-text"></i> Shipping Receipt (Encrypted)
                                    </label>
                                </div>
                                <div class="card-body">
                                    @if($repair->shipping_receipt_path)
                                        <div class="mb-3">
                                            <p class="text-muted mb-2">Current shipping receipt:</p>
                                            @php
                                                $receiptPath = $repair->shipping_receipt_path;
                                                $fileExtension = pathinfo($receiptPath, PATHINFO_EXTENSION);
                                            @endphp
                                            @if(in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                                <img src="{{ asset('storage/' . $receiptPath) }}" 
                                                     alt="Shipping receipt" 
                                                     class="img-fluid rounded shadow" 
                                                     style="max-width: 500px;">
                                            @else
                                                <div class="alert alert-info">
                                                    <i class="bi bi-file-earmark-pdf"></i> 
                                                    <a href="{{ asset('storage/' . $receiptPath) }}" target="_blank" class="btn btn-sm btn-primary">
                                                        View Receipt ({{ strtoupper($fileExtension) }})
                                                    </a>
                                                </div>
                                            @endif
                                            <p class="text-muted mt-2">
                                                <small><i class="bi bi-lock-fill"></i> Receipt path is encrypted in database</small>
                                            </p>
                                        </div>
                                    @else
                                        <div class="alert alert-warning mb-3">
                                            <i class="bi bi-exclamation-triangle"></i> No shipping receipt uploaded yet
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('shipping_receipt') is-invalid @enderror" 
                                           id="shipping_receipt" name="shipping_receipt" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">
                                        Upload shipping receipt (PDF, JPG, PNG). The receipt information will be encrypted for security.
                                    </small>
                                    @error('shipping_receipt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <div>
                            @if($repair->diagnosis_status !== 'completed')
                            <form action="{{ route('admin.repairs.done', $repair) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Are you sure you want to mark this repair as done? Date release will be automatically set to today.');">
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
