@extends('layouts.app')
@section('title', $tour->name)
@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="h2 mb-1">{{ $tour->name }}</h1>
        <div class="d-flex align-items-center text-white-50">
            <span class="badge bg-light text-dark me-2">${{ number_format($tour->price) }}</span>
            <span>{{ $tour->duration_days }} days</span>
            <span class="mx-2">•</span>
            <span>Max {{ $tour->max_people }} guests</span>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-7">
            @if($tour->destination)
                <a href="{{ route('destinations.show', $tour->destination->slug) }}" class="badge bg-success-subtle text-success mb-3">{{ $tour->destination->name }}</a>
            @endif

            <div class="detail-section">
                <h4 class="section-title">Full Itinerary</h4>
                <div class="bg-light p-3 rounded" style="white-space: pre-line; font-size: 0.95rem; line-height: 1.6">
                    {{ $tour->itinerary ?: "Day 1: Pickup & travel to site\nDay 2: Main attractions with expert guide\nDay 3: Return with beautiful memories" }}
                </div>
            </div>

            <div class="detail-section">
                <h4 class="section-title">What's Included</h4>
                <div class="row">
                    <div class="col-md-8">
                        <ul class="amenity-list mb-0">
                            <li><i class="bi bi-check-circle text-success"></i> Professional English-speaking guide</li>
                            <li><i class="bi bi-check-circle text-success"></i> All entrance fees & tickets</li>
                            <li><i class="bi bi-check-circle text-success"></i> Comfortable private transport</li>
                            <li><i class="bi bi-check-circle text-success"></i> Bottled water & light snacks</li>
                            @if($tour->includes) <li><i class="bi bi-check-circle text-success"></i> {{ $tour->includes }}</li> @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Widget -->
        <div class="col-lg-5">
            <div class="booking-widget">
                <div>
                    <span class="price">${{ number_format($tour->price) }}</span>
                    <small class="text-muted">per person</small>
                </div>
                <div class="text-muted small mb-3">All taxes & fees included • Free cancellation up to 48h before</div>

                @auth
                    <form action="{{ route('book.tour', $tour->slug) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Preferred Date</label>
                            <input type="date" name="booking_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+2 days')) }}">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Travelers</label>
                                <input type="number" name="num_people" value="2" min="1" max="{{ $tour->max_people }}" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Notes</label>
                                <input name="notes" class="form-control" placeholder="Dietary, accessibility...">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 mt-3 py-2">Reserve My Spot</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">Login to Book This Tour</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Reviews -->
    <div class="mt-5 pt-4 border-top">
        <h4 class="mb-3">Traveler Reviews</h4>
        @auth
            <form method="POST" action="{{ route('reviews.store') }}" class="mb-4">
                @csrf
                <input type="hidden" name="reviewable_type" value="tour">
                <input type="hidden" name="reviewable_id" value="{{ $tour->id }}">
                <div class="d-flex gap-2">
                    <select name="rating" class="form-select w-auto">@for($i=5;$i>0;$i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor</select>
                    <input name="comment" class="form-control" placeholder="How was your tour?" required>
                    <button class="btn btn-outline-primary">Post Review</button>
                </div>
            </form>
        @endauth

        @forelse(($tour->reviews ?? []) as $r)
            <div class="review-card mb-2">{{ $r->user->name ?? 'Guest' }} — {{ str_repeat('★', $r->rating) }}<br><span class="small">{{ $r->comment }}</span></div>
        @empty
            <p class="text-muted">No reviews yet. Be the first after your trip!</p>
        @endforelse
    </div>
</div>
@endsection
