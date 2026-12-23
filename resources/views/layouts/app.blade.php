<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home Teachers Hub')</title>
    <meta name="description" content="@yield('description', 'Find home tutors and online teachers by subject, class and area, or register as a tutor.')">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html { scroll-padding-top: 84px; }
        body { background: linear-gradient(135deg, #e4f3ef, #f8fcfb 60%, #dff1ec) fixed; color: #0b2e27; font-family: "Times New Roman", Times, serif; }
        .topbar { background: linear-gradient(180deg, #06302a, #0c5a4d); z-index: 1030; }
        .topbar .navbar-brand, .topbar .nav-link { color: #e6f5f1; font-weight: 600; }
        .topbar .nav-link:hover, .topbar .nav-link.show { color: #fff; }
        .topbar .dropdown-menu { background: #0a4a3f; border: 0; border-radius: 12px; margin-top: 0; }
        .topbar .dropdown-item { color: #e6f5f1; padding: 8px 18px; }
        .topbar .dropdown-item:hover, .topbar .dropdown-item:focus { background: #0f6b5a; color: #fff; }
        @media (min-width: 992px) { .topbar .dropdown:hover .dropdown-menu { display: block; } }
        .btn-hth { background: #0f7a67; color: #fff; border: 0; }
        .btn-hth:hover, .btn-hth:focus-visible { background: #0b5f50; color: #fff; }
        .card-hth { border: 0; border-radius: 16px; box-shadow: 0 6px 20px rgba(7, 59, 51, .08); }
        .lp-kicker { font-size: .78rem; letter-spacing: .16em; text-transform: uppercase; color: #12705f; font-weight: 700; }
        .lp-title { font-weight: 700; color: #0b2e27; }
        .lp-title span { color: #12705f; }
        .lp-section { padding: 48px 0; }
        .icon-disc { width: 44px; height: 44px; border-radius: 50%; background: #c9e8df; color: #0f6b5a; display: inline-flex; align-items: center; justify-content: center; font-size: 1.2rem; flex: none; }
        .tag { display: inline-block; border: 1px solid #b8dcd2; background: #e3f4ef; color: #0b5346; border-radius: 999px; padding: 2px 12px; font-size: .82rem; margin: 2px; }
        .info-row { background: #f0f8f5; border-radius: 10px; padding: 8px 12px; font-size: .92rem; }
        .page-hero { background: linear-gradient(rgba(5, 47, 41, .88), rgba(11, 83, 70, .88)), repeating-linear-gradient(45deg, #0f6b5a 0 14px, #1a8a74 14px 28px); color: #fff; padding: 84px 16px; text-align: center; }
        .site-footer { background: #052f29; color: #cfe9e3; padding: 48px 0 24px; }
        .site-footer a { color: #cfe9e3; text-decoration: none; }
        .site-footer a:hover { color: #fff; text-decoration: underline; }
        .site-footer .col a { display: block; margin-top: 8px; }
    </style>
</head>
<body>
@php
    $programs = [['Search Teachers', route('teachers.search')], ['Search Students', route('students')], ['Post Requirement', route('forms')], ['Hire As Tutor', route('tutor.register')], ['Apply as Tutor', route('tutor.register')]];
    $more = [['About', route('about')], ['Privacy Policy', route('privacy')], ['Refund And Cancellation', route('refund')], ['Terms And Conditions', route('terms')], ['Contact Us', route('contact')]];
@endphp
<nav class="navbar navbar-expand-lg navbar-dark topbar py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-journal-bookmark-fill me-2"></i>Home Teachers Hub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav me-auto">
                <div class="nav-item dropdown">
                    <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">One-to-One Class</button>
                    <div class="dropdown-menu">@foreach($programs as [$label, $url])<a class="dropdown-item" href="{{ $url }}">{{ $label }}</a>@endforeach</div>
                </div>
                <a class="nav-link" href="{{ route('tutor.register') }}">Tutor Section</a>
                <a class="nav-link" href="{{ route('testimonials') }}">Testimonials</a>
                <a class="nav-link" href="{{ route('payonline') }}">Pay Online</a>
                <div class="nav-item dropdown">
                    <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">More</button>
                    <div class="dropdown-menu">@foreach($more as [$label, $url])<a class="dropdown-item" href="{{ $url }}">{{ $label }}</a>@endforeach</div>
                </div>
            </div>
            <div class="d-flex gap-2 align-items-center mt-2 mt-lg-0">
                @auth
                    <a class="btn btn-light btn-sm rounded-pill px-3" href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('teacher.dashboard') }}">Dashboard</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</button></form>
                @else
                    <a class="btn btn-outline-light btn-sm rounded-pill px-3" href="{{ route('login') }}">Sign In</a>
                    <a class="btn btn-light btn-sm rounded-pill px-3" href="{{ route('tutor.register') }}">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
@yield('hero')
<main class="container py-4">
    @include('partials.flash')
    @yield('content')
</main>
@include('partials.public-footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
