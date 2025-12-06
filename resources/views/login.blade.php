@extends('layout')

@section('content')
<section class="agr-card p-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-5 text-center">
            <h1 class="fw-bold text-success mb-3">AgriDirect</h1>
            <img src="{{ asset('login-signup-image.png') }}" class="img-fluid" alt="Login illustration">
        </div>
        <div class="col-lg-7">
            <h2 class="fw-bold text-success mb-4" style="margin-left: 290px;">Login</h2>

            @if(session('auth_error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('auth_error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form class="row g-3" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="col-12">
                    <label class="form-label fw-semibold text-success" for="email">Email</label>
                    <input
                        class="form-control rounded-pill bg-success-subtle border-0 py-3 @error('email') is-invalid @enderror"
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter email"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <div class="invalid-feedback ms-3">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-success" for="password">Password</label>
                    <input
                        class="form-control rounded-pill bg-success-subtle border-0 py-3 @error('password') is-invalid @enderror"
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="invalid-feedback ms-3">{{ $message }}</div>
                    @enderror
                </div>
                <div class="text-end">
                    <a href="#" class="text-muted small">Forgot Password</a>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success cta-pill w-50" style="margin-left: 180px;">Login</button>
                </div>
                <div class="col-12">
                    <hr>
                    <div class="text-center">
                        Don't have an account?
                        <a href="{{ route('signup') }}" class="fw-semibold text-success" style="text-decoration: none;">Sign Up</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection