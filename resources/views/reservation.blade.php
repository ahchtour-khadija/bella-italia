@extends('layouts.app')

@section('title', 'Reserve a Table - Bella Italia')
@section('meta_description', 'Book your table at Bella Italia for an authentic Italian dining experience.')

@section('content')
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge mb-3 px-3 py-2" style="background: rgba(155,61,47,0.1); color: var(--brand); border-radius: 60px; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase;">
                Book Your Table
            </span>
            <h1 class="section-title">Reserve a Table</h1>
            <p class="section-subtitle">Experience authentic Italian cuisine in an elegant setting.</p>
        </div>

        @if(session('success'))
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-4 p-lg-5 shadow-sm">
                    <div class="row g-4">
                        <!-- Left Column - Form -->
                        <div class="col-md-7">
                            <form action="{{ route('reservation.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="name" 
                                           id="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="John Doe"
                                           value="{{ old('name') }}"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">Email Address</label>
                                    <input type="email" 
                                           name="email" 
                                           id="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="john@example.com"
                                           value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">We'll send your confirmation here.</small>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="phone" 
                                           id="phone" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           placeholder="+212 600 000 000"
                                           value="{{ old('phone') }}"
                                           required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="reservation_date" class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               name="reservation_date" 
                                               id="reservation_date" 
                                               class="form-control @error('reservation_date') is-invalid @enderror" 
                                               value="{{ old('reservation_date') }}"
                                               required>
                                        @error('reservation_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="reservation_time" class="form-label fw-bold">Time <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="reservation_time" 
                                               id="reservation_time" 
                                               class="form-control @error('reservation_time') is-invalid @enderror" 
                                               value="{{ old('reservation_time') }}"
                                               required>
                                        @error('reservation_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="guests" class="form-label fw-bold">Number of Guests <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <button type="button" class="btn btn-outline-secondary guest-btn" onclick="adjustGuests(-1)">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" 
                                               name="guests" 
                                               id="guests" 
                                               class="form-control text-center @error('guests') is-invalid @enderror" 
                                               value="{{ old('guests', 2) }}"
                                               min="1"
                                               max="20"
                                               required
                                               style="max-width: 80px;">
                                        <button type="button" class="btn btn-outline-secondary guest-btn" onclick="adjustGuests(1)">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    @error('guests')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Maximum 20 guests per reservation.</small>
                                </div>

                                <div class="mb-3">
                                    <label for="message" class="form-label fw-bold">Special Requests</label>
                                    <textarea name="message" 
                                              id="message" 
                                              class="form-control @error('message') is-invalid @enderror" 
                                              rows="3" 
                                              placeholder="Any dietary restrictions, special occasions, or additional notes...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-brand w-100 btn-lg d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Submit Reservation</span>
                                </button>
                            </form>
                        </div>

                        <!-- Right Column - Info -->
                        <div class="col-md-5">
                            <div class="p-4 rounded-3 info-sidebar">
                                <h6 class="fw-bold mb-3">
                                    <i class="bi bi-clock-history me-2" style="color: var(--brand);"></i>Opening Hours
                                </h6>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Mon - Fri</span>
                                    <span>12:00 - 23:00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Saturday</span>
                                    <span>12:00 - 00:00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Sunday</span>
                                    <span class="text-muted">Closed</span>
                                </div>

                                <hr>

                                <h6 class="fw-bold mb-3">
                                    <i class="bi bi-info-circle me-2" style="color: var(--brand);"></i>Reservation Policy
                                </h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Free cancellation up to 2 hours before
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        We hold tables for 15 minutes
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Special dietary needs accommodated
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Private dining available
                                    </li>
                                </ul>

                                <hr>

                                <div class="d-flex gap-2">
                                    <a href="tel:+212600000000" class="btn btn-outline-brand w-100 d-flex align-items-center justify-content-center gap-1">
                                        <i class="bi bi-telephone"></i>
                                        <span>Call Us</span>
                                    </a>
                                    <a href="mailto:info@bellaitalia.com" class="btn btn-outline-brand w-100 d-flex align-items-center justify-content-center gap-1">
                                        <i class="bi bi-envelope"></i>
                                        <span>Email</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection