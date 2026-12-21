<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home Teachers Hub')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #eef7f4; color: #0b2e27; }
        .topbar { background: linear-gradient(90deg, #052f29, #0f5f52); }
        .topbar .navbar-brand, .topbar .nav-link { color: #e6f5f1; font-weight: 600; }
        .topbar .nav-link:hover { color: #fff; }
        .hero { background: linear-gradient(160deg, #063b33, #0f6b5a); color: #fff; border-radius: 16px; padding: 64px 24px; }
        .btn-hth { background: #1a8a74; color: #fff; border: 0; }
        .btn-hth:hover { background: #15705f; color: #fff; }
        .card-hth { border: 0; border-radius: 14px; box-shadow: 0 6px 20px rgba(7, 59, 51, .08); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark topbar py-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Home Teachers Hub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('teachers.search') }}">Find Teachers</a>
            <a class="nav-link" href="{{ route('tutor.register') }}">Tutor Section</a>
        </div>
        <div class="navbar-nav align-items-lg-center">
            @auth
                <a class="nav-link" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('teacher.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Logout</button></form>
            @else
                <a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Sign In</a>
                <a class="btn btn-light btn-sm" href="{{ route('tutor.register') }}">Sign Up</a>
            @endauth
        </div>
        </div>
    </div>
</nav>
<main class="container py-4">
    @include('partials.flash')
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
