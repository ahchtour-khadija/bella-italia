@extends('admin.layouts.app')

@section('page-title', 'Edit Role')
@section('page-subtitle', 'Update role: ' . $role->name)

@section('page-actions')
    <a href="{{ route('admin.roles.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>Back to Roles
    </a>
    <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-soft">
        <i class="bi bi-eye me-1"></i>View Role
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="admin-card p-4">
            <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Role Name -->
                    <div class="col-12">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-tag me-1"></i>Role Information
                        </h6>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Role Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g. Editor, Manager, Support"
                                   value="{{ old('name', $role->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Use a descriptive name like "Editor" or "Content Manager".</small>
                        </div>

                        @if($role->name === 'admin')
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-1"></i>
                                The <strong>admin</strong> role has special privileges and cannot be deleted.
                            </div>
                        @endif
                    </div>

                    <!-- Permissions -->
                    <div class="col-12">
                        <hr class="my-2">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-shield-check me-1"></i>Assign Permissions
                        </h6>

                        @if($permissions->count() > 0)
                            <div class="row g-2">
                                @php
                                    // Group permissions by category
                                    $grouped = $permissions->groupBy(function($item) {
                                        return explode(' ', $item->name)[0] ?? 'other';
                                    });
                                @endphp

                                @foreach($grouped as $category => $perms)
                                    <div class="col-12">
                                        <div class="fw-bold text-muted small text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                            {{ ucfirst($category) }}
                                        </div>
                                        <div class="row g-2 mb-3">
                                            @foreach($perms as $permission)
                                                <div class="col-md-4 col-sm-6">
                                                    <div class="permission-card p-2 rounded-3 border @error('permissions') border-danger @enderror"
                                                         onclick="togglePermission(this)"
                                                         style="cursor: pointer; transition: all 0.2s ease; background: var(--surface-2); border-color: var(--border);">
                                                        <div class="form-check d-flex align-items-center" style="margin: 0; padding-left: 1.8rem; min-height: auto;">
                                                            <input type="checkbox" 
                                                                   name="permissions[]" 
                                                                   id="permission_{{ $permission->id }}" 
                                                                   value="{{ $permission->id }}" 
                                                                   class="form-check-input"
                                                                   style="position: absolute; margin-left: -1.8rem; margin-top: 0.1rem;"
                                                                   {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="permission_{{ $permission->id }}" style="cursor: pointer; font-size: 0.9rem; padding-left: 0.3rem;">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @error('permissions')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            <div class="mt-2 d-flex flex-wrap gap-3 align-items-center">
                                <button type="button" class="btn btn-sm btn-soft" onclick="selectAllPermissions()">
                                    <i class="bi bi-check-all me-1"></i>Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-soft" onclick="deselectAllPermissions()">
                                    <i class="bi bi-x-circle me-1"></i>Deselect All
                                </button>
                                <span class="text-muted small" id="permissionCount">
                                    {{ count($rolePermissions) }} of {{ $permissions->count() }} permissions selected
                                </span>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                No permissions available. Please <a href="{{ route('admin.permissions.create') }}">create permissions</a> first.
                            </div>
                        @endif
                    </div>
                </div>

            </form>
            <!-- Form Actions -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-check-circle me-1"></i>Update Role
                </button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-soft">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </a>
                @if($role->name !== 'admin')
                    <div class="ms-auto">
                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this role? This action cannot be undone.')">
                                <i class="bi bi-trash me-1"></i>Delete Role
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection