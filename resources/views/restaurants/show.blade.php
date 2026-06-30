@extends('layouts.app')
@section('title', $restaurant->name)
@section('content')
<div class="page-header">
    <div class="container">
        <h1>{{ $restaurant->name }}</h1>
        <div class="text-white-50">
            {{ $restaurant->location }} • {{ $restaurant->cuisine_type }} 
            <span class="ms-2">• {{ $restaurant->price_range }}</span>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-7">
            <div class="detail-section">
                <h4 class="section-title">About</h4>
                <p>{{ $restaurant->description }}</p>
                <p><strong>Opening Hours:</strong> {{ $restaurant->opening_hours ?? 'Check locally' }}</p>
            </div>

            <!-- MENU SECTION -->
            <div class="detail-section">
                <h4 class="section-title">Menu</h4>

                @if($restaurant->menuItems->count() > 0)
                    <div class="row g-3">
                        @foreach($restaurant->menuItems as $item)
                            <div class="col-md-6">
                                <div class="info-card h-100">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $item->name }}</strong>
                                            @if($item->category)
                                                <span class="badge bg-light text-muted ms-1">{{ $item->category }}</span>
                                            @endif
                                            <p class="small text-muted mb-0 mt-1">{{ $item->description }}</p>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-success">${{ number_format($item->price, 2) }}</div>
                                            @if(!$item->is_available)
                                                <span class="badge bg-secondary">Unavailable</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Menu coming soon. Please ask staff for current offerings.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="booking-widget">
                <h5>Visit This Restaurant</h5>
                <p class="small text-muted">Reserve a table or walk in during opening hours.</p>

                @auth
                    <a href="{{ route('user.bookings') }}" class="btn btn-gold w-100">Book via My Account</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">Login to Book Table</a>
                @endauth

                <div class="mt-3 small text-muted">
                    Contact: {{ $restaurant->phone ?? 'Available on-site' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews -->
    <div class="detail-section mt-4">
        <h4 class="section-title mb-3">Reviews</h4>

        @auth
            <form method="POST" action="{{ route('reviews.store') }}" class="mb-4">
                @csrf
                <input type="hidden" name="reviewable_type" value="restaurant">
                <input type="hidden" name="reviewable_id" value="{{ $restaurant->id }}">
                <div class="row g-2">
                    <div class="col-auto">
                        <select name="rating" class="form-select" required>
                            @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
                        </select>
                    </div>
                    <div class="col">
                        <input type="text" name="comment" class="form-control" placeholder="Share your experience..." required>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary">Post Review</button>
                    </div>
                </div>
            </form>
        @else
            <p class="text-muted small">Login to leave a review.</p>
        @endauth

        @forelse($restaurant->reviews as $r)
            <div class="review-card mb-2">
                <strong>{{ $r->user->name ?? 'Guest' }}</strong> — {{ str_repeat('★', $r->rating) }}
                <p class="mb-0 small">{{ $r->comment }}</p>
            </div>
        @empty
            <p class="text-muted">Be the first to review this restaurant.</p>
        @endforelse
    </div>
</div>
@endsection
