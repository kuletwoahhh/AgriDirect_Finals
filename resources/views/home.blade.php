@extends('layout')

@section('content')
    @php($bestSellers = $bestSellers ?? collect())
    @php($bestOffers = $bestOffers ?? collect())

    @if($bestSellers->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold text-success mb-0">Best Sellers</h2>
                <a href="{{ route('products') }}" class="text-success fw-semibold" style="text-decoration: none;">View all products →</a>
            </div>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach ($bestSellers as $product)
                    <div class="col">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                            <div class="product-card p-3 text-center h-100">
                                <div class="price-pill">₱{{ number_format($product->price_per_kilo, 0) }}</div>
                                <img src="{{ asset($product->image_path ?? 'rice.png') }}" class="img-fluid rounded-4 mb-3" alt="{{ $product->name }}">
                                <div class="fw-semibold text-success">{{ strtoupper($product->name) }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($bestOffers->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold text-success mb-0">Big Value Deals</h2>
                <span class="text-muted small">Hand-picked offers from verified farmers</span>
            </div>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                @foreach ($bestOffers as $product)
                    <div class="col">
                        <div class="agr-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img src="{{ asset($product->image_path ?? 'rice.png') }}" class="rounded-4" style="width:72px;" alt="{{ $product->name }}">
                                <div>
                                    <div class="fw-bold text-success">{{ $product->name }}</div>
                                    <small class="text-muted">From {{ $product->seller_name ?? 'partner farmer' }}</small>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="price-pill">₱{{ number_format($product->price_per_kilo, 0) }} <span class="text-muted small">per kilo</span></div>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-success btn-sm cta-pill">View deal</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="agr-card p-4 h-100">
                    <h5 class="fw-bold text-success">Browse by need</h5>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li>• Daily household rice</li>
                        <li>• Bulk orders for events</li>
                        <li>• Supply for small sari-sari stores</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="agr-card p-4 h-100">
                    <h5 class="fw-bold text-success">Why farmers choose AgriDirect</h5>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li>• Fair, transparent pricing</li>
                        <li>• Direct connection to buyers</li>
                        <li>• Tools to manage inventory and orders</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="agr-card p-4 h-100">
                    <h5 class="fw-bold text-success">For first-time buyers</h5>
                    <p class="text-muted small mb-2">Compare offers, read product details, then check out with our guided payment flow.</p>
                    <a href="{{ route('products') }}" class="btn btn-success cta-pill w-100">Start exploring</a>
                </div>
            </div>
        </div>
    </section>
@endsection
