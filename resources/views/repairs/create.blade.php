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
                <form action="{{ route('repairs.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" name="first_name" required 
                                   value="{{ old('first_name', auth()->user()->first_name) }}">
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                   id="last_name" name="last_name" required 
                                   value="{{ old('last_name', auth()->user()->last_name) }}">
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rank" class="form-label">Rank</label>
                            <input type="text" class="form-control @error('rank') is-invalid @enderror" 
                                   id="rank" name="rank" 
                                   value="{{ old('rank', auth()->user()->rank) }}">
                            @error('rank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                            <select class="form-select @error('department') is-invalid @enderror" 
                                    id="department" name="department" required>
                                <option value="">Select department...</option>
                                @foreach($subUnits as $subUnit)
                                    <option value="{{ $subUnit->acronym }}" 
                                        {{ old('department', auth()->user()->department) === $subUnit->acronym ? 'selected' : '' }}>
                                        {{ $subUnit->acronym }} - {{ $subUnit->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="repair_type" class="form-label">Repair Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('repair_type') is-invalid @enderror" 
                                id="repair_type" name="repair_type" required>
                            <option value="">Select repair type...</option>
                            <option value="cellphone" {{ old('repair_type') === 'cellphone' ? 'selected' : '' }}>Cellphone</option>
                            <option value="tablet" {{ old('repair_type') === 'tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="laptop" {{ old('repair_type') === 'laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="desktop_pc" {{ old('repair_type') === 'desktop_pc' ? 'selected' : '' }}>Desktop PC</option>
                            <option value="printer" {{ old('repair_type') === 'printer' ? 'selected' : '' }}>Printer</option>
                            <option value="scanner" {{ old('repair_type') === 'scanner' ? 'selected' : '' }}>Scanner</option>
                            <option value="projector" {{ old('repair_type') === 'projector' ? 'selected' : '' }}>Projector</option>
                            <option value="monitor" {{ old('repair_type') === 'monitor' ? 'selected' : '' }}>Monitor</option>
                            <option value="keyboard" {{ old('repair_type') === 'keyboard' ? 'selected' : '' }}>Keyboard</option>
                            <option value="mouse" {{ old('repair_type') === 'mouse' ? 'selected' : '' }}>Mouse</option>
                            <option value="other" {{ old('repair_type') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('repair_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="complaint_date_time" class="form-label">Date & Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control @error('complaint_date_time') is-invalid @enderror" 
                               id="complaint_date_time" name="complaint_date_time" required
                               value="{{ old('complaint_date_time', now('Asia/Manila')->format('Y-m-d\TH:i')) }}">
                        @error('complaint_date_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="complaint" class="form-label">Complaint <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('complaint') is-invalid @enderror" 
                                  id="complaint" name="complaint" rows="4" required 
                                  placeholder="Describe the issue...">{{ old('complaint') }}</textarea>
                        @error('complaint')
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
