<div class="cart-rail">
    <a href="{{ route('cart.paid') }}" class="rail-link {{ $activeTab === 'paid' ? 'active' : '' }}">Paid</a>
    <a href="{{ route('cart.toPay') }}" class="rail-link {{ $activeTab === 'toPay' ? 'active' : '' }}">To Pay</a>
    <a href="{{ route('cart.toReceive') }}" class="rail-link {{ $activeTab === 'toReceive' ? 'active' : '' }}">To Receive</a>
    <a href="{{ route('cart.delivered') }}" class="rail-link {{ $activeTab === 'delivered' ? 'active' : '' }}">Delivered</a>
    <a href="{{ route('cart.history') }}" class="rail-link {{ $activeTab === 'history' ? 'active' : '' }}">History</a>
</div>

