@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Welcome back, {{ $user->name }}!</h1>
        <p class="mb-0">Here’s a quick overview of your Cambodia travel journey.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="beautiful-card card h-100">
                <div class="card-body">
                    <h5 class="mb-3">My Tour Bookings</h5>
                    @forelse($user->bookings as $b)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div class="fw-semibold">{{ $b->tourPackage->name ?? 'Tour' }}</div>
                                <small class="text-muted">{{ $b->booking_date }} • {{ $b->num_people }} guests</small>
                            </div>
                            <span class="badge bg-{{ $b->status == 'confirmed' ? 'success' : ($b->status == 'pending' ? 'warning' : 'secondary') }} align-self-start">{{ ucfirst($b->status) }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No tour bookings yet. <a href="{{ route('tours.index') }}">Browse tours</a></p>
                    @endforelse
                    <a href="{{ route('user.bookings') }}" class="btn btn-sm btn-outline-primary mt-3">View All Bookings</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="beautiful-card card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Favorite Destinations</h5>
                    @forelse($user->favorites as $f)
                        <a href="{{ route('destinations.show', $f->destination->slug) }}" class="d-flex align-items-center py-1 text-decoration-none">
                            <span>{{ $f->destination->name }}</span> <span class="ms-auto text-muted small">→</span>
                        </a>
                    @empty
                        <p class="text-muted">You haven’t saved any favorites yet. Start exploring!</p>
                    @endforelse
                    <a href="{{ route('user.favorites') }}" class="btn btn-sm btn-outline-danger mt-3">Manage Favorites</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary">Manage Profile &amp; Password</a>
    </div>
</div>
@endsection
