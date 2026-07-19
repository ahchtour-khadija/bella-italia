<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Bella Italia'))</title>
    <meta name="description" content="@yield('meta_description', 'Authentic Italian restaurant with online menu and reservations.')">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/public/app.css') }}">
    <link rel="stylesheet" href="{{asset('css/public/reservation.css')}}">
    <link rel="stylesheet" href="{{asset('css/public/contact.css')}}">
    <link rel="stylesheet" href="{{asset('css/public/login.css')}}">

</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
    <div class="container">
        <div class="d-flex align-items-center gap-2">
            <a class="navbar-brand fs-4 mb-0" href="{{ route('home') }}">Bella Italia</a>
            <button type="button" class="theme-toggle-btn" id="themeToggle" aria-label="Toggle theme">
                <i class="bi bi-moon-fill"></i>
            </button>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto me-lg-3 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservation.*') ? 'active' : '' }}" href="{{ route('reservation.create') }}">Reservation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('reservation.create') }}" class="btn btn-brand px-4">Book a Table</a>
                <a href="{{ route('admin.login') }}" class="btn btn-outline-brand">Admin Login</a>
            </div>
        </div>
    </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<main>
    @yield('content')
</main>

<!-- ===== FOOTER ===== -->
<footer class="pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h4 class="brand-font text-white">Bella Italia</h4>
                <p class="text-light-emphasis">Authentic Italian dishes, warm hospitality, and an elegant dining experience.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-light-emphasis" aria-label="Facebook"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-light-emphasis" aria-label="Instagram"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-light-emphasis" aria-label="Twitter"><i class="bi bi-twitter fs-5"></i></a>
                    <a href="#" class="text-light-emphasis" aria-label="YouTube"><i class="bi bi-youtube fs-5"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="text-uppercase text-white fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('menu') }}">Menu</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase text-white fw-bold mb-3">Contact</h6>
                <p class="mb-1"><i class="bi bi-geo-alt me-2"></i>Marrakesh, Morocco</p>
                <p class="mb-1"><i class="bi bi-telephone me-2"></i>+212 600 000 000</p>
                <p class="mb-0"><i class="bi bi-envelope me-2"></i>info@bellaitalia.com</p>
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase text-white fw-bold mb-3">Opening Hours</h6>
                <p class="mb-1">Mon - Fri: 12:00 - 23:00</p>
                <p class="mb-1">Saturday: 12:00 - 00:00</p>
                <p class="mb-0">Sunday: Closed</p>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center small text-light-emphasis">
            © {{ date('Y') }} Bella Italia. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('js/public/reservation.js')}}"></script>
<script src="{{asset('js/public/app.js')}}"></script>
</body>
</html>