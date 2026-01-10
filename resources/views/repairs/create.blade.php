@extends('layouts.app')

@section('title', 'New Repair Request')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h3 class="card-title mb-0">Submit New Repair Request</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('repairs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="complaint" class="form-label">Complaint <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('complaint') is-invalid @enderror" 
                                  id="complaint" name="complaint" rows="4" required 
                                  placeholder="Describe the issue...">{{ old('complaint') }}</textarea>
                        @error('complaint')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="complaint_date_time" class="form-label">Date & Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control @error('complaint_date_time') is-invalid @enderror" 
                               id="complaint_date_time" name="complaint_date_time" required
                               value="{{ old('complaint_date_time', now()->format('Y-m-d\TH:i')) }}">
                        @error('complaint_date_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="specs" class="form-label">Specifications</label>
                        <textarea class="form-control" id="specs" name="specs" rows="3"
                                  placeholder="Item specifications, model, brand, etc.">{{ old('specs') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="delivery_method" class="form-label">Delivery Method <span class="text-danger">*</span></label>
                        <select class="form-select @error('delivery_method') is-invalid @enderror" 
                                id="delivery_method" name="delivery_method" required>
                            <option value="">Select delivery method...</option>
                            <option value="pickup" {{ old('delivery_method') === 'pickup' ? 'selected' : '' }}>Pick Up (Customer will pick up at office)</option>
                            <option value="ship" {{ old('delivery_method') === 'ship' ? 'selected' : '' }}>Ship (Item will be shipped to customer)</option>
                        </select>
                        <small class="form-text text-muted">How would you like to receive your item after repair?</small>
                        @error('delivery_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo of Item</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        <small class="form-text text-muted">Upload a photo of the item to be repaired</small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('repairs.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
