@extends('admin.layouts.app')

@section('page-title', 'Edit User')
@section('page-subtitle', 'Update user: ' . $user->name)

@section('page-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>Back to Users
    </a>
    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-soft">
        <i class="bi bi-eye me-1"></i>View User
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="admin-card p-4">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-person me-1"></i>Personal Information
                        </h6>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="John Doe"
                                   value="{{ old('name', $user->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   placeholder="john@example.com"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">Phone Number</label>
                            <input type="text" 
                                   name="phone" 
                                   id="phone" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   placeholder="+1 234 567 890"
                                   value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-lock me-1"></i>Security & Permissions
                        </h6>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">New Password <span class="text-muted">(Optional)</span></label>
                            <div class="input-group">
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Leave blank to keep current">
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Leave blank to keep the current password. Min 8 characters if changing.</small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">Confirm New Password</label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation" 
                                   class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   placeholder="Confirm your new password">
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <div class="form-check form-switch">
                                <input type="checkbox" 
                                       name="is_active" 
                                       id="is_active" 
                                       class="form-check-input" 
                                       value="1"
                                       {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <span id="statusLabel" style="font-weight: 600;">Active</span>
                                </label>
                            </div>
                            <small class="text-muted">Inactive users cannot log in to the system.</small>
                        </div>
                    </div>

                    <!-- Full Width - Roles -->
                    <div class="col-12">
                        <hr class="my-2">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-shield-lock me-1"></i>Assign Roles
                        </h6>

                        @if($roles->count() > 0)
                            <div class="row g-2">
                                @foreach($roles as $role)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="role-card form-check p-3 border rounded-3 @error('roles') border-danger @enderror" 
                                             onclick="toggleRole(this)">
                                            <input type="checkbox" 
                                                   name="roles[]" 
                                                   id="role_{{ $role->id }}" 
                                                   value="{{ $role->id }}" 
                                                   class="form-check-input"
                                                   {{ in_array($role->id, old('roles', $userRoles)) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold" for="role_{{ $role->id }}">
                                                {{ $role->name }}
                                            </label>
                                            <div class="text-muted small" style="font-size: 0.75rem;">
                                                {{ $role->permissions->count() }} permissions
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('roles')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            <small class="text-muted mt-2 d-block">Select one or more roles for this user.</small>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                No roles available. Please <a href="{{ route('admin.roles.create') }}">create a role</a> first.
                            </div>
                        @endif

                        @if(auth()->id() === $user->id)
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle me-1"></i>
                                You are editing your own account. Be careful with role changes.
                            </div>
                        @endif
                    </div>
                </div>
            </form>
            <!-- Form Actions -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-check-circle me-1"></i>Update User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-soft">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </a>
                @if(auth()->id() !== $user->id)
                    <div class="ms-auto">
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this user? This action cannot be undone.')">
                                <i class="bi bi-trash me-1"></i>Delete User
                            </button>
                        </form>
                    </div>
                @else
                    <div class="ms-auto">
                        <button class="btn btn-outline-secondary" disabled title="Cannot delete your own account">
                            <i class="bi bi-trash me-1"></i>Cannot Delete yourself
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection