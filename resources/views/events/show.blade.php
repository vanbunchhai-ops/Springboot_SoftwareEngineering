@extends('layouts.app')
@section('title', $event->title)
@section('content')
<div class="page-header">
    <div class="container">
        <h1>{{ $event->title }}</h1>
        <div class="text-white-50">
            <i class="bi bi-calendar3 me-1"></i> {{ $event->start_date->format('F j, Y') }}
            @if($event->end_date) – {{ $event->end_date->format('F j, Y') }} @endif
            <span class="ms-3">• {{ $event->location }}</span>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="detail-section">
                <h4 class="section-title">About the Event</h4>
                <p class="lead">{{ $event->description }}</p>

                <div class="row g-3 mt-3">
                    <div class="col-md-4">
                        <div class="info-card h-100">
                            <div class="text-muted small">Category</div>
                            <div class="fw-semibold">{{ $event->category }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card h-100">
                            <div class="text-muted small">Price</div>
                            <div class="fw-bold text-success">
                                @if($event->price > 0)
                                    ${{ number_format($event->price, 2) }}
                                @else
                                    Free Entry
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card h-100">
                            <div class="text-muted small">Location</div>
                            <div class="fw-semibold">{{ $event->location }}</div>
                        </div>
                    </div>
                </div>
            </div>

            @if($event->image_path)
                <div class="detail-section">
                    <h4 class="section-title">Highlights</h4>
                    <img src="{{ $event->image_path }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 420px; width: 100%; object-fit: cover;" alt="{{ $event->title }}">
                </div>
            @endif
        </div>

        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="booking-widget">
                <h5>Join This Event</h5>
                <p class="small text-muted mb-3">Limited spots available. Secure your place today.</p>

                @auth
                    <a href="{{ route('user.bookings') }}" class="btn btn-gold w-100 mb-2">Book via My Account</a>
                    <div class="text-center small text-muted">or walk-in registration may be available</div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">Login to Book</a>
                    <p class="small text-center mt-2 text-muted">New here? <a href="{{ route('register') }}">Create an account</a></p>
                @endauth

                <hr>

                <div class="small">
                    <strong>Tip:</strong> QR e-tickets will be available in your account after booking (future enhancement).
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews if applicable -->
    <div class="detail-section mt-4">
        <h4 class="section-title mb-3">Reviews &amp; Feedback</h4>
        <p class="text-muted small">Share your experience after attending (reviews coming soon).</p>
    </div>
</div>
@endsection
