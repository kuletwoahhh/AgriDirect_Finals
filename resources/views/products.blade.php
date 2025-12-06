@extends('layout')

@section('content')
@php($productList = $products ?? collect())

<section class="agr-card p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">

            <div>
            </div>
        </div>
        <div class="d-flex gap-3 fw-semibold">
            <span class="text-success">Available</span>
            <span class="text-muted">To Arrive</span>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-4 g-3">
        @forelse ($productList as $product)
            <div class="col">
                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                    <div class="product-card p-3 text-center h-100">
                        <div class="price-pill">₱{{ number_format($product->price_per_kilo, 0) }}</div>
                        <img src="{{ asset($product->image_path ?? 'rice.png') }}" class="img-fluid rounded-4 mb-3" alt="{{ $product->name }}">
                        <div class="fw-semibold text-success">{{ strtoupper($product->name) }}</div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col">
                <div class="agr-card p-4 text-center text-muted">No products yet. Run <code>php artisan migrate --seed</code>.</div>
            </div>
        @endforelse
    </div>
</section>
@endsection
