<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Home Teachers Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; color: #0f172a; }
        .sidebar { position: fixed; top: 0; bottom: 0; left: 0; width: 230px; background: #fff; border-right: 1px solid #e5e7eb; padding: 20px 0; }
        .sidebar .brand { font-weight: 700; padding: 0 20px 20px; display: block; color: #0f172a; text-decoration: none; }
        .sidebar .nav-link { color: #475569; padding: 10px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #2563eb; background: #eff6ff; }
        .content { margin-left: 230px; padding: 24px 32px; }
        .page-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 16px; }
        .panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; }
        .panel { overflow-x: auto; }
        @media (max-width: 991.98px) {
            .sidebar { position: static; width: auto; border-right: 0; border-bottom: 1px solid #e5e7eb; padding: 10px 0; }
            .sidebar .brand { padding: 0 16px 6px; }
            .sidebar nav.nav { flex-direction: row !important; overflow-x: auto; white-space: nowrap; padding: 0 8px; }
            .sidebar .nav-link { padding: 8px 12px; }
            .sidebar form { margin-top: 0 !important; padding: 0 16px !important; }
            .content { margin-left: 0; padding: 16px; }
            .page-title { font-size: 1.25rem; }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="{{ route('teacher.dashboard') }}">Home Teachers Hub</a>
    <nav class="nav flex-column">
        @foreach([
            ['teacher.dashboard', 'Dashboard', 'bi-speedometer2'],
            ['teacher.leads', 'Enquiries', 'bi-search'],
            ['teacher.applied', 'Applied Enquiries', 'bi-person-check'],
            ['teacher.plans', 'Subscriptions', 'bi-credit-card'],
            ['teacher.invoices', 'Invoices', 'bi-receipt'],
            ['teacher.settings', 'Profile Settings', 'bi-gear'],
            ['teacher.fees', 'Fees Chart', 'bi-currency-rupee'],
        ] as [$route, $label, $icon])
            <a class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}"><i class="bi {{ $icon }} me-2"></i>{{ $label }}</a>
        @endforeach
    </nav>
    <form method="post" action="{{ route('logout') }}" class="px-3 mt-4">@csrf<button class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button></form>
</aside>
<div class="content">
    <div class="d-flex justify-content-between align-items-center">
        <div class="page-title">@yield('title')</div>
        <span class="badge bg-light text-dark border">{{ auth()->user()->name }}</span>
    </div>
    @include('partials.flash')
    @yield('content')
</div>
</body>
</html>
