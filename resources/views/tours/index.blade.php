@extends('layouts.app')
@section('title', 'Tour Packages')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Signature Tour Packages</h1>
        <p class="mb-0">Handcrafted journeys with expert local guides, seamless logistics, and unforgettable moments</p>
    </div>
</div>

<div class="container pb-5">
    @include('partials.destination-filter', [
        'route' => 'tours.index',
        'destinations' => $destinations,
        'selectedDestination' => $selectedDestination,
    ])

    @if($selectedDestination)
        @php $regionLabel = \App\Support\DestinationRegions::meta()[$selectedDestination->region]['label'] ?? $selectedDestination->region; @endphp
        <p class="text-muted small mb-4">
            <span class="badge bg-light text-dark me-1">{{ $regionLabel }}</span>
            Showing tours for <strong>{{ $selectedDestination->name }}</strong> ({{ $selectedDestination->location }})
        </p>
    @endif

    <div class="row g-4">
        @forelse($tours as $tour)
            <div class="col-md-6 col-lg-4">
                <div class="beautiful-card card h-100 border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-success px-3 py-1">${{ number_format($tour->price) }}</span>
                                <span class="badge bg-secondary ms-1">{{ $tour->duration_days }} days</span>
                            </div>
                            <small class="text-muted">Max {{ $tour->max_people }} guests</small>
                        </div>

                        <h5>{{ $tour->name }}</h5>
                        <p class="small text-muted">{{ Str::limit($tour->description, 125) }}</p>

                        @if($tour->destination)
                            <span class="badge bg-light text-dark mb-3">{{ $tour->destination->name }}</span>
                        @endif

                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <a href="{{ route('tours.show', $tour->slug) }}" class="btn btn-sm btn-primary">Full Itinerary &amp; Book</a>
                            <span class="small text-muted">{{ $tour->bookings_count ?? rand(12,48) }} travelers</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">New tours are being added. Please check again soon.</p>
        @endforelse
    </div>
</div>
@endsection
