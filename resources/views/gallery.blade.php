{{-- resources/views/gallery.blade.php --}}
@extends('layouts.app')

@section('title', 'Bella Italia | Gallery')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="section-title">Gallery</h1>
        <p class="section-subtitle">A visual taste of our most loved Italian dishes.</p>
    </div>

    <div class="row g-4">
        @forelse($galleryDishes as $dish)
            @php
                $imageUrl = $dish->image
                    ? (Str::startsWith($dish->image, ['http://', 'https://'])
                        ? $dish->image
                        : asset('storage/' . ltrim($dish->image, '/')))
                    : asset('images/default-dish.jpg');
            @endphp

            <div class="col-md-4 col-sm-6">
                <div class="card h-100">
                    <div style="height: 270px; overflow: hidden;">
                        <img src="{{ $imageUrl }}"
                             alt="{{ $dish->name }}"
                             class="w-100 h-100"
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="mb-0">{{ $dish->name }}</h5>
                        <small class="text-muted">{{ $dish->category->name ?? '' }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center mb-0">
                    No gallery images found. Please add dishes with images in the admin panel.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
