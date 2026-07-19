{{-- resources/views/menu.blade.php --}}
@extends('layouts.app')

@section('title', 'Bella Italia | Menu')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="section-title">Our Menu</h1>
        <p class="section-subtitle">Browse our handcrafted Italian dishes, made with fresh ingredients and authentic recipes.</p>
    </div>

    <div class="mb-4 text-center">
        <a href="{{ route('menu') }}"
           class="btn btn-sm me-2 mb-2 {{ request('category') ? 'btn-outline-brand' : 'btn-brand' }}">
            All
        </a>

        @foreach($categories as $category)
            <a href="{{ route('menu', ['category' => $category->slug]) }}"
               class="btn btn-sm btn-outline-brand me-2 mb-2">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse($dishes as $dish)
            @php
                $imageUrl = $dish->image
                    ? (Str::startsWith($dish->image, ['http://', 'https://'])
                        ? $dish->image
                        : asset('storage/' . ltrim($dish->image, '/')))
                    : asset('images/default-dish.jpg');
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div style="height: 240px; overflow: hidden;">
                        <img src="{{ $imageUrl }}"
                             alt="{{ $dish->name }}"
                             class="w-100 h-100"
                             style="object-fit: cover;">
                    </div>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="mb-1">{{ $dish->name }}</h5>
                                <small class="text-muted">{{ $dish->category->name ?? 'Uncategorized' }}</small>
                            </div>
                            @if($dish->is_featured)
                                <span class="badge bg-danger">Featured</span>
                            @endif
                        </div>

                        <p class="text-muted flex-grow-1">{{ $dish->description }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <strong class="text-danger fs-5">${{ number_format($dish->price, 2) }}</strong>
                            <a href="{{ route('reservation.create') }}" class="btn btn-sm btn-outline-brand">Reserve</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center mb-0">
                    No dishes found. Please add dishes from the admin panel.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
