@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero -->
    <div class="hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center">
                <div class="col-lg-7 text-white py-5 py-lg-4">
                    <div class="mb-3 animate-up">
                        <span class="hero-badge"><i class="bi bi-stars"></i> 2026 Tourism Season Open</span>
                    </div>
                    <h1 class="mb-3 animate-up" style="animation-delay:0.05s">Experience the<br>Kingdom of Wonder</h1>
                    <p class="lead mb-4 animate-up" style="max-width:480px;opacity:0.92;animation-delay:0.1s">
                        Journey through ancient temples, tropical islands, and living Khmer culture with trusted local experiences.
                    </p>

                    <div class="d-flex flex-wrap gap-3 animate-up" style="animation-delay:0.15s">
                        <a href="{{ route('destinations.index') }}" class="btn btn-gold btn-lg px-5 py-2.5">
                            <i class="bi bi-compass me-2"></i>Explore Destinations
                        </a>
                        <a href="{{ route('tours.index') }}" class="btn btn-book btn-lg px-5 py-2.5">
                            <i class="bi bi-airplane me-2"></i>Browse Tours
                        </a>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4 pt-2 animate-up" style="animation-delay:0.2s">
                        <span class="hero-stat-pill"><i class="bi bi-star-fill"></i> 4.9/5 from 12,840 travelers</span>
                        <span class="hero-stat-pill"><i class="bi bi-geo-alt"></i> 120+ destinations</span>
                        <span class="hero-stat-pill"><i class="bi bi-shield-check"></i> Trusted local guides</span>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block animate-up" style="animation-delay:0.25s">
                    <div class="position-relative" style="height:360px">
                        <div class="position-absolute hero-float-card hero-float-card--top" style="right:10px;top:10px;width:230px">
                            <div class="d-flex align-items-center gap-3">
                                <div class="hero-icon-ring hero-icon-ring--green">
                                    <i class="bi bi-sunrise"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Angkor Sunrise</div>
                                    <div class="text-muted small">Tomorrow &bull; 4.2k booked</div>
                                    <span class="badge mt-1" style="background:rgba(13,92,61,0.1);color:var(--green);font-size:0.65rem">Most Popular</span>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute hero-float-card hero-float-card--bottom" style="left:0;bottom:20px;width:210px">
                            <div class="d-flex align-items-center gap-3">
                                <div class="hero-icon-ring hero-icon-ring--blue">
                                    <i class="bi bi-water"></i>
                                </div>
                                <div>
                                    <div class="small fw-bold" style="color:var(--teal)">Limited spots left</div>
                                    <div class="fw-bold text-dark">Koh Rong Escape</div>
                                    <div class="text-muted small">3 days from <strong class="text-success">$189</strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute" style="right:60px;bottom:80px;opacity:0.2">
                            <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="" style="width:90px;height:90px">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Region strip -->
    <div class="container">
        <div class="home-regions scroll-reveal scroll-reveal-scale">
            <div class="w-100 mb-1"><span class="section-eyebrow"><i class="bi bi-map"></i> Explore Cambodia</span></div>
            <a href="{{ route('destinations.index') }}" class="home-region-chip home-region-chip--siem text-decoration-none">
                <span class="chip-dot"><i class="bi bi-bank2"></i></span>
                Siem Reap &middot; Angkor
            </a>
            <a href="{{ route('destinations.index') }}" class="home-region-chip home-region-chip--phnom text-decoration-none">
                <span class="chip-dot"><i class="bi bi-building"></i></span>
                Phnom Penh &middot; Capital
            </a>
            <a href="{{ route('destinations.index') }}" class="home-region-chip home-region-chip--coast text-decoration-none">
                <span class="chip-dot"><i class="bi bi-water"></i></span>
                Sihanoukville &middot; Coast
            </a>
            <a href="{{ route('destinations.index') }}" class="home-region-chip home-region-chip--east text-decoration-none">
                <span class="chip-dot"><i class="bi bi-tree"></i></span>
                Mondulkiri &middot; Adventure
            </a>
        </div>
    </div>

    <!-- About -->
    <section class="home-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 scroll-reveal scroll-reveal-left">
                    <span class="section-eyebrow"><i class="bi bi-heart"></i> Discover Cambodia</span>
                    <h2 class="section-heading">Welcome to the Kingdom of Wonder</h2>
                    <p class="section-sub mb-4">From the awe-inspiring temples of Angkor to the tropical islands of the south, Cambodia offers travelers an incredible blend of ancient history, vibrant culture, and natural beauty.</p>

                    <div class="about-feature">
                        <div class="about-feature-icon about-feature-icon--gold"><i class="bi bi-bank2"></i></div>
                        <div>
                            <div class="fw-bold">Ancient Temple Heritage</div>
                            <div class="small text-muted">Walk through 1,000-year-old Angkor Wat and hidden jungle temples.</div>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon about-feature-icon--green"><i class="bi bi-water"></i></div>
                        <div>
                            <div class="fw-bold">Islands &amp; Beaches</div>
                            <div class="small text-muted">Crystal waters, white sand, and coral reefs along the Gulf of Thailand.</div>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon about-feature-icon--blue"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="fw-bold">Authentic Local Experiences</div>
                            <div class="small text-muted">Trusted hotels, restaurants, guided tours and cultural events.</div>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="btn btn-outline-primary mt-2 px-4">
                        <i class="bi bi-arrow-right me-1"></i> Learn more about Cambodia
                    </a>
                </div>
                <div class="col-lg-6 scroll-reveal scroll-reveal-right" data-delay="150">
                    <div class="about-frame">
                        <img src="{{ asset('images/angkor-wat-hero.jpg') }}" alt="Angkor Wat, Cambodia">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Destinations -->
    <section class="home-section home-section--alt" id="featured">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 scroll-reveal">
                <div>
                    <span class="section-eyebrow"><i class="bi bi-geo-alt"></i> Top Picks</span>
                    <h3 class="section-heading mb-0">Featured Destinations</h3>
                </div>
                <a href="{{ route('destinations.index') }}" class="view-all-link">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                @forelse($featuredDestinations as $dest)
                    <div class="col-md-6 col-lg-3 scroll-reveal" data-delay="{{ $loop->index * 100 }}">
                        <div class="dest-card h-100">
                            <div class="dest-card-img-wrap">
                                <img src="{{ $dest->images->first()?->image_path ?? asset('images/angkor-wat-hero.jpg') }}" alt="{{ $dest->name }}">
                                <span class="dest-card-badge"><i class="bi bi-geo-alt me-1"></i>{{ $dest->location }}</span>
                                @if($dest->featured)
                                    <span class="dest-card-featured badge text-bg-warning">Featured</span>
                                @endif
                            </div>
                            <div class="card-body p-3">
                                <h5 class="fw-bold mb-1">{{ $dest->name }}</h5>
                                <p class="text-muted small mb-3">{{ Str::limit($dest->description, 85) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $dest->best_time_to_visit ?? 'Year-round' }}</small>
                                    <a href="{{ route('destinations.show', $dest->slug) }}" class="btn btn-sm btn-gold">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><p class="text-muted">No featured destinations yet.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Popular Tours -->
    <section class="home-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 scroll-reveal">
                <div>
                    <span class="section-eyebrow"><i class="bi bi-airplane"></i> Curated Journeys</span>
                    <h3 class="section-heading mb-0">Popular Tour Packages</h3>
                </div>
                <a href="{{ route('tours.index') }}" class="view-all-link">Browse all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                @forelse($popularTours as $tour)
                    <div class="col-md-4 scroll-reveal" data-delay="{{ $loop->index * 120 }}">
                        <div class="tour-card h-100 p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="tour-card-duration"><i class="bi bi-calendar3 me-1"></i>{{ $tour->duration_days }} days</span>
                                <span class="tour-card-price">${{ number_format($tour->price, 0) }}</span>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $tour->name }}</h5>
                            <p class="small text-muted mb-3">{{ Str::limit($tour->description, 110) }}</p>
                            @if($tour->destination)
                                <p class="mb-3"><small class="text-muted"><i class="bi bi-geo-alt text-primary"></i> {{ $tour->destination->name }}</small></p>
                            @endif
                            <a href="{{ route('tours.show', $tour->slug) }}" class="btn btn-sm btn-gold">
                                <i class="bi bi-map me-1"></i> View Itinerary
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Tours coming soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Events -->
    <section class="home-section home-section--alt">
        <div class="container">
            <div class="mb-4 scroll-reveal">
                <span class="section-eyebrow"><i class="bi bi-calendar-event"></i> Culture &amp; Festivals</span>
                <h3 class="section-heading mb-0">Upcoming Events</h3>
            </div>
            <div class="row g-4">
                @forelse($upcomingEvents as $event)
                    <div class="col-md-4 scroll-reveal" data-delay="{{ $loop->index * 120 }}">
                        <div class="event-card h-100">
                            <img src="{{ $event->image_path ?? 'https://images.unsplash.com/photo-1528183429752-a97d0bf99b5a?w=400&q=80' }}" class="card-img-top" style="height:170px;object-fit:cover" alt="{{ $event->title }}">
                            <div class="card-body p-3">
                                <div class="d-flex gap-3 align-items-start">
                                    <div class="event-date-badge">
                                        <span class="day">{{ $event->start_date->format('d') }}</span>
                                        {{ $event->start_date->format('M') }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="badge bg-danger-subtle text-danger mb-1" style="font-size:0.68rem">{{ $event->category }}</span>
                                        <h6 class="fw-bold mb-1">{{ $event->title }}</h6>
                                        <p class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $event->location }}</p>
                                        <p class="small text-muted mb-2">{{ Str::limit($event->description, 75) }}</p>
                                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-sm btn-outline-secondary">Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Check back for upcoming cultural celebrations.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="home-section pt-0">
        <div class="container">
            <div class="home-cta scroll-reveal scroll-reveal-scale">
                <h3>Ready to start your Cambodia adventure?</h3>
                <p class="mb-4 opacity-75" style="max-width:480px;margin:0 auto">Create a free account to save favorites, book tours, and plan your perfect journey.</p>
                <a href="{{ route('register') }}" class="btn btn-gold btn-lg me-2 mb-2 mb-md-0 px-4">
                    <i class="bi bi-person-plus me-1"></i> Create Free Account
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-chat-dots me-1"></i> Contact our team
                </a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="home-section home-section--alt pt-4">
        <div class="container">
            <div class="text-center mb-5 section-heading-center scroll-reveal">
                <span class="section-eyebrow justify-content-center"><i class="bi bi-award"></i> By the Numbers</span>
                <h3 class="section-title section-heading">Why Travelers Love Cambodia</h3>
                <p class="section-sub mx-auto">A destination that offers history, adventure, spirituality, and relaxation — all in one journey.</p>
            </div>
            <div class="row g-3">
                <div class="col-6 col-md-3 scroll-reveal" data-delay="0">
                    <div class="home-stat">
                        <div class="home-stat-icon" style="background:rgba(212,175,55,0.12);color:var(--gold-dark)"><i class="bi bi-hourglass-split"></i></div>
                        <div class="number">5,000+</div>
                        <div class="label">Years of History</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 scroll-reveal" data-delay="100">
                    <div class="home-stat">
                        <div class="home-stat-icon" style="background:rgba(3,46,161,0.1);color:var(--blue)"><i class="bi bi-globe"></i></div>
                        <div class="number">2 UNESCO</div>
                        <div class="label">World Heritage Sites</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 scroll-reveal" data-delay="200">
                    <div class="home-stat">
                        <div class="home-stat-icon" style="background:rgba(56,189,248,0.12);color:var(--teal)"><i class="bi bi-water"></i></div>
                        <div class="number">200+</div>
                        <div class="label">Islands &amp; Beaches</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 scroll-reveal" data-delay="300">
                    <div class="home-stat">
                        <div class="home-stat-icon" style="background:rgba(13,92,61,0.12);color:var(--green)"><i class="bi bi-star-fill"></i></div>
                        <div class="number">4.9/5</div>
                        <div class="label">Average Guest Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Signature Experiences -->
    <section class="home-section">
        <div class="container">
            <div class="mb-4 scroll-reveal">
                <span class="section-eyebrow"><i class="bi bi-gem"></i> Must-Do</span>
                <h3 class="section-heading mb-0">Signature Experiences</h3>
            </div>
            <div class="row g-4">
                <div class="col-md-4 scroll-reveal" data-delay="0">
                    <div class="exp-card exp-card--gold h-100 p-4">
                        <div class="exp-card-icon" style="background:rgba(234,179,8,0.12);color:#ca8a04"><i class="bi bi-sunrise"></i></div>
                        <h5 class="fw-bold">Angkor Sunrise Tour</h5>
                        <p class="small text-muted mb-3">Watch the sun rise over the world's largest religious monument. Includes expert guide and breakfast on the temple grounds.</p>
                        <span class="badge bg-warning text-dark">Most Popular</span>
                    </div>
                </div>
                <div class="col-md-4 scroll-reveal" data-delay="120">
                    <div class="exp-card exp-card--blue h-100 p-4">
                        <div class="exp-card-icon" style="background:rgba(56,189,248,0.12);color:var(--blue)"><i class="bi bi-water"></i></div>
                        <h5 class="fw-bold">Koh Rong Island Escape</h5>
                        <p class="small text-muted mb-3">3 days of white sand beaches, crystal waters, snorkeling coral reefs, and vibrant beach parties at night.</p>
                        <span class="badge text-bg-info">Beach + Adventure</span>
                    </div>
                </div>
                <div class="col-md-4 scroll-reveal" data-delay="240">
                    <div class="exp-card exp-card--green h-100 p-4">
                        <div class="exp-card-icon" style="background:rgba(13,92,61,0.12);color:var(--green)"><i class="bi bi-flower1"></i></div>
                        <h5 class="fw-bold">Khmer New Year Festival</h5>
                        <p class="small text-muted mb-3">Experience Cambodia's biggest cultural celebration with water fights, traditional games, temple visits, and family feasts.</p>
                        <span class="badge bg-success">Cultural Immersion</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="home-section home-section--alt">
        <div class="container">
            <div class="mb-4 scroll-reveal">
                <span class="section-eyebrow"><i class="bi bi-chat-quote"></i> Real Stories</span>
                <h3 class="section-heading mb-0">Traveler Stories</h3>
            </div>
            <div class="row g-4">
                <div class="col-md-6 scroll-reveal scroll-reveal-left" data-delay="0">
                    <div class="review-card">
                        <div class="d-flex mb-3">
                            <div class="user-avatar me-3" style="width:48px;height:48px;font-size:1.1rem">S</div>
                            <div>
                                <strong>Sarah Mitchell</strong>
                                <span class="text-muted small"> &bull; Australia</span>
                                <div class="review-stars small mt-1">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            </div>
                        </div>
                        <p class="mb-0" style="font-size:0.92rem;line-height:1.6">"The platform made planning my first trip to Cambodia effortless. The Angkor tour was perfectly organized and the local guide was incredible. Will be back!"</p>
                    </div>
                </div>
                <div class="col-md-6 scroll-reveal scroll-reveal-right" data-delay="150">
                    <div class="review-card">
                        <div class="d-flex mb-3">
                            <div class="user-avatar me-3" style="width:48px;height:48px;font-size:1.1rem;background:linear-gradient(135deg,#0d5c3d,#032ea1);color:white">J</div>
                            <div>
                                <strong>Jean-Luc Moreau</strong>
                                <span class="text-muted small"> &bull; France</span>
                                <div class="review-stars small mt-1">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            </div>
                        </div>
                        <p class="mb-0" style="font-size:0.92rem;line-height:1.6">"Booked the Koh Rong package directly through the site. Everything from ferry to hotel to snorkeling trip was flawless. Beautiful memories!"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection