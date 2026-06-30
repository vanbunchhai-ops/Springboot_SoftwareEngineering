@extends('layouts.app')
@section('title', 'Restaurants')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Restaurants in Cambodia</h1>
        <p class="mb-0">From street food to fine dining — discover the best places to eat across the Kingdom</p>
    </div>
</div>

<div class="container pb-5">
    @include('partials.destination-filter', [
        'route' => 'restaurants.index',
        'destinations' => $destinations,
        'selectedDestination' => $selectedDestination,
    ])

    @if($selectedDestination)
        @php $regionLabel = \App\Support\DestinationRegions::meta()[$selectedDestination->region]['label'] ?? $selectedDestination->region; @endphp
        <p class="text-muted small mb-4">
            <span class="badge bg-light text-dark me-1">{{ $regionLabel }}</span>
            Showing dining in <strong>{{ $selectedDestination->location }}</strong>
        </p>
    @endif

    <div class="row g-4">
        @forelse($restaurants as $r)
            <div class="col-md-4">
                <div class="beautiful-card card h-100">
                    <div class="card-body">
                        <h5>{{ $r->name }}</h5>
                        <div class="mb-2">
                            <span class="badge bg-light text-dark">{{ $r->cuisine_type }}</span>
                            <span class="badge bg-secondary">{{ $r->price_range }}</span>
                        </div>
                        <p class="small text-muted">{{ Str::limit($r->description, 90) }}</p>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                @if($r->menu_items_count > 0)
                                    {{ $r->menu_items_count }} items on menu
                                @else
                                    Menu coming soon
                                @endif
                            </small>
                            <a href="{{ route('restaurants.show', $r->slug) }}" class="btn btn-sm btn-primary">View Menu &amp; Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No restaurants listed yet.</p>
        @endforelse
    </div>
</div>
@endsection
