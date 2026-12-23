<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Home Teachers Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; color: #0f172a; }
        .sidebar { --bs-offcanvas-width: 250px; background: #fafafa !important; border-right: 1px solid #e5e7eb; }
        .sidebar .brand { height: 56px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #334155; text-decoration: none; border-bottom: 1px solid #e5e7eb; }
        .sidebar .nav-link { color: #334155; font-size: .9rem; padding: 8px 16px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #eef2f6; color: #0f172a; }
        .topbar { height: 56px; background: #fff; border-bottom: 1px solid #e5e7eb; position: sticky; top: 0; z-index: 1020; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; color: #64748b; font-size: 1.2rem; }
        .content { max-width: 1060px; margin: 0 auto; padding: 32px 16px 48px; }
        .page-title { font-size: 2rem; font-weight: 800; }
        .panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
        .btn-dark { background: #0a0a0a; }
        .tab-bar { background: #f1f5f9; border-radius: 6px; padding: 4px; }
        .tab-bar .nav-link { color: #64748b; }
        .tab-bar .nav-link.active { background: #fff; color: #0f172a; box-shadow: 0 1px 2px rgba(15, 23, 42, .15); }
        @media (min-width: 992px) {
            .sidebar { position: fixed; top: 0; bottom: 0; left: 0; width: 210px; }
            .main { margin-left: 210px; }
            .sidebar-hidden .sidebar { display: none; }
            .sidebar-hidden .main { margin-left: 0; }
        }
        @media (max-width: 575.98px) { .page-title { font-size: 1.5rem; } }
    </style>
</head>
<body>
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu">
    <a class="brand" href="{{ route('teacher.dashboard') }}">Home Teachers Hub</a>
    <nav class="nav flex-column py-2">
        @foreach([
            ['teacher.dashboard', 'Dashboard', 'bi-house'],
            ['teacher.leads', 'Enquiries', 'bi-inbox'],
            ['teacher.applied', 'Applied Enquiries', 'bi-person-check'],
            ['teacher.plans', 'Subscriptions', 'bi-calendar'],
            ['teacher.invoices', 'Invoices', 'bi-receipt'],
            ['teacher.settings', 'Profile Settings', 'bi-gear'],
            ['teacher.fees', 'Fees Chart', 'bi-bar-chart'],
        ] as [$route, $label, $icon])
            <a class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}"><i class="bi {{ $icon }} me-3"></i>{{ $label }}</a>
        @endforeach
    </nav>
</aside>
<div class="main">
    <header class="topbar d-flex justify-content-between align-items-center px-3 px-lg-4">
        <button type="button" class="btn btn-sm" id="menu-toggle" aria-label="Toggle menu" aria-controls="sidebar"><i class="bi bi-list fs-5"></i></button>
        <div class="dropdown">
            <button type="button" class="btn p-0 avatar" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu"><i class="bi bi-person-fill"></i></button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small">{{ auth()->user()->email }}</span></li>
                <li><form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item small">Logout</button></form></li>
            </ul>
        </div>
    </header>
    <main class="content">
        @hasSection('heading')
            <div class="text-center mb-4">
                <h1 class="page-title mb-2">@yield('heading')</h1>
                <p class="text-secondary mb-0">@yield('subtitle')</p>
            </div>
        @endif
        @include('partials.flash')
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Phone: slide-in menu. Desktop: hide or show the sidebar.
    document.getElementById('menu-toggle').addEventListener('click', () => {
        if (matchMedia('(min-width: 992px)').matches) document.body.classList.toggle('sidebar-hidden');
        else bootstrap.Offcanvas.getOrCreateInstance('#sidebar').toggle();
    });
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
</script>
</body>
</html>
