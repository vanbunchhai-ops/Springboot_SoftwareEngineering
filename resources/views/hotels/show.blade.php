@extends('layouts.app')
@section('title', $hotel->name)
@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="h2 mb-1">{{ $hotel->name }} <span class="text-warning fs-4 ms-1">{{ str_repeat('★', $hotel->stars) }}</span></h1>
        <div class="text-white-50">{{ $hotel->location }} • <strong>${{ number_format($hotel->price_per_night) }}</strong> / night</div>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-7">
            <div class="detail-section">
                <h4 class="section-title">About This Hotel</h4>
                <p>{{ $hotel->description }}</p>
            </div>

            <div class="detail-section">
                <h4 class="section-title">Amenities</h4>
                <ul class="amenity-list">
                    @foreach(explode(',', $hotel->amenities ?? 'WiFi,Pool,Restaurant,Air Conditioning,Parking') as $amenity)
                        <li><i class="bi bi-check2 text-success"></i> {{ trim($amenity) }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="booking-widget">
                <div class="price">${{ number_format($hotel->price_per_night) }} <small>/ night</small></div>
                <hr>
                @auth
                    <form action="{{ route('book.hotel', $hotel->slug) }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-6"><label class="small">Check-in</label><input type="date" name="check_in" class="form-control" required></div>
                            <div class="col-6"><label class="small">Check-out</label><input type="date" name="check_out" class="form-control" required></div>
                            <div class="col-6"><label class="small">Guests</label><input type="number" name="guests" value="2" class="form-control" required></div>
                            <div class="col-6"><label class="small">Special requests</label><input name="special_requests" class="form-control" placeholder="Optional"></div>
                        </div>
                        <button class="btn btn-gold w-100 mt-3">Request Reservation</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">Login to Book This Hotel</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="mt-5 pt-4 border-top">
        <h5 class="mb-3">Guest Reviews</h5>
        @forelse(($hotel->reviews ?? []) as $r)
            <div class="review-card mb-2">{{ $r->user->name ?? 'Guest' }} — {{ str_repeat('★', $r->rating) }}<br><span class="small">{{ $r->comment }}</span></div>
        @empty
            <p class="text-muted">No reviews yet for this property.</p>
        @endforelse
    </div>
</div>
@endsection
