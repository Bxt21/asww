@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Edit User</h3>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" name="first_name" required value="{{ old('first_name', $user->first_name) }}">
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                   id="last_name" name="last_name" required value="{{ old('last_name', $user->last_name) }}">
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" required value="{{ old('email', $user->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password">
                            <small class="form-text text-muted">Leave blank to keep current password</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rank" class="form-label">Rank</label>
                            <input type="text" class="form-control @error('rank') is-invalid @enderror" 
                                   id="rank" name="rank" value="{{ old('rank', $user->rank) }}">
                            @error('rank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                            <select class="form-select @error('department') is-invalid @enderror" 
                                    id="department" name="department" required>
                                <option value="">Select department...</option>
                                <option value="RPRMD" {{ old('department', $user->department) === 'RPRMD' ? 'selected' : '' }}>RPRMD - Regional Personnel and Records Management Division</option>
                                <option value="RID" {{ old('department', $user->department) === 'RID' ? 'selected' : '' }}>RID - Regional Intelligence Division</option>
                                <option value="ROMD" {{ old('department', $user->department) === 'ROMD' ? 'selected' : '' }}>ROMD - Regional Operation Management Division</option>
                                <option value="RLRDD" {{ old('department', $user->department) === 'RLRDD' ? 'selected' : '' }}>RLRDD - Regional Logistics and Research and Development Division</option>
                                <option value="RCADD" {{ old('department', $user->department) === 'RCADD' ? 'selected' : '' }}>RCADD - Regional Community Affairs and Development Division</option>
                                <option value="RCD" {{ old('department', $user->department) === 'RCD' ? 'selected' : '' }}>RCD - Regional Comptrollership Division</option>
                                <option value="RIDMD" {{ old('department', $user->department) === 'RIDMD' ? 'selected' : '' }}>RIDMD - Regional Investigation and Detective Management Division</option>
                                <option value="RPSMD" {{ old('department', $user->department) === 'RPSMD' ? 'selected' : '' }}>RPSMD - Regional Plans and Strategy Management Division</option>
                                <option value="RLDDD" {{ old('department', $user->department) === 'RLDDD' ? 'selected' : '' }}>RLDDD - Regional Learning and Doctrine Development Division</option>
                                <option value="RICTMD" {{ old('department', $user->department) === 'RICTMD' ? 'selected' : '' }}>RICTMD - Regional Information and Communication Technology Management Division</option>
                                <option value="RHSU" {{ old('department', $user->department) === 'RHSU' ? 'selected' : '' }}>RHSU - Regional Headquarters Support Unit</option>
                            </select>
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" 
                                id="role" name="role" required>
                            <option value="">Select role...</option>
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
