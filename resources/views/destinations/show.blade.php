@extends('layouts.app')

@section('title', $dest->name)

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1" style="background:transparent;padding:0">
                <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}" class="text-white-50">Destinations</a></li>
                <li class="breadcrumb-item active text-white">{{ $dest->name }}</li>
            </ol>
        </nav>
        <h1 class="mb-1">{{ $dest->name }}</h1>
        <div class="text-white-50">
            <i class="bi bi-geo-alt-fill"></i> {{ $dest->location }} 
            @if($dest->region) • {{ $dest->region }} @endif
            <span class="mx-2">•</span> 
            <span class="text-warning">★ {{ $dest->rating_avg ?: '4.8' }}</span>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-7">
            <!-- Main Photo + Gallery -->
            <img src="{{ $dest->images->first()?->image_path ?? 'https://picsum.photos/id/1016/900/520' }}" class="img-fluid rounded-3 shadow-sm mb-2" style="width:100%;max-height:480px;object-fit:cover" alt="{{ $dest->name }}">

            @if($dest->images->count() > 1)
                <div class="photo-grid mb-4">
                    @foreach($dest->images as $img)
                        <img src="{{ $img->image_path }}" alt="">
                    @endforeach
                </div>
            @endif

            <!-- Description -->
            <div class="detail-section">
                <h4 class="section-title">About {{ $dest->name }}</h4>
                <p class="lead">{{ $dest->description }}</p>

                @if($dest->highlights)
                    <div class="highlight-box mt-3">
                        <strong>Highlights:</strong> {{ $dest->highlights }}
                    </div>
                @endif
            </div>

            <!-- Practical Info -->
            <div class="detail-section">
                <h4 class="section-title">Practical Information</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-card h-100">
                            <div class="fw-semibold mb-1"><i class="bi bi-clock me-2"></i>Opening Hours</div>
                            <p class="mb-0">{{ $dest->opening_hours ?? 'Sunrise to sunset (typically 5:00 AM – 6:00 PM)' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card h-100">
                            <div class="fw-semibold mb-1"><i class="bi bi-currency-dollar me-2"></i>Entry Fee</div>
                            <p class="mb-0 fs-5 fw-bold">${{ number_format($dest->entry_fee, 2) }} <span class="fs-6 text-muted">per person</span></p>
                            <small class="text-muted">Children under 12 often free or discounted</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card h-100">
                            <div class="fw-semibold mb-1"><i class="bi bi-calendar-event me-2"></i>Best Time to Visit</div>
                            <p class="mb-0">{{ $dest->best_time_to_visit ?? 'November to March (cool & dry season)' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card h-100">
                            <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-2"></i>Travel Tips</div>
                            <ul class="small mb-0 ps-3">
                                <li>Wear comfortable walking shoes and modest clothing</li>
                                <li>Hire a licensed guide for deeper stories</li>
                                <li>Bring water and sun protection</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section (Beautiful) -->
            <div class="detail-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="section-title mb-0">Reviews &amp; Ratings</h4>
                    <span class="text-warning fs-5">★ {{ $dest->rating_avg ?: '4.8' }}</span>
                </div>

                @auth
                    <form action="{{ route('reviews.store') }}" method="POST" class="mb-4 p-3 border rounded-3 bg-light">
                        @csrf
                        <input type="hidden" name="reviewable_type" value="destination">
                        <input type="hidden" name="reviewable_id" value="{{ $dest->id }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small">Your Rating</label>
                                <select name="rating" class="form-select" required>
                                    @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
                                </select>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label small">Share your experience</label>
                                <div class="input-group">
                                    <textarea name="comment" class="form-control" rows="2" placeholder="What did you love about this place?" required></textarea>
                                    <button class="btn btn-primary" type="submit">Post</button>
                                </div>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-light py-2 mb-3">Please <a href="{{ route('login') }}">log in</a> to leave a review.</div>
                @endauth

                @forelse($dest->reviews as $r)
                    <div class="review-card mb-3">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $r->user->name ?? 'Traveler' }}</strong>
                            <span class="text-warning">{{ str_repeat('★', $r->rating) }}</span>
                        </div>
                        <p class="mb-1 mt-1">{{ $r->comment }}</p>
                        <small class="text-muted">{{ $r->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    <p class="text-muted">Be the first to share your experience at this destination.</p>
                @endforelse
            </div>
        </div>

        <!-- Sidebar Booking / Map Widget -->
        <div class="col-lg-5 mt-4 mt-lg-0">
            <div class="booking-widget">
                <div class="d-flex justify-content-between align-items-baseline">
                    <div>
                        <span class="price">${{ number_format($dest->entry_fee, 0) }}</span>
                        <small class="text-muted">entry / person</small>
                    </div>
                    @if($dest->featured)
                        <span class="badge bg-warning text-dark">Popular</span>
                    @endif
                </div>

                <hr>

                <a href="{{ route('tours.index') }}" class="btn btn-gold w-100 mb-2">Find Guided Tours</a>
                @auth
                    <form action="{{ route('favorites.toggle', $dest->id) }}" method="POST" class="d-grid">
                        @csrf
                        <button class="btn btn-outline-danger w-100">♥ Add to My Favorites</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Join to Save Favorites</a>
                @endauth

                <div class="small text-muted text-center mt-3">Free cancellation • Instant confirmation</div>
            </div>

            <!-- Map -->
            <div class="mt-4 p-3 border rounded-3 bg-white">
                <h6 class="mb-2">Location</h6>
                <div class="ratio ratio-16x9 rounded overflow-hidden mb-2">
                    <iframe 
                        src="https://www.google.com/maps?q={{ $dest->latitude }},{{ $dest->longitude }}&hl=en&z=13&output=embed" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <small class="text-muted">Coordinates: {{ $dest->latitude }}, {{ $dest->longitude }}</small>
            </div>

            <div class="mt-3">
                <a href="{{ route('tours.index') }}" class="btn btn-outline-secondary w-100 btn-sm">See all tours to this destination →</a>
            </div>
        </div>
    </div>

    <!-- Related -->
    <div class="mt-5 pt-4 border-top">
        <h5 class="mb-3">You Might Also Love</h5>
        <div class="row g-3">
            @foreach($related as $rel)
                <div class="col-6 col-md-3">
                    <a href="{{ route('destinations.show', $rel->slug) }}" class="text-decoration-none">
                        <div class="beautiful-card card">
                            <img src="{{ $rel->images->first()?->image_path ?? 'https://picsum.photos/300/150' }}" class="card-img-top" style="height:110px;object-fit:cover">
                            <div class="card-body py-2 px-3">
                                <div class="small fw-semibold text-dark">{{ $rel->name }}</div>
                                <div class="text-muted" style="font-size:0.78rem">{{ $rel->location }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
