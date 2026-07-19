@extends('admin.layouts.app')

@section('page-title', 'Dishes')
@section('page-subtitle', 'Manage your menu dishes')

@section('page-actions')
    <a href="{{ route('admin.dishes.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-circle me-1"></i>Add Dish
    </a>
@endsection

@section('content')
<div class="admin-card p-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Available</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dishes as $dish)
                    <tr>
                        <td>{{ $dish->name }}</td>
                        <td>{{ $dish->category->name ?? '-' }}</td>
                        <td>${{ number_format($dish->price, 2) }}</td>
                        <td>
                            @if($dish->is_featured)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>
                            @if($dish->is_available)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.dishes.edit', $dish) }}" class="btn btn-sm btn-soft">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.dishes.destroy', $dish) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft" onclick="return confirm('Delete this dish?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $dishes->links() }}
    </div>
</div>
@endsection