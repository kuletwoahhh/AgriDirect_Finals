<div class="account-rail">
    <div class="text-center mb-3">
        @if(Auth::user()->profile_picture)
            <img src="{{ asset(Auth::user()->profile_picture) }}" class="rounded-circle mx-auto mb-2" style="width:64px;height:64px;object-fit:cover;" alt="Profile">
        @else
            <div class="rounded-circle bg-success-subtle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:64px;height:64px;">
                <span class="text-success fw-bold">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
            </div>
        @endif
        <div class="fw-semibold text-success" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#editProfileModal">{{ Auth::user()->name ?? 'Username' }}</div>
    </div>
    <a href="{{ route('account') }}" class="rail-link {{ $activeTab === 'account' ? 'active' : '' }}">Account</a>
    <a href="{{ route('payment') }}" class="rail-link {{ $activeTab === 'payment' ? 'active' : '' }}">Payment</a>
    <a href="{{ route('support') }}" class="rail-link {{ $activeTab === 'support' ? 'active' : '' }}">Support</a>
    <a href="{{ route('chat') }}" class="rail-link {{ $activeTab === 'chat' ? 'active' : '' }}">Chat with AgriDirect</a>
    <a href="{{ route('help') }}" class="rail-link {{ $activeTab === 'help' ? 'active' : '' }}">Help Centre</a>
    <a href="{{ route('history') }}" class="rail-link {{ $activeTab === 'history' ? 'active' : '' }}">History</a>
    <form method="POST" action="{{ route('logout') }}" class="mt-2">
        @csrf
        <button type="submit" class="rail-link text-danger w-100 text-start border-0 bg-transparent p-0">Logout</button>
    </form>
</div>

