<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AgriDirect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="py-4" style="background:#e2efd3;">
    @php($isAuth = request()->routeIs('login') || request()->routeIs('signup'))
    @php($isLanding = request()->routeIs('landing'))
    <div class="container agr-shell">
        @if ($isLanding)
            <nav class="agr-nav d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <span class="fw-bold fs-3 text-success">AgriDirect</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a class="btn btn-outline-success cta-pill" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-success cta-pill" href="{{ route('signup') }}">Sign up</a>
                </div>
            </nav>
        @elseif (! $isAuth)
            <nav class="agr-nav d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <span class="fw-bold fs-3 text-success">AgriDirect</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    <a class="text-decoration-none fw-semibold {{ request()->routeIs('home') ? 'text-success' : 'text-muted' }}" href="{{ route('home') }}">Home</a>
                    <a class="text-decoration-none fw-semibold {{ request()->routeIs('cart*') ? 'text-success' : 'text-muted' }}" href="{{ route('cart') }}">Cart</a>
                    <a class="text-decoration-none fw-semibold {{ request()->routeIs('payment') ? 'text-success' : 'text-muted' }}" href="{{ route('payment') }}">Payment</a>
                    <a class="text-decoration-none fw-semibold {{ request()->routeIs('products') ? 'text-success' : 'text-muted' }}" href="{{ route('products') }}">Products</a>
                </div>
                <div>
                <a href="{{ route('account') }}" class="text-decoration-none">
                        @if(Auth::check() && Auth::user()->profile_picture)
                            <img src="{{ asset(Auth::user()->profile_picture) }}" class="rounded-circle" style="width:48px;height:48px;object-fit:cover;" alt="Profile">
                        @else
                            <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                                @if(Auth::check())
                                    <span class="text-success fw-bold">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
                                @else
                                    <svg width="28" height="28" fill="#2f5c2f" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0 2c-3.33 0-6 1.67-6 4v2h12v-2c0-2.33-2.67-4-6-4z"/>
                                    </svg>
                                @endif
                            </div>
                        @endif
                    </a>
                </div>
            </nav>
        @endif

        <main class="{{ $isAuth ? 'pt-3' : '' }}">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
