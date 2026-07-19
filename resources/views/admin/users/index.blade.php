@extends('admin.layouts.app')

@section('page-title', 'Users')
@section('page-subtitle', 'Manage system users')

@section('page-actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-circle me-1"></i>Add User
    </a>
@endsection

@section('content')
<div class="admin-card p-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Status</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id === auth()->id())
                                <span class="badge bg-warning text-dark ms-1">You</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->roles->count() > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($user->roles as $role)
                                        @if($role->name === 'admin')
                                            <span class="badge bg-danger">{{ $role->name }}</span>
                                        @elseif($role->name === 'manager')
                                            <span class="badge bg-info text-dark">{{ $role->name }}</span>
                                        @elseif($role->name === 'staff')
                                            <span class="badge bg-secondary">{{ $role->name }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $role->name }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">No roles assigned</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active ?? true)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-soft" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft" onclick="return confirm('Delete this user?')" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @else
                                <br>
                                <span class="text-muted small">Cannot delete yourself</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection