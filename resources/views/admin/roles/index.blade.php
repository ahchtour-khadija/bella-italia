@extends('admin.layouts.app')

@section('page-title', 'Roles')
@section('page-subtitle', 'Manage user roles and permissions')

@section('page-actions')
    <a href="{{ route('admin.roles.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-circle me-1"></i>Add Role
    </a>
@endsection

@section('content')
<div class="admin-card p-4">
    <!-- Stats Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card text-center p-3">
                <div class="stat-value" style="font-size: 1.8rem;">{{ $roles->count() }}</div>
                <div class="stat-label">Total Roles</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center p-3">
                <div class="stat-value" style="font-size: 1.8rem; color: var(--success);">
                    {{ $roles->filter(function($role) { return $role->users_count > 0; })->count() }}
                </div>
                <div class="stat-label">Active Roles</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center p-3">
                <div class="stat-value" style="font-size: 1.8rem; color: var(--brand-2);">
                    {{ $roles->sum(function($role) { return $role->users_count ?? 0; }) }}
                </div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center p-3">
                <div class="stat-value" style="font-size: 1.8rem; color: var(--brand);">
                    {{ $roles->sum(function($role) { return $role->permissions->count(); }) }}
                </div>
                <div class="stat-label">Total Permissions</div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 15%;">Role</th>
                    <th style="width: 45%;">Permissions</th>
                    <th style="width: 12%;">Users</th>
                    <th style="width: 28%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @php
                                    $roleIcons = [
                                        'admin' => 'bi-shield-lock',
                                        'manager' => 'bi-person-badge',
                                        'staff' => 'bi-person',
                                    ];
                                    $roleColors = [
                                        'admin' => 'danger',
                                        'manager' => 'info',
                                        'staff' => 'secondary',
                                    ];
                                    $icon = $roleIcons[$role->name] ?? 'bi-person-circle';
                                    $color = $roleColors[$role->name] ?? 'secondary';
                                @endphp
                                <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 38px; height: 38px; background: rgba(var(--brand-rgb, 155, 61, 47), 0.1); color: var(--brand);">
                                    <i class="bi {{ $icon }}" style="font-size: 1.1rem;"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $role->name }}</div>
                                    @if($role->name === 'admin')
                                        <span class="badge bg-danger" style="font-size: 0.65rem;">Super Admin</span>
                                    @elseif($role->name === 'manager')
                                        <span class="badge bg-info text-dark" style="font-size: 0.65rem;">Manager</span>
                                    @elseif($role->name === 'staff')
                                        <span class="badge bg-secondary" style="font-size: 0.65rem;">Staff</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($role->permissions->count() > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @php
                                        $permissionColors = [
                                            'manage dishes' => 'success',
                                            'manage categories' => 'primary',
                                            'manage reservations' => 'info',
                                            'manage users' => 'warning',
                                            'manage roles' => 'danger',
                                            'view dashboard' => 'secondary',
                                            'manage orders' => 'purple',
                                            'manage menu' => 'success',
                                            'manage staff' => 'info',
                                        ];
                                    @endphp
                                    @foreach($role->permissions as $permission)
                                        @php
                                            $color = $permissionColors[$permission->name] ?? 'secondary';
                                            $textColor = in_array($color, ['warning', 'info', 'light']) ? 'text-dark' : 'text-white';
                                        @endphp
                                        <span class="badge bg-{{ $color }} {{ $textColor }}" 
                                              style="font-size: 0.7rem; padding: 0.35rem 0.7rem; border-radius: 20px;">
                                            <i class="bi bi-check-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                            {{ $permission->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fst-italic">No permissions assigned</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-secondary" style="font-size: 0.9rem; padding: 0.4rem 0.8rem; border-radius: 20px;">
                                    {{ $role->users_count ?? $role->users->count() }}
                                </span>
                                @if(($role->users_count ?? $role->users->count()) > 0)
                                    <span class="text-muted small">users</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-soft" title="Edit Role">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($role->name !== 'admin')
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-soft" onclick="return confirm('Delete this role?')" title="Delete Role">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-soft" disabled title="Cannot delete admin role" style="opacity: 0.4;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
        <div>
            <span class="text-muted small">
                Showing {{ $roles->firstItem() ?? 0 }} to {{ $roles->lastItem() ?? 0 }} of {{ $roles->total() }} roles
            </span>
        </div>
        <div>
            {{ $roles->links() }}
        </div>
    </div>
</div>

@endsection