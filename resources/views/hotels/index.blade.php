@extends('layouts.app')
@section('title', 'Hotels')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Handpicked Hotels &amp; Stays</h1>
        <p class="mb-0">From luxury riverside resorts to charming boutique stays — find your perfect home away from home</p>
    </div>
</div>

<div class="container pb-5">
    @include('partials.destination-filter', [
        'route' => 'hotels.index',
        'destinations' => $destinations,
        'selectedDestination' => $selectedDestination,
    ])

    @if($selectedDestination)
        @php $regionLabel = \App\Support\DestinationRegions::meta()[$selectedDestination->region]['label'] ?? $selectedDestination->region; @endphp
        <p class="text-muted small mb-4">
            <span class="badge bg-light text-dark me-1">{{ $regionLabel }}</span>
            Showing stays in <strong>{{ $selectedDestination->location }}</strong>
        </p>
    @endif

    <div class="row g-4">
        @forelse($hotels as $h)
        <div class="col-md-4">
            <div class="beautiful-card card h-100 border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <h5 class="mb-0">{{ $h->name }}</h5>
                        <span class="text-warning">{{ str_repeat('★', $h->stars) }}</span>
                    </div>
                    <div class="text-muted small mb-3">{{ $h->location }} • <strong>${{ number_format($h->price_per_night) }}</strong>/night</div>
                    <p class="small text-muted">{{ Str::limit($h->description, 105) }}</p>
                    <a href="{{ route('hotels.show', $h->slug) }}" class="btn btn-sm btn-primary w-100">View Rooms &amp; Book</a>
                </div>
            </div>
        </div>
        @empty <p class="text-muted">New properties coming soon.</p> @endforelse
    </div>
</div>
@endsection
