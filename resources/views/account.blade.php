@extends('layout')

@section('content')
@php($currentTab = $activeTab ?? 'account')
@php($productList = $products ?? collect())
@php($featured = $featuredProduct ?? $productList->first())

<section class="agr-card p-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted mb-1">My Account</p>
            <h3 class="fw-bold text-success mb-0">Products</h3>
        </div>
        <div class="text-success fw-semibold">
            <span class="text-muted">Home /</span> My Account
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            @include('partials.account_sidebar', ['activeTab' => $currentTab])
        </div>
        <div class="col-md-9">
            @switch($currentTab)
                @case('account')
                    <div class="row row-cols-2 row-cols-md-4 g-3 mb-3">
                        @forelse ($productList as $product)
                            <div class="col">
                                <div class="product-card p-2 text-center h-100 position-relative">
                                    <div class="position-absolute top-0 end-0 p-2" style="z-index: 10;">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}" title="Edit">
                                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
                                                </svg>
                                            </button>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <img src="{{ asset($product->image_path ?? 'rice.png') }}" class="img-fluid rounded-4 mb-2" alt="{{ $product->name }}">
                                    <div class="fw-semibold">{{ strtoupper($product->name) }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="col">
                                <div class="agr-card p-4 text-center text-muted">No products yet.</div>
                            </div>
                        @endforelse
                    </div>
                    <button class="btn btn-outline-success rounded-circle" style="width:64px;height:64px;" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <span class="fs-3 fw-bold">+</span>
                    </button>
                    @break

                @case('payment')
                    @php($cartItems = $cartItems ?? collect())
                    <div class="agr-card p-4">
                        <h5 class="fw-bold text-success mb-4">Payment</h5>
                        <div class="row g-3">
                            @forelse ($cartItems as $cartItem)
                                <div class="col-12">
                                    <div class="agr-card p-3 d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset($cartItem->product->image_path ?? 'rice.png') }}" class="rounded-4" style="width:70px;" alt="{{ $cartItem->product->name }}">
                                            <div>
                                                <div class="fw-semibold text-success">{{ $cartItem->product->name }}</div>
                                                <small class="text-muted">₱{{ number_format($cartItem->price_per_kilo, 0) }} • {{ $cartItem->quantity }} kg</small>
                                                <div class="mt-1">
                                                    @if($cartItem->status === 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">To Pay</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-success mb-2">₱{{ number_format($cartItem->price_per_kilo * $cartItem->quantity, 2) }}</div>
                                            @if($cartItem->status === 'to_pay')
                                                <button type="button" class="btn btn-success btn-sm cta-pill" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $cartItem->id }}">Pay Now</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="agr-card p-4 text-center text-muted">No items to pay.</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    @break

                @case('support')
                    @php($tickets = $tickets ?? collect())
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="agr-card p-4 h-100">
                                <h5 class="text-success fw-bold">Ticket status</h5>
                                <p class="text-muted mb-2">We respond within 24 hours.</p>
                                @if($tickets->isNotEmpty())
                                    <div class="alert alert-{{ $tickets->first()->status === 'open' ? 'warning' : 'success' }} rounded-4">
                                        <strong>Latest:</strong> {{ $tickets->first()->subject }} - {{ $tickets->first()->status === 'open' ? 'Open' : 'Closed' }}
                                    </div>
                                @else
                                    <div class="alert alert-info rounded-4">
                                        <strong>No tickets yet.</strong> Create your first support ticket below.
                                    </div>
                                @endif
                                <button class="btn btn-success cta-pill" data-bs-toggle="modal" data-bs-target="#newTicketModal">Open new ticket</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="agr-card p-4 h-100">
                                <h5 class="text-success fw-bold">Your Tickets</h5>
                                @forelse ($tickets->take(3) as $ticket)
                                    <div class="mb-3 pb-3 border-bottom">
                                        <div class="fw-semibold">{{ $ticket->subject }}</div>
                                        <small class="text-muted">{{ Str::limit($ticket->message, 50) }}</small>
                                        <div class="mt-1">
                                            <span class="badge bg-{{ $ticket->status === 'open' ? 'warning' : 'success' }}">{{ ucfirst($ticket->status) }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted small">No tickets yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @break

                @case('chat')
                    @php($messages = $messages ?? collect())
                    <div class="agr-card p-4">
                        <h5 class="fw-bold text-success mb-3">Chat with AgriDirect</h5>
                        <div class="bg-light rounded-4 p-3 mb-3" id="chatMessages" style="height:300px; overflow-y:auto;">
                            @forelse ($messages as $message)
                                @if($message->is_from_user)
                                    <div class="text-end mb-3">
                                        <div class="small text-muted">You • {{ $message->created_at->format('H:i') }}</div>
                                        <div class="agr-card p-3 mt-1 bg-success text-white d-inline-block">{{ $message->message }}</div>
                                    </div>
                                @else
                                    <div class="mb-3">
                                        <div class="small text-muted">AgriDirect • {{ $message->created_at->format('H:i') }}</div>
                                        <div class="agr-card p-3 mt-1">{{ $message->message }}</div>
                                    </div>
                                @endif
                            @empty
                                <div class="text-center text-muted py-4">No messages yet. Start a conversation!</div>
                            @endforelse
                        </div>
                        <form action="{{ route('chat.send') }}" method="POST" id="chatForm">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="message" class="form-control rounded-start-pill" placeholder="Type a message" required>
                                <button type="submit" class="btn btn-success rounded-end-pill">Send</button>
                            </div>
                        </form>
                    </div>
                    <script>
                        // Auto-scroll chat to bottom
                        document.addEventListener('DOMContentLoaded', function() {
                            const chatMessages = document.getElementById('chatMessages');
                            if (chatMessages) {
                                chatMessages.scrollTop = chatMessages.scrollHeight;
                            }
                        });
                    </script>
                    @break

                @case('help')
                    <div class="row g-3">
                        @foreach ([
                            ['title' => 'Placing an Order', 'slug' => 'placing-an-order'],
                            ['title' => 'Tracking Deliveries', 'slug' => 'tracking-deliveries'],
                            ['title' => 'Payment Methods', 'slug' => 'payment-methods'],
                        ] as $topic)
                            <div class="col-md-4">
                                <div class="agr-card p-4 h-100">
                                    <h6 class="fw-bold text-success">{{ $topic['title'] }}</h6>
                                    <p class="text-muted small">Step-by-step guidance tailored for farmers and buyers.</p>
                                    <a href="{{ route('help.guide', $topic['slug']) }}" class="text-success fw-semibold small">Read guide →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @break

                @case('history')
                    @php($activities = $activities ?? collect())
                    <div class="agr-card p-4">
                        <h5 class="fw-bold text-success mb-4">Recent activity</h5>
                        @forelse ($activities as $activity)
                            <div class="d-flex justify-content-between py-3 border-top">
                                <div>
                                    <div class="fw-semibold">{{ $activity->description }}</div>
                                    <small class="text-muted text-capitalize">{{ $activity->action }}</small>
                                </div>
                                <div class="text-muted small">{{ $activity->created_at->format('M d, Y H:i') }}</div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">No activity yet.</div>
                        @endforelse
                    </div>
                    @break

                @default
                    <div class="agr-card p-4 text-center text-muted">Select a tab to view details.</div>
            @endswitch
        </div>
    </div>
</section>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-success" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="price_per_kilo" class="form-label fw-semibold">Price per Kilo (₱) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('price_per_kilo') is-invalid @enderror" id="price_per_kilo" name="price_per_kilo" value="{{ old('price_per_kilo') }}" required>
                            @error('price_per_kilo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stock_in_kilos" class="form-label fw-semibold">Stock (kg) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stock_in_kilos') is-invalid @enderror" id="stock_in_kilos" name="stock_in_kilos" value="{{ old('stock_in_kilos') }}" required>
                            @error('stock_in_kilos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="harvested_at" class="form-label fw-semibold">Harvest Date</label>
                            <input type="date" class="form-control @error('harvested_at') is-invalid @enderror" id="harvested_at" name="harvested_at" value="{{ old('harvested_at') }}">
                            @error('harvested_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="seller_name" class="form-label fw-semibold">Seller Name</label>
                            <input type="text" class="form-control @error('seller_name') is-invalid @enderror" id="seller_name" name="seller_name" value="{{ old('seller_name', Auth::user()->name) }}">
                            @error('seller_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="seller_contact" class="form-label fw-semibold">Contact</label>
                            <input type="text" class="form-control @error('seller_contact') is-invalid @enderror" id="seller_contact" name="seller_contact" value="{{ old('seller_contact') }}">
                            @error('seller_contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="seller_address" class="form-label fw-semibold">Address</label>
                            <input type="text" class="form-control @error('seller_address') is-invalid @enderror" id="seller_address" name="seller_address" value="{{ old('seller_address') }}">
                            @error('seller_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label fw-semibold">Product Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Accepted formats: JPEG, PNG, JPG, GIF, WEBP (Max: 20MB - will be automatically optimized)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success cta-pill">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-success" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-3">
                        @if(Auth::user()->profile_picture)
                            <img src="{{ asset(Auth::user()->profile_picture) }}" class="rounded-circle mb-2" style="width:100px;height:100px;object-fit:cover;" alt="Profile">
                        @else
                            <div class="rounded-circle bg-success-subtle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:100px;height:100px;">
                                <span class="text-success fw-bold fs-3">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="profile_name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="profile_name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="profile_email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="profile_email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="profile_picture" class="form-label fw-semibold">Profile Picture</label>
                        <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" id="profile_picture" name="profile_picture" accept="image/*">
                        @error('profile_picture')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success cta-pill">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- New Ticket Modal -->
<div class="modal fade" id="newTicketModal" tabindex="-1" aria-labelledby="newTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-success" id="newTicketModalLabel">Create Support Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('support.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="subject" class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ticket_message" class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('message') is-invalid @enderror" id="ticket_message" name="message" rows="5" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success cta-pill">Create Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modals -->
@foreach ($productList as $product)
<div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="editProductModalLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-success" id="editProductModalLabel{{ $product->id }}">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_name{{ $product->id }}" class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name{{ $product->id }}" name="name" value="{{ old('name', $product->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_price_per_kilo{{ $product->id }}" class="form-label fw-semibold">Price per Kilo (₱) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="edit_price_per_kilo{{ $product->id }}" name="price_per_kilo" value="{{ old('price_per_kilo', $product->price_per_kilo) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_stock_in_kilos{{ $product->id }}" class="form-label fw-semibold">Stock (kg) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_stock_in_kilos{{ $product->id }}" name="stock_in_kilos" value="{{ old('stock_in_kilos', $product->stock_in_kilos) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edit_harvested_at{{ $product->id }}" class="form-label fw-semibold">Harvest Date</label>
                            <input type="date" class="form-control" id="edit_harvested_at{{ $product->id }}" name="harvested_at" value="{{ old('harvested_at', $product->harvested_at?->format('Y-m-d')) }}">
                        </div>

                        <div class="col-12">
                            <label for="edit_description{{ $product->id }}" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="edit_description{{ $product->id }}" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label for="edit_seller_name{{ $product->id }}" class="form-label fw-semibold">Seller Name</label>
                            <input type="text" class="form-control" id="edit_seller_name{{ $product->id }}" name="seller_name" value="{{ old('seller_name', $product->seller_name) }}">
                        </div>

                        <div class="col-md-4">
                            <label for="edit_seller_contact{{ $product->id }}" class="form-label fw-semibold">Contact</label>
                            <input type="text" class="form-control" id="edit_seller_contact{{ $product->id }}" name="seller_contact" value="{{ old('seller_contact', $product->seller_contact) }}">
                        </div>

                        <div class="col-md-4">
                            <label for="edit_seller_address{{ $product->id }}" class="form-label fw-semibold">Address</label>
                            <input type="text" class="form-control" id="edit_seller_address{{ $product->id }}" name="seller_address" value="{{ old('seller_address', $product->seller_address) }}">
                        </div>

                        <div class="col-12">
                            <label for="edit_image{{ $product->id }}" class="form-label fw-semibold">Product Image</label>
                            <input type="file" class="form-control" id="edit_image{{ $product->id }}" name="image" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image. Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                            @if($product->image_path)
                                <div class="mt-2">
                                    <img src="{{ asset($product->image_path) }}" class="img-thumbnail" style="max-width: 200px;" alt="Current image">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success cta-pill">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Payment Modals -->
@if(isset($cartItems))
    @foreach ($cartItems as $cartItem)
        @if($cartItem->status === 'to_pay')
        <div class="modal fade" id="paymentModal{{ $cartItem->id }}" tabindex="-1" aria-labelledby="paymentModalLabel{{ $cartItem->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-success" id="paymentModalLabel{{ $cartItem->id }}">Process Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('cart.pay', $cartItem) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="{{ asset($cartItem->product->image_path ?? 'rice.png') }}" class="rounded-4" style="width:80px;" alt="{{ $cartItem->product->name }}">
                                    <div>
                                        <div class="fw-semibold text-success">{{ $cartItem->product->name }}</div>
                                        <small class="text-muted">₱{{ number_format($cartItem->price_per_kilo, 0) }} • {{ $cartItem->quantity }} kg</small>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span class="fw-semibold">₱{{ number_format($cartItem->price_per_kilo * $cartItem->quantity, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-success fw-bold">
                                    <span>Total:</span>
                                    <span>₱{{ number_format($cartItem->price_per_kilo * $cartItem->quantity, 2) }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="payment_method" value="gcash" class="btn btn-success cta-pill">Pay via GCash</button>
                                    <button type="submit" name="payment_method" value="bank_transfer" class="btn btn-outline-success cta-pill">Bank Transfer</button>
                                </div>
                            </div>
                            <div class="alert alert-info small mb-0">
                                <strong>Note:</strong> This is a demo payment. In production, this would redirect to the actual payment gateway.
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach
@endif
@endsection
