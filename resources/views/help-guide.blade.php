@extends('layout')

@section('content')
<section class="agr-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-success mb-0">{{ $guide['title'] }}</h3>
        </div>
        <a href="{{ route('help') }}" class="btn btn-outline-success cta-pill">← Back to Help Centre</a>
    </div>

    <div class="agr-card p-4">
        <h5 class="fw-bold text-success mb-4">Step-by-Step Guide</h5>
        <ol class="list-group list-group-numbered">
            @foreach ($guide['steps'] as $step)
                <li class="list-group-item border-0 bg-transparent py-2">
                    <div class="fw-semibold">{{ $step }}</div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endsection

