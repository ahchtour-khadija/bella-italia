@extends('layouts.app')

@section('title', 'Bella Italia | Contact')
@section('meta_description', 'Contact Bella Italia for reservations, private events, or any questions.')

@section('content')
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge mb-3 px-3 py-2" style="background: rgba(155,61,47,0.1); color: var(--brand); border-radius: 60px; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase;">
                Get in Touch
            </span>
            <h1 class="section-title">Contact Us</h1>
            <p class="section-subtitle">
                We'd love to hear from you. Reach out for reservations, private events, or any questions.
            </p>
        </div>

        <!-- Contact Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center contact-card">
                    <div class="contact-icon mx-auto">📍</div>
                    <h5>Visit Us</h5>
                    <p class="mb-0 text-muted">123 Italian Street, Marrakesh, Morocco</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 h-100 text-center contact-card">
                    <div class="contact-icon mx-auto">📞</div>
                    <h5>Call Us</h5>
                    <p class="mb-0 text-muted">+212 600 000 000</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 h-100 text-center contact-card">
                    <div class="contact-icon mx-auto">✉️</div>
                    <h5>Email Us</h5>
                    <p class="mb-0 text-muted">info@bellaitalia.com</p>
                </div>
            </div>
        </div>

        <!-- Form + Map -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card p-4 p-lg-5 h-100">
                    <h3 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--brand);">Send Us a Message</h3>

                    @include('partials.alerts')

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="Your name"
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
                                   class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" 
                                   placeholder="your@email.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                            <textarea name="message" 
                                      id="message" 
                                      rows="6" 
                                      class="form-control form-control-lg @error('message') is-invalid @enderror" 
                                      placeholder="Write your message here..."
                                      required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg px-4 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-send"></i>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4 p-lg-5 h-100">
                    <h3 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--brand);">Find Us</h3>

                    <div class="mb-4">
                        <iframe
                            src="https://www.google.com/maps?q=Marrakesh&output=embed"
                            width="100%"
                            height="280"
                            style="border:0; border-radius: 14px;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 info-box">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-clock me-2" style="color: var(--brand);"></i>Opening Hours
                                </h6>
                                <p class="mb-1 text-muted">Mon - Fri: 12:00 - 23:00</p>
                                <p class="mb-1 text-muted">Saturday: 12:00 - 00:00</p>
                                <p class="mb-0 text-muted">Sunday: Closed</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 rounded-3 info-box">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-calendar-check me-2" style="color: var(--brand);"></i>Reservations
                                </h6>
                                <p class="text-muted small mb-2">For bookings, use our reservation form for faster response.</p>
                                <a href="{{ route('reservation.create') }}" class="btn btn-outline-brand btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                    <i class="bi bi-calendar-plus"></i>
                                    <span>Book a Table</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection