<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9fafb; color: #111827; font-family: ui-sans-serif, system-ui, sans-serif; }
        a { text-decoration: none; }
        /* frame */
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 256px; background: #fff; box-shadow: 0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -4px rgba(0,0,0,.1); display: flex; flex-direction: column; z-index: 1040; }
        .sidebar .brand { padding: 24px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
        .sidebar .brand a { font-size: 20px; line-height: 28px; font-weight: 700; color: #1f2937; }
        .sidebar nav { flex: 1; overflow-y: auto; scrollbar-width: thin; margin-top: 16px; padding: 0 16px 16px; }
        .side-item { padding: 8px 0; }
        .side-link { display: flex; align-items: center; gap: 12px; width: 100%; padding: 8px 12px; border: 0; background: none; color: #374151; border-radius: 8px; transition: .2s; line-height: 24px; text-align: left; }
        .side-link:hover, .side-link[aria-expanded=true], .side-link.active { background: #eff6ff; color: #1d4ed8; }
        .side-link .chev { margin-left: auto; transition: .2s; } .side-link[aria-expanded=true] .chev { transform: rotate(180deg); }
        .side-sub { padding-left: 32px; font-size: 14px; } .side-sub .side-link { margin-top: 4px; gap: 8px; }
        .side-out { border-top: 1px solid #e5e7eb; margin: 16px -16px 0; padding: 16px 16px 8px; } .side-out .side-link { color: #dc2626; } .side-out .side-link:hover { background: #fef2f2; color: #b91c1c; }
        .shell { margin-left: 256px; min-height: 100vh; }
        .topbar { position: sticky; top: 0; z-index: 1020; height: 81px; padding: 0 24px; background: #fff; border-bottom: 1px solid #e5e7eb; display: flex; align-items: center; gap: 16px; }
        .topbar h1 { font-size: 24px; line-height: 32px; font-weight: 700; margin: 0; flex: 1; min-width: 0; }
        .who { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #374151; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: #dbeafe; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .avatar.lg { width: 80px; height: 80px; font-size: 24px; } .avatar.md { width: 40px; height: 40px; font-size: 16px; } .avatar.green { background: #dcfce7; color: #16a34a; }
        .page { padding: 24px; }
        .iconbtn { border: 0; background: none; color: #6b7280; padding: 4px; line-height: 0; }
        /* buttons and inputs */
        .b { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 8px 16px; border: 0; border-radius: 8px; color: #fff; line-height: 24px; transition: .2s; }
        .b:hover { filter: brightness(.92); color: #fff; } .b.sq { border-radius: 4px; font-weight: 700; } .b.sm { font-size: 14px; line-height: 20px; }
        .blue { background: #3b82f6; } .blue6 { background: #2563eb; } .gray6 { background: #4b5563; } .gray5 { background: #6b7280; } .dark { background: #111827; } .cyan { background: #06b6d4; } .green5 { background: #22c55e; } .green { background: #16a34a; }
        .yellow { background: #eab308; } .red { background: #ef4444; } .red6 { background: #dc2626; } .purple { background: #9333ea; } .gray3 { background: #d1d5db; color: #374151; } .gray2 { background: #e5e7eb; color: #374151; }
        .gray3:hover, .gray2:hover { color: #374151; }
        .form-control, .form-select { padding: 8px 12px; border: 1px solid #6b7280; border-radius: 8px; line-height: 24px; color: #111827; } .soft .form-control, .soft .form-select { border-color: #d1d5db; padding: 8px 16px; }
        .form-control:focus, .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 1px #2563eb; } .form-label { font-weight: 500; color: #374151; margin-bottom: 4px; } .form-label.s { font-size: 14px; }
        .searchbar { display: flex; flex-wrap: wrap; gap: 8px; } .searchbar .form-control, .searchbar .form-select { width: auto; border-radius: 2px; } .searchbar .form-control { width: 256px; max-width: 100%; }
        .hint { font-size: 14px; color: #6b7280; }
        /* cards and tables */
        .card-w { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1), 0 1px 2px -1px rgba(0,0,0,.1); padding: 24px; } .card-w.line { border: 1px solid #e5e7eb; } .card-w h2 { font-size: 20px; font-weight: 600; }
        .scroll-x { overflow-x: auto; }
        .gt { width: 100%; border-collapse: separate; border-spacing: 0; background: #fff; color: #374151; box-shadow: 0 4px 6px -1px rgba(0,0,0,.1); }
        .gt th, .gt td { border: 1px solid #d1d5db; padding: 12px 24px; text-align: left; vertical-align: middle; } .gt th { background: #f3f4f6; font-weight: 600; } .gt tbody tr:nth-child(even) { background: #f3f4f6; }
        .lt { width: 100%; font-size: 14px; color: #111827; } .lt th { background: #f9fafb; color: #6b7280; font-size: 12px; font-weight: 500; letter-spacing: .05em; text-transform: uppercase; padding: 12px 24px; text-align: left; white-space: nowrap; }
        .lt td { padding: 16px 24px; border-top: 1px solid #e5e7eb; vertical-align: middle; }
        .act { border: 0; background: none; padding: 0 12px; display: inline-block; color: #3b82f6; } .act:hover { text-decoration: underline; }
        .act.k { color: #111827; } .act.r { color: #dc2626; } .act.g { color: #16a34a; } .act.y { color: #713f12; } .act.p { color: #9333ea; }
        .pill { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; line-height: 18px; font-weight: 600; background: #f3f4f6; color: #374151; } .pill.box { border-radius: 4px; font-weight: 500; font-size: 14px; line-height: 22px; }
        .pill.green { background: #dcfce7; color: #166534; } .pill.yellow { background: #fef9c3; color: #854d0e; } .pill.red { background: #fee2e2; color: #991b1b; } .pill.blue { background: #dbeafe; color: #1e40af; } .pill.purple { background: #f3e8ff; color: #6b21a8; } .pill.orange { background: #ffedd5; color: #9a3412; }
        .stat { display: flex; align-items: center; gap: 16px; } .stat .ic { padding: 12px; border-radius: 50%; line-height: 0; } .stat small { display: block; color: #4b5563; font-weight: 500; font-size: 14px; } .stat strong { font-size: 24px; line-height: 32px; font-weight: 600; color: #111827; }
        .ic.blue { background: #dbeafe; color: #2563eb; } .ic.green { background: #dcfce7; color: #16a34a; } .ic.gray { background: #f3f4f6; color: #4b5563; } .ic.red { background: #fee2e2; color: #dc2626; } .ic.purple { background: #f3e8ff; color: #9333ea; } .ic.yellow { background: #fef9c3; color: #a16207; }
        .h-page { font-size: 30px; line-height: 36px; font-weight: 700; margin: 0; }
        .pager { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 16px; } .pager a, .pager span { padding: 8px 16px; border: 1px solid #e5e7eb; border-radius: 8px; color: #111827; } .pager a:hover { background: #e5e7eb; } .pager .off { background: #d1d5db; color: #6b7280; } .pager .on { background: #3b82f6; color: #fff; } .pager .dots { border: 0; padding: 8px; color: #6b7280; }
        .modal-content { border: 0; border-radius: 12px; box-shadow: 0 25px 50px -12px rgba(0,0,0,.25); } .modal-title { font-size: 20px; font-weight: 700; color: #1f2937; overflow-wrap: anywhere; }
        .shade { display: none; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); visibility: hidden; transition: transform .3s, visibility .3s; } .side-open .sidebar { transform: none; visibility: visible; }
            .side-open .shade { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1030; }
            .shell { margin-left: 0; } .topbar { height: 65px; padding: 0 16px; } .topbar h1 { font-size: 20px; } .who span:last-child { display: none; }
            .page { padding: 16px; } .gt th, .gt td, .lt th, .lt td { padding: 10px 14px; } .card-w { padding: 16px; } .h-page { font-size: 24px; }
        }
    </style>
</head>
<body>
@php
    $me = auth()->user();
    $menu = [
        ['dashboard', 'Dashboard', 'folder', 'admin.dashboard', ['admin.dashboard']],
        ['recent_logins', 'Recent Logins', 'clock', 'admin.logins', ['admin.logins']],
        ['my_clients', 'My Clients', 'users', 'admin.clients.mine', ['admin.clients.mine']],
        ['previous_clients', 'Previous Clients', 'clock', 'admin.clients.previous', ['admin.clients.previous']],
        ['active_clients', 'Active Clients', 'check-circle', 'admin.clients.active', ['admin.clients.active']],
        ['teachers', 'Teachers', 'users-one', 'admin.teachers', ['admin.teachers', 'admin.teachers.*', 'admin.followups']],
        ['enquiries', 'Enquiries', 'chat', 'admin.enquiries', ['admin.enquiries', 'admin.enquiries.create', 'admin.enquiries.edit']],
        ['enquiries', 'Previous Enquiries', 'clock', 'admin.enquiries.previous', ['admin.enquiries.previous']],
        ['staff', 'Staff Management', 'users', null, ['admin.staff', 'admin.staff.*', 'admin.roles', 'admin.roles.*']],
        ['transactions', 'Transactions', 'calculator', 'admin.transactions', ['admin.transactions']],
        ['payment_verification', 'Transaction Verification', 'shield', 'admin.verification', ['admin.verification', 'admin.verification.*']],
    ];
@endphp
<aside class="sidebar" id="sidebar">
    <div class="brand"><a href="{{ route('admin.dashboard') }}">Admin Panel</a>
        <button type="button" class="iconbtn d-lg-none" data-side aria-label="Close menu">@include('admin.partials.icon', ['i' => 'close', 'size' => 24])</button></div>
    <nav aria-label="Admin menu">
        @foreach($menu as [$key, $label, $icon, $route, $active])
            @continue($key !== 'dashboard' && ! $me->can("$key.show"))
            @php($on = request()->routeIs($active))
            <div class="side-item">
                @if($route)
                    <a class="side-link {{ $on ? 'active' : '' }}" href="{{ route($route) }}" @if($on) aria-current="page" @endif>@include('admin.partials.icon', ['i' => $icon]){{ $label }}</a>
                @else
                    <button type="button" class="side-link" data-bs-toggle="collapse" data-bs-target="#staff-menu" aria-controls="staff-menu" aria-expanded="{{ $on ? 'true' : 'false' }}">@include('admin.partials.icon', ['i' => $icon]){{ $label }}@include('admin.partials.icon', ['i' => 'chevron', 'size' => 16, 'class' => 'chev'])</button>
                    <div class="collapse side-sub {{ $on ? 'show' : '' }}" id="staff-menu">
                        <a class="side-link {{ request()->routeIs('admin.staff', 'admin.staff.*') ? 'active' : '' }}" href="{{ route('admin.staff') }}">@include('admin.partials.icon', ['i' => 'users-one', 'size' => 16])Staff Members</a>
                        <a class="side-link {{ request()->routeIs('admin.roles', 'admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles') }}">@include('admin.partials.icon', ['i' => 'users', 'size' => 16])Roles</a>
                    </div>
                @endif
            </div>
        @endforeach
        @can('admin')
            <div class="side-item"><a class="side-link {{ request()->routeIs('admin.inbox') ? 'active' : '' }}" href="{{ route('admin.inbox') }}">@include('admin.partials.icon', ['i' => 'mail'])Messages</a></div>
            <div class="side-item"><a class="side-link {{ request()->routeIs('admin.plans') ? 'active' : '' }}" href="{{ route('admin.plans') }}">@include('admin.partials.icon', ['i' => 'tag'])Plans</a></div>
        @endcan
        <form method="post" action="{{ route('logout') }}" class="side-out">@csrf<button class="side-link">@include('admin.partials.icon', ['i' => 'logout'])Logout</button></form>
    </nav>
</aside>
<div class="shade" data-side></div>
<div class="shell">
    <header class="topbar">
        <button type="button" class="iconbtn d-lg-none" data-side aria-label="Open menu" aria-controls="sidebar">@include('admin.partials.icon', ['i' => 'menu', 'size' => 24])</button>
        <h1>@yield('header', $__env->yieldContent('title'))</h1>
        <div class="who"><span class="avatar">{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}</span><span>{{ $me->username ?: $me->name }}</span></div>
    </header>
    <main class="page">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-side]').forEach(b => b.addEventListener('click', () => document.body.classList.toggle('side-open')));
    document.addEventListener('keydown', e => e.key === 'Escape' && document.body.classList.remove('side-open'));
    document.addEventListener('submit', e => { if (e.target.dataset.confirm && !confirm(e.target.dataset.confirm)) e.preventDefault(); });
</script>
@stack('scripts')
</body>
</html>
