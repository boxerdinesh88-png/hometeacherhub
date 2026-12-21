<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Home Teachers Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #fff; color: #111; }
        .auth-brand { font-weight: 600; font-size: 1.1rem; color: #111; text-decoration: none; }
        .auth-form { max-width: 320px; margin: 0 auto; }
        .auth-form .form-control { border-radius: 6px; padding: 10px 12px; }
        .auth-form .btn-dark { border-radius: 6px; padding: 10px; }
        .auth-art { background: #fff; }
    </style>
</head>
<body>
<header class="px-4 py-3">
    <a class="auth-brand" href="{{ route('home') }}"><i class="bi bi-journal-bookmark-fill me-2"></i>Home Teachers Hub</a>
</header>
<main class="container-fluid">
    <div class="row min-vh-100">
        <div class="col-lg-6 d-flex align-items-center py-5">
            <div class="w-100 px-3">
                @yield('content')
            </div>
        </div>
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center auth-art">
            <div style="width:min(520px, 90%)">@include('partials.login-illustration')</div>
        </div>
    </div>
</main>
</body>
</html>
