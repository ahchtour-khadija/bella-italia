@extends('layouts.app')

@section('title', 'About Us - Bella Italia')
@section('meta_description', 'Learn about Bella Italia - Authentic Italian restaurant in Marrakesh with fresh ingredients and traditional recipes.')

@section('content')
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-brand-light text-brand mb-3 px-3 py-2" style="background: rgba(155,61,47,0.1); color: var(--brand); border-radius: 60px; font-weight: 600; font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase;">
                Our Story
            </span>
            <h1 class="section-title">About Bella Italia</h1>
            <p class="section-subtitle">Authentic Italian cuisine crafted with passion and tradition.</p>
        </div>

        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80" 
                         class="img-fluid rounded-4 shadow-lg" 
                         alt="Bella Italia Restaurant Interior"
                         style="width: 100%; height: 400px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-4">
                        <div class="bg-white p-3 rounded-4 shadow-sm" style="background: var(--surface) !important;">
                            <span class="fw-bold" style="color: var(--brand);">Est. 2024</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h3 style="color: var(--brand); font-family: 'Playfair Display', serif; font-weight: 700;">Our Story</h3>
                <p class="text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                    Bella Italia brings authentic Italian flavors to your table with fresh ingredients,
                    traditional recipes, and a warm dining atmosphere. Founded with a passion for Italian
                    cuisine, our restaurant is dedicated to delivering an unforgettable dining experience.
                </p>

                <div class="row g-3 mt-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: var(--surface-2);">
                            <div class="feature-icon" style="width: 48px; height: 48px; font-size: 1.3rem; flex-shrink: 0; margin-bottom: 0;">
                                🍝
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Fresh Pasta</h6>
                                <p class="small text-muted mb-0">Handmade daily</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: var(--surface-2);">
                            <div class="feature-icon" style="width: 48px; height: 48px; font-size: 1.3rem; flex-shrink: 0; margin-bottom: 0;">
                                👨‍🍳
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Expert Chefs</h6>
                                <p class="small text-muted mb-0">Italian trained</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: var(--surface-2);">
                            <div class="feature-icon" style="width: 48px; height: 48px; font-size: 1.3rem; flex-shrink: 0; margin-bottom: 0;">
                                🍷
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Wine Selection</h6>
                                <p class="small text-muted mb-0">Curated collection</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: var(--surface-2);">
                            <div class="feature-icon" style="width: 48px; height: 48px; font-size: 1.3rem; flex-shrink: 0; margin-bottom: 0;">
                                🏆
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Award Winning</h6>
                                <p class="small text-muted mb-0">Excellence in dining</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-3">
                    <a href="{{ route('menu') }}" class="btn btn-brand">Explore Our Menu</a>
                    <a href="{{ route('reservation.create') }}" class="btn btn-outline-brand">Book a Table</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="section-padding" style="background: var(--surface-2);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Values</h2>
            <p class="section-subtitle">What makes Bella Italia special.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div class="feature-icon mx-auto" style="background: rgba(155,61,47,0.1); color: var(--brand);">
                        <i class="bi bi-heart-fill fs-3"></i>
                    </div>
                    <h5>Passion for Food</h5>
                    <p class="text-muted mb-0">We pour our heart into every dish, using only the finest ingredients.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div class="feature-icon mx-auto" style="background: rgba(155,61,47,0.1); color: var(--brand);">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <h5>Warm Hospitality</h5>
                    <p class="text-muted mb-0">Every guest is treated like family in our cozy dining atmosphere.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div class="feature-icon mx-auto" style="background: rgba(155,61,47,0.1); color: var(--brand);">
                        <i class="bi bi-award-fill fs-3"></i>
                    </div>
                    <h5>Authenticity</h5>
                    <p class="text-muted mb-0">We honor traditional Italian recipes passed down through generations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Meet Our Chef</h2>
            <p class="section-subtitle">Passion and expertise in every dish.</p>
        </div>

        <div class="row align-items-center g-5">
            <div class="col-lg-4">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1583394293214-28ded15ee548?auto=format&fit=crop&w=600&q=80" 
                         class="img-fluid rounded-4 shadow-lg" 
                         alt="Chef"
                         style="width: 100%; height: 350px; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-8">
                <h3 style="color: var(--brand); font-family: 'Playfair Display', serif; font-weight: 700;">Chef Marco Rossi</h3>
                <p class="text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                    With over 20 years of experience in Italian cuisine, Chef Marco brings authentic
                    flavors from his hometown in Tuscany to your table. His passion for fresh ingredients
                    and traditional cooking techniques creates an unforgettable dining experience.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <span class="badge" style="background: rgba(155,61,47,0.1); color: var(--brand); padding: 0.5rem 1rem;">
                        <i class="bi bi-star-fill me-1"></i> 20+ Years Experience
                    </span>
                    <span class="badge" style="background: rgba(155,61,47,0.1); color: var(--brand); padding: 0.5rem 1rem;">
                        <i class="bi bi-award me-1"></i> Italian Cuisine Expert
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection