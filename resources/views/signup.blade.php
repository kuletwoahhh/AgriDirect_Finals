@extends('layout')

@section('content')
<section class="agr-card p-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-5 text-center">
            <h1 class="fw-bold text-success mb-3">AgriDirect</h1>
            <img src="{{ asset('login-signup-image.png') }}" class="img-fluid" alt="Signup illustration">
        </div>
        <div class="col-lg-7">
            <h2 class="fw-bold text-success mb-4" style="margin-left: 270px;">Signup</h2>

            @if (session('auth_success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('auth_success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form class="row g-3" method="POST" action="{{ route('signup.store') }}">
                @csrf
                <div class="col-12">
                    <label class="form-label fw-semibold text-success" for="signup-username">Username</label>
                    <input
                        class="form-control rounded-pill bg-success-subtle border-0 py-3 @error('name') is-invalid @enderror"
                        id="signup-username"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter username"
                        required
                        autocomplete="name"
                    >
                    @error('name')
                        <div class="invalid-feedback ms-3">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-success" for="signup-email">Email</label>
                    <input
                        class="form-control rounded-pill bg-success-subtle border-0 py-3 @error('email') is-invalid @enderror"
                        id="signup-email"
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
                    <label class="form-label fw-semibold text-success" for="signup-password">Password</label>
                    <input
                        class="form-control rounded-pill bg-success-subtle border-0 py-3 @error('password') is-invalid @enderror"
                        id="signup-password"
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        required
                        autocomplete="new-password"
                    >
                    @error('password')
                        <div class="invalid-feedback ms-3">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-success" for="signup-password-confirmation">Confirm Password</label>
                    <input
                        class="form-control rounded-pill bg-success-subtle border-0 py-3"
                        id="signup-password-confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm password"
                        required
                        autocomplete="new-password"
                    >
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success cta-pill w-50" style="margin-left: 175px; margin-bottom: 25px;">Signup</button>
                </div>
                <div class="text-center">
                        Already have an account?
                        <a href="{{ route('login') }}" class="fw-semibold text-success" style="text-decoration: none;"> Sign In</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection