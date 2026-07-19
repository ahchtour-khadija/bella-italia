@extends('layouts.app')

@section('title', 'Bella Italia | Home')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="overlay-card p-4 p-lg-5">
                    <span class="badge bg-light text-dark mb-3">Authentic Italian Restaurant</span>
                    <h1 class="display-3 fw-bold mb-3">Taste Italy in Every Bite</h1>
                    <p class="lead mb-4">
                        Fresh pasta, handcrafted pizza, rich sauces, and a warm dining experience in the heart of Marrakesh.
                    </p>
                    <a href="{{ route('menu') }}" class="btn btn-brand btn-lg me-2">Explore Menu</a>
                    <a href="{{ route('reservation.create') }}" class="btn btn-outline-light btn-lg">Reserve Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- REMOVED bg-white and bg-light - using default background with section-padding -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Guests Love Us</h2>
            <p class="section-subtitle">A cozy atmosphere, authentic recipes, and a menu inspired by classic Italian cuisine.</p>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="feature-icon mx-auto">🍝</div>
                    <h4>Fresh Ingredients</h4>
                    <p class="mb-0">We use carefully selected ingredients to create dishes full of flavor and freshness.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="feature-icon mx-auto">🍕</div>
                    <h4>Traditional Recipes</h4>
                    <p class="mb-0">Our kitchen honors Italian tradition with authentic recipes and modern presentation.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="feature-icon mx-auto">🍷</div>
                    <h4>Elegant Experience</h4>
                    <p class="mb-0">Perfect for family dinners, romantic nights, and special celebrations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- REMOVED bg-light - using section-padding with a slightly different background using CSS -->
<section class="section-padding" style="background: var(--surface-2);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Featured Dishes</h2>
            <p class="section-subtitle">Some of our most loved dishes prepared by our Italian chef.</p>
        </div>

        <div class="row g-4">
            @forelse($featuredDishes as $dish)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if($dish->image)
                            <img src="{{ asset('storage/' . $dish->image) }}" class="card-img-top" style="height: 240px; object-fit: cover;" alt="{{ $dish->name }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $dish->name }}</h5>
                            <p class="text-muted small mb-2">{{ $dish->category->name ?? '' }}</p>
                            <p class="card-text flex-grow-1">{{ Str::limit($dish->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <strong class="fs-5" style="color: var(--brand);">${{ number_format($dish->price, 2) }}</strong>
                                <a href="{{ route('reservation.create') }}" class="btn btn-sm btn-outline-brand">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted py-5">No featured dishes available yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection