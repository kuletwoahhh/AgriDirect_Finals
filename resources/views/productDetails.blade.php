@extends('layout')

@section('content')
@php($product = $product ?? null)

<section class="agr-card p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-4 text-center">
            <img src="{{ asset($product->image_path ?? 'rice.png') }}" class="img-fluid rounded-4 mb-3" alt="{{ $product->name }}">
        </div>
        <div class="col-md-4">
            <div class="fw-semibold text-success" style="margin: 30px 100px;">Product Details</div>
            <h4 class="fw-bold text-success">{{ $product->name }}</h4>
            <p class="text-muted">{{ $product->description ?? 'Fresh harvest direct from our partner farmers.' }}</p>
            @if($product->harvested_at)
                <div class="text-muted small">Harvested on {{ $product->harvested_at->format('F d, Y') }}</div>
            @endif
        </div>
        <div class="col-md-4">
            <div class="text-muted mb-3">
                <div class="fw-semibold text-success">{{ $product->seller_name ?? 'Seller Name' }}</div>
                {{ $product->seller_contact ?? 'Contact details' }}<br>
                {{ $product->seller_address ?? 'Address' }}
            </div>
            <div class="d-grid gap-2">
                <form action="{{ route('products.addToCart', $product) }}" method="POST" class="d-inline">
                    @csrf
                    <div class="mb-2">
                        <label for="quantity" class="form-label small fw-semibold">Quantity (kg)</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock_in_kilos }}" required>
                    </div>
                    <button type="submit" class="btn btn-success cta-pill w-100">Buy Now</button>
                </form>
                <div class="d-flex gap-2">
                    <a href="{{ route('products') }}" class="btn btn-light flex-fill">Back</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
