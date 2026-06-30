@extends('layouts.admin')
@section('title', 'Management')

@section('content')
<div class="tourism-hero mb-4" style="padding: 1.5rem 2rem;">
    <div class="tourism-hero-content">
        <span class="tourism-badge"><i class="bi bi-map"></i> Travel Modules</span>
        <h2 style="font-size:1.45rem;">Management Overview</h2>
        <p>Curate destinations, accommodations, dining, and experiences for travelers exploring Cambodia.</p>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="admin-page-title mb-1">Platform Modules</h2>
        <p class="text-muted mb-0">High-level summary and quick access to all tourism services</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
</div>

<div class="row g-3 mb-4">
    @php
        $statColors = ['blue', 'red', 'orange', 'teal', 'purple', 'green'];
        $statItems = [
            ['label' => 'Destinations', 'value' => $overviewStats['destinations']],
            ['label' => 'Hotels', 'value' => $overviewStats['hotels']],
            ['label' => 'Restaurants', 'value' => $overviewStats['restaurants']],
            ['label' => 'Tour Packages', 'value' => $overviewStats['tours']],
            ['label' => 'Bookings', 'value' => $overviewStats['bookings']],
            ['label' => 'Users', 'value' => $overviewStats['users']],
        ];
    @endphp
    @foreach($statItems as $i => $item)
    <div class="col-6 col-md-4 col-lg-2">
        <div class="admin-card stat-card stat-card--{{ $statColors[$i] }} p-3 text-center">
            <div class="fs-4 fw-bold stat-value--{{ $statColors[$i] }}">{{ $item['value'] }}</div>
            <div class="small text-muted">{{ $item['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-4" id="destinations">
        <div class="admin-card card h-100 module-card module-card--destinations">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="module-icon module-icon--blue me-3"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <h5 class="mb-0">Destinations</h5>
                        <small class="text-muted">{{ $overviewStats['destinations'] }} total</small>
                    </div>
                </div>
                <p class="small text-muted">Manage tourist attractions, images, and details.</p>
                <a href="{{ route('admin.destinations') }}" class="btn btn-sm btn-accent-blue w-100">Manage Destinations</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4" id="hotels">
        <div class="admin-card card h-100 module-card module-card--hotels">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="module-icon module-icon--red me-3"><i class="bi bi-building"></i></div>
                    <div>
                        <h5 class="mb-0">Hotels</h5>
                        <small class="text-muted">{{ $overviewStats['hotels'] }} total</small>
                    </div>
                </div>
                <p class="small text-muted">Add and manage accommodation properties across Cambodia.</p>
                <a href="{{ route('admin.hotels') }}" class="btn btn-sm btn-accent-red w-100">Manage Hotels</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card card h-100 module-card module-card--restaurants">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="module-icon module-icon--orange me-3"><i class="bi bi-cup-straw"></i></div>
                    <div>
                        <h5 class="mb-0">Restaurants</h5>
                        <small class="text-muted">{{ $overviewStats['restaurants'] }} total</small>
                    </div>
                </div>
                <p class="small text-muted">Curate dining options and menus for travelers.</p>
                <a href="{{ route('admin.restaurants') }}" class="btn btn-sm btn-accent-orange w-100">Manage Restaurants</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card card h-100 module-card module-card--tours">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="module-icon module-icon--teal me-3"><i class="bi bi-airplane"></i></div>
                    <div>
                        <h5 class="mb-0">Tour Packages</h5>
                        <small class="text-muted">{{ $overviewStats['tours'] }} total</small>
                    </div>
                </div>
                <p class="small text-muted">Create and manage guided experiences and itineraries.</p>
                <a href="{{ route('admin.tours') }}" class="btn btn-sm btn-accent-teal w-100">Manage Tours</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card card h-100 module-card module-card--bookings">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="module-icon module-icon--green me-3"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <h5 class="mb-0">Bookings</h5>
                        <small class="text-muted">{{ $overviewStats['bookings'] }} total</small>
                    </div>
                </div>
                <p class="small text-muted">View, update status, and manage all reservations.</p>
                <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-accent-green w-100">Manage Bookings</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card card h-100 module-card module-card--users">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="module-icon module-icon--purple me-3"><i class="bi bi-people"></i></div>
                    <div>
                        <h5 class="mb-0">Users &amp; Roles</h5>
                        <small class="text-muted">{{ $overviewStats['users'] }} total</small>
                    </div>
                </div>
                <p class="small text-muted">Manage user accounts and assign roles/permissions.</p>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-accent-purple w-100">Manage Users</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <div class="admin-card card">
        <div class="card-body">
            <h6 class="mb-2 admin-section-title"><i class="bi bi-info-circle me-2"></i>Quick Tips</h6>
            <p class="small text-muted mb-0">
                Use the sidebar for direct access to each module. The dedicated pages offer full CRUD functionality,
                filters, and detailed forms. This overview provides a high-level snapshot for quick monitoring.
            </p>
        </div>
    </div>
</div>
@endsection