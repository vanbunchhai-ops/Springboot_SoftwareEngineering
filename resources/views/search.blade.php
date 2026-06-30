@extends('layouts.app')
@section('title', 'Search Results')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Search Results</h1>
        <p class="mb-0">Results for <strong>“{{ $q }}”</strong></p>
    </div>
</div>

<div class="container pb-5">
    @if($q)
        <div class="row g-4">
            <!-- Destinations -->
            <div class="col-lg-4">
                <div class="admin-card card h-100">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <strong><i class="bi bi-geo-alt me-2"></i>Destinations</strong>
                        <span class="badge bg-success-subtle text-success">{{ count($destinations) }}</span>
                    </div>
                    <div class="card-body">
                        @forelse($destinations as $d)
                            <a href="{{ route('destinations.show', $d->slug) }}" class="d-flex align-items-center py-2 text-decoration-none border-bottom">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ $d->name }}</div>
                                    <small class="text-muted">{{ $d->location }}</small>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </a>
                        @empty
                            <div class="text-muted py-2">No matching destinations.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Hotels -->
            <div class="col-lg-4">
                <div class="admin-card card h-100">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <strong><i class="bi bi-building me-2"></i>Hotels</strong>
                        <span class="badge bg-warning-subtle text-warning">{{ count($hotels) }}</span>
                    </div>
                    <div class="card-body">
                        @forelse($hotels as $h)
                            <a href="{{ route('hotels.show', $h->slug) }}" class="d-flex align-items-center py-2 text-decoration-none border-bottom">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ $h->name }}</div>
                                    <small class="text-muted">{{ $h->location }} • ${{ number_format($h->price_per_night) }}/night</small>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </a>
                        @empty
                            <div class="text-muted py-2">No matching hotels.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Tours -->
            <div class="col-lg-4">
                <div class="admin-card card h-100">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <strong><i class="bi bi-airplane me-2"></i>Tour Packages</strong>
                        <span class="badge bg-info-subtle text-info">{{ count($tours) }}</span>
                    </div>
                    <div class="card-body">
                        @forelse($tours as $t)
                            <a href="{{ route('tours.show', $t->slug) }}" class="d-flex align-items-center py-2 text-decoration-none border-bottom">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ $t->name }}</div>
                                    <small class="text-muted">${{ number_format($t->price) }} • {{ $t->duration_days }} days</small>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </a>
                        @empty
                            <div class="text-muted py-2">No matching tours.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <p class="lead text-muted">Enter a search term above to explore destinations, hotels, and tours.</p>
        </div>
    @endif

    <div class="mt-4 text-center">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Back to Home</a>
    </div>
</div>
@endsection
