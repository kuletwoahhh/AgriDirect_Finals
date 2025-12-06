@extends('layout')

@section('content')
    <section class="agr-hero mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="agr-badge mb-3 d-inline-flex align-items-center gap-2">
                    <span class="rounded-circle bg-success d-inline-block" style="width:8px;height:8px;"></span>
                    Buy and Sell fresh crops
                </p>
                <h1 class="display-5 fw-bold mb-3 text-success">Empowering farmers with a reliable marketplace</h1>
                <p class="text-muted mb-4">
                    Bridge the gap between producers and buyers through curated listings, real-time updates, and a delightful shopping experience tailored for local agriculture.
                </p>
                <div class="d-flex gap-3">
                    <a href="{{ route('signup') }}" class="btn btn-success cta-pill">Get Started</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="illustration-circle mx-auto">
                    <img src="{{ asset('login-signup-image.png') }}" class="img-fluid" alt="Farm illustration" style="max-width:75%;">
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid bg-success-subtle py-3 mb-5" style="border-radius:12px;">
        @php
            $features = [
                [
                    'icon' => '🪴',
                    'title' => 'Quality Crops',
                    'description' => 'Carefully grown and screened for top yield.',
                ],
                [
                    'icon' => '🤲',
                    'title' => 'Fresh Harvest',
                    'description' => 'Products sourced straight from recent harvests.',
                ],
                [
                    'icon' => '👨‍🌾',
                    'title' => 'Farmer Friendly',
                    'description' => 'Fair pricing and support for local farmers.',
                ],
            ];
        @endphp

        <div class="row text-center text-md-start">
            @foreach ($features as $i => $feature)
                <div class="col-12 col-md-4 d-flex align-items-center px-4 py-2
                            border-0 border-md-end border-success-subtle">
                    {{-- circle icon --}}
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3"
                        style="width: 56px; height: 56px;">
                        <span class="fs-3 text-light">{{ $feature['icon'] }}</span>
                    </div>

                    {{-- text --}}
                    <div>
                        <div class="fw-bold text-success mb-1">{{ $feature['title'] }}</div>
                        <small class="text-muted d-block">{{ $feature['description'] }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

<section class="agr-card mb-5 overflow-hidden bg-success-subtle">
    <div class="row g-0 align-items-stretch">
        {{-- Left image --}}
        <div class="col-md-6">
            <img src="{{ asset('agri1.png') }}"
                 alt="Lush green farm field"
                 class="img-fluid w-100 h-100"
                 style="object-fit: cover;">
        </div>

        {{-- Right content --}}
        <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
            <span class="badge bg-success text-light mb-3 w-auto">For Farmers & Buyers</span>

            <h3 class="fw-bold text-success mb-2">Agridirect Marketplace</h3>
            <p class="text-muted mb-4">
                Connect with trusted growers, discover fresh harvests, and manage your
                agri-supply chain in one modern platform designed for rural communities.
            </p>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 d-flex">
                    <div class="rounded-circle bg-success-subtle border border-success d-flex align-items-center justify-content-center me-3"
                         style="width: 46px; height: 46px;">
                        <span class="fs-4 text-success">✅</span>
                    </div>
                    <div>
                        <div class="fw-semibold">Verified Producers</div>
                        <small class="text-muted">Work only with accredited, authentic farms.</small>
                    </div>
                </div>

                <div class="col-sm-6 d-flex">
                    <div class="rounded-circle bg-success-subtle border border-success d-flex align-items-center justify-content-center me-3"
                         style="width: 46px; height: 46px;">
                        <span class="fs-4 text-success">💰</span>
                    </div>
                    <div>
                        <div class="fw-semibold">Transparent Pricing</div>
                        <small class="text-muted">Compare offers and negotiate with confidence.</small>
                    </div>
                </div>

                <div class="col-sm-6 d-flex">
                    <div class="rounded-circle bg-success-subtle border border-success d-flex align-items-center justify-content-center me-3"
                         style="width: 46px; height: 46px;">
                        <span class="fs-4 text-success">🚚</span>
                    </div>
                    <div>
                        <div class="fw-semibold">Smart Logistics</div>
                        <small class="text-muted">Plan routes, pickups, and deliveries easily.</small>
                    </div>
                </div>

                <div class="col-sm-6 d-flex">
                    <div class="rounded-circle bg-success-subtle border border-success d-flex align-items-center justify-content-center me-3"
                         style="width: 46px; height: 46px;">
                        <span class="fs-4 text-success">📊</span>
                    </div>
                    <div>
                        <div class="fw-semibold">Real-time Insights</div>
                        <small class="text-muted">Monitor demand trends and inventory status.</small>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="#market" class="btn btn-success btn-sm px-4">Explore Listings</a>
                <a href="#how-it-works" class="btn btn-outline-success btn-sm px-4">How it works</a>
            </div>
        </div>
    </div>
</section>


<section class="mb-5">
    <div class="row g-4">
        {{-- Card 1 --}}
        <div class="col-md-4">
            <div class="card border-0 h-100 shadow-sm">
                <img src="{{ asset('green-field.jpg') }}"
                     class="card-img-top rounded-top-4"
                     alt="Harvest ready field">
                <div class="card-body">
                    <h4 class="fw-bold text-success mb-2">From Field to Market</h4>
                    <p class="text-muted mb-0">
                        Showcase crops at their freshest stage so buyers can plan purchases
                        around real harvest timelines.
                    </p>
                </div>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="col-md-4">
            <div class="card border-0 h-100 shadow-sm">
                <img src="{{ asset('agri2.png') }}"
                     class="card-img-top rounded-top-4"
                     alt="Farmer holding fresh produce">
                <div class="card-body">
                    <h4 class="fw-bold text-success mb-2">Built for Local Farmers</h4>
                    <p class="text-muted mb-0">
                        Simple tools that help smallholders list produce, track orders,
                        and build lasting buyer relationships.
                    </p>
                </div>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="col-md-4">
            <div class="card border-0 h-100 shadow-sm">
                <img src="{{ asset('agri3.jpg') }}"
                     class="card-img-top rounded-top-4"
                     alt="Truck transporting farm goods">
                <div class="card-body">
                    <h4 class="fw-bold text-success mb-2">Reliable Distribution</h4>
                    <p class="text-muted mb-0">
                        Coordinate transport partners and keep deliveries on schedule
                        with clear, trackable requests.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


    <section class="flow-diagram mb-5">
        <div class="text-center mb-4">
            <p class="agr-badge mx-auto">Manage better with the intuitive</p>
            <h2 class="fw-bold text-success">E-Commerce Platform</h2>
        </div>
        <div class="row g-4 text-center">
            @php
                $steps = [
                    ['icon' => '📝', 'label' => 'Order Placed'],
                    ['icon' => '💳', 'label' => 'Payment Received'],
                    ['icon' => '📦', 'label' => 'Inventory Updates'],
                    ['icon' => '🚚', 'label' => 'Product Delivered'],
                    ['icon' => '😊', 'label' => 'Happy Customer'],
                ];
            @endphp
            @foreach ($steps as $step)
                <div class="col-md">
                    <div class="agr-card p-4 h-100 text-center">
                        <div class="fs-1">{{ $step['icon'] }}</div>
                        <div class="fw-semibold mt-2">{{ $step['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mb-5">
        <h3 class="fw-bold text-success mb-3 text-center">Word From Our Customers</h3>
        <div class="row g-4">
            @foreach ([1,2] as $tip)
                <div class="col-md-6">
                    <div class="testimonial">
                        <p class="mb-1 fw-semibold text-success">"Agridirect simplified my sourcing process."</p>
                        <small class="text-muted">Happy Customer {{ $tip }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="d-flex flex-wrap justify-content-between align-items-center text-muted border-top pt-4">
        <div>
            <div>Where to buy</div>
            <small>See authorized dealers</small>
        </div>
        <div class="d-flex gap-4 fw-semibold">
            <span>Terms and Conditions</span>
            <span>Privacy Policy</span>
        </div>
        <div class="d-flex gap-2">
            <span class="agr-badge">FB</span>
            <span class="agr-badge">IG</span>
            <span class="agr-badge">TW</span>
        </div>
    </section>
    <p class="text-center text-muted">
        &copy; {{ date('Y') }} AgriDirect. All rights reserved.
    </p>
@endsection

