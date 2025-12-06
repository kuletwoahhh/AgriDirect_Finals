@extends('layout')

@section('content')
@php($currentTab = $activeTab ?? 'paid')
@php($items = $cartItems ?? collect())
@php($highlight = $featuredProduct ?? $items->first()?->product)

<section class="agr-card p-4">
    <h3 class="fw-bold text-success mb-4">My Cart</h3>
    <div class="row g-4">
        <div class="col-md-3">
            @include('partials.cart_sidebar', ['activeTab' => $currentTab])
        </div>
        <div class="col-md-9">
            @if($highlight)
                <div class="bg-success-subtle rounded-4 p-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset($highlight->image_path ?? 'rice.png') }}" class="rounded-4" alt="{{ $highlight->name }}" style="width:120px;">
                        <div>
                            <div class="fw-bold fs-5 text-success">{{ strtoupper($highlight->name) }}</div>
                            <div class="text-muted">₱{{ number_format($highlight->price_per_kilo, 0) }} per kg</div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row row-cols-1 row-cols-md-2 g-3">
                @forelse ($items as $cartItem)
                    <div class="col">
                        <div class="agr-card p-3 h-100 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset($cartItem->product->image_path ?? 'rice.png') }}" class="rounded-4" alt="{{ $cartItem->product->name }}" style="width:70px;">
                                <div>
                                    <div class="fw-semibold text-success">{{ $cartItem->product->name }}</div>
                                    <small class="text-muted">₱{{ number_format($cartItem->price_per_kilo, 0) }} • {{ $cartItem->quantity }} kg</small>
                                    <div class="mt-1">
                                        @if($cartItem->status === 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @elseif($cartItem->status === 'to_receive')
                                            <span class="badge bg-info">To Receive</span>
                                        @elseif($cartItem->status === 'delivered')
                                            <span class="badge bg-primary">Delivered</span>
                                        @else
                                            <span class="badge bg-warning text-dark">To Pay</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success mb-2">₱{{ number_format($cartItem->price_per_kilo * $cartItem->quantity, 2) }}</div>
                                @if($cartItem->status === 'paid' || $cartItem->status === 'delivered')
                                    <form action="{{ route('cart.remove', $cartItem) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Pay first to remove">Remove</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="agr-card p-4 text-center text-muted">
                            @if($currentTab === 'toPay')
                                No items to pay.
                            @elseif($currentTab === 'paid')
                                No paid items.
                            @else
                                No items in cart.
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
