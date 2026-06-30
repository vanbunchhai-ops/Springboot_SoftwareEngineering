@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="tourism-hero">
        <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="" class="tourism-hero-watermark">
        <div class="tourism-hero-icons">
            <i class="bi bi-airplane"></i>
            <i class="bi bi-compass"></i>
            <i class="bi bi-camera"></i>
        </div>
        <div class="tourism-hero-content">
            <span class="tourism-badge"><i class="bi bi-stars"></i> Kingdom of Wonder</span>
            <h2>Welcome back, {{ auth()->user()->name }}</h2>
            <p>Your command center for managing destinations, tours, hotels, and traveler experiences across Cambodia.</p>
            <div class="tourism-hero-stats">
                <span class="hero-stat-pill"><i class="bi bi-calendar3"></i> {{ now()->format('M j, Y') }}</span>
                <span class="hero-stat-pill"><i class="bi bi-geo-alt"></i> {{ $stats['destinations'] }} Destinations</span>
                <span class="hero-stat-pill"><i class="bi bi-journal-check"></i> {{ $stats['bookings'] }} Bookings</span>
                <span class="hero-stat-pill"><i class="bi bi-people"></i> {{ $stats['users'] }} Travelers</span>
            </div>
        </div>
    </div>

    <div class="cambodia-regions">
        <div class="w-100 mb-1"><span class="admin-section-title">Cambodia Regions</span></div>
        <div class="region-chip region-chip--siem">
            <span class="chip-icon"><i class="bi bi-bank2"></i></span>
            Siem Reap · Angkor
        </div>
        <div class="region-chip region-chip--phnom">
            <span class="chip-icon"><i class="bi bi-building"></i></span>
            Phnom Penh · Capital
        </div>
        <div class="region-chip region-chip--coast">
            <span class="chip-icon"><i class="bi bi-water"></i></span>
            Sihanoukville · Coast
        </div>
        <div class="region-chip region-chip--east">
            <span class="chip-icon"><i class="bi bi-tree"></i></span>
            Mondulkiri · Adventure
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Platform Overview</h2>
            <p class="text-muted mb-0">Real-time stats for your tourism platform</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm admin-search" style="width: 260px;">
                <input type="text" class="form-control" placeholder="Search bookings, users...">
                <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
            </div>
            <a href="{{ route('admin.management') }}" class="btn btn-multi btn-sm">
                <i class="bi bi-grid-1x2 me-1"></i> Management
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--blue p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Total Users</div>
                        <div class="fs-3 fw-bold">{{ $stats['users'] }}</div>
                        <span class="stat-trend stat-trend--up">+{{ $stats['new_users'] }} this month</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--green p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Destinations</div>
                        <div class="fs-3 fw-bold">{{ $stats['destinations'] }}</div>
                        <span class="stat-trend stat-trend--ok">4 regions</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-geo-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--gold p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Hotels</div>
                        <div class="fs-3 fw-bold">{{ $stats['hotels'] }}</div>
                        <span class="stat-trend stat-trend--ok">All tiers</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-building"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--teal p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Tour Packages</div>
                        <div class="fs-3 fw-bold">{{ $stats['tours'] }}</div>
                        <span class="stat-trend stat-trend--ok">Active</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-airplane"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--red p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Bookings</div>
                        <div class="fs-3 fw-bold">{{ $stats['bookings'] }}</div>
                        <span class="stat-trend stat-trend--warn">{{ $stats['pending_bookings'] }} pending</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-journal-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--green p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Revenue</div>
                        <div class="fs-4 fw-bold">${{ number_format($stats['total_revenue']) }}</div>
                        <span class="stat-trend stat-trend--up">All time</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-currency-dollar"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--red p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Messages</div>
                        <div class="fs-3 fw-bold">{{ $stats['messages'] }}</div>
                        <span class="stat-trend stat-trend--warn">Unread</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-envelope"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2 animate-in">
            <div class="admin-card stat-card stat-card--green p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">System</div>
                        <div class="fs-4 fw-bold stat-value--green">Good</div>
                        <span class="stat-trend stat-trend--ok">Online</span>
                    </div>
                    <div class="stat-icon-circle"><i class="bi bi-heart-pulse"></i></div>
                </div>
            </div>
        </div>
    </div>

    <h6 class="admin-section-title mb-3">Explore &amp; Manage</h6>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.management') }}#destinations" class="btn btn-accent-blue action-tile w-100 py-3 text-start d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-circle fs-4"></i>
                <div><strong>Destination</strong><br><small style="opacity:0.85">Angkor &amp; more</small></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.management') }}#hotels" class="btn btn-accent-red action-tile w-100 py-3 text-start d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-building fs-4"></i>
                <div><strong>Hotel</strong><br><small style="opacity:0.85">Stays</small></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.management') }}" class="btn btn-accent-green action-tile w-100 py-3 text-start d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-airplane fs-4"></i>
                <div><strong>Tour</strong><br><small style="opacity:0.85">Packages</small></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.management') }}" class="btn btn-accent-teal action-tile w-100 py-3 text-start d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-journal-check fs-4"></i>
                <div><strong>Bookings</strong><br><small style="opacity:0.85">Reservations</small></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.management') }}" class="btn btn-accent-purple action-tile w-100 py-3 text-start d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-people fs-4"></i>
                <div><strong>Users</strong><br><small style="opacity:0.85">Travelers</small></div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.reports') }}" class="btn btn-multi action-tile w-100 py-3 text-start d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-bar-chart fs-4"></i>
                <div><strong>Reports</strong><br><small style="opacity:0.85">Analytics</small></div>
            </a>
        </div>
    </div>

    <div class="admin-card card mb-4 glass-promo-card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <strong class="d-block"><i class="bi bi-person-gear me-1 text-warning"></i> Manage Your Admin Profile</strong>
                <small class="text-muted">Update your details, bio, and password for the tourism platform.</small>
            </div>
            <a href="{{ route('admin.profile') }}" class="btn btn-accent-gold btn-sm px-3">
                <i class="bi bi-pencil-square me-1"></i> Edit Profile
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="admin-card card h-100 card-luxe">
                <div class="card-header d-flex justify-content-between align-items-center card-header-accent--blue">
                    <h6 class="mb-0"><i class="bi bi-journal-text me-2"></i>Recent Bookings</h6>
                    <a href="{{ route('admin.bookings') }}" class="small text-decoration-none">View all →</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Traveler</th>
                                    <th>Experience</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBookings as $b)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="user-avatar" style="width:28px;height:28px;font-size:0.75rem">
                                                    {{ strtoupper(substr($b->user->name ?? 'G', 0, 1)) }}
                                                </div>
                                                <strong>{{ $b->user->name ?? 'Guest' }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $b->tourPackage->name ?? 'Hotel Booking' }}
                                            <br><small class="text-muted"><i class="bi bi-people"></i> {{ $b->num_people ?? 1 }} guests</small>
                                        </td>
                                        <td><small>{{ $b->booking_date }}</small></td>
                                        <td><strong class="stat-value--green">${{ number_format($b->total_amount) }}</strong></td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.bookings.status', $b->id) }}" class="d-inline">
                                                @csrf
                                                <select name="status" class="form-select form-select-sm" style="width:auto; min-width:110px"
                                                        data-confirm-change
                                                        data-confirm-title="Update Booking Status"
                                                        data-confirm-message="Change booking status to &quot;{value}&quot;?"
                                                        data-confirm-type="info"
                                                        data-confirm-btn="Yes, Update">
                                                    @foreach(['pending','confirmed','completed','cancelled'] as $s)
                                                        <option value="{{ $s }}" {{ $b->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4"><i class="bi bi-inbox"></i> No bookings yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="admin-card card h-100 card-luxe card-header-accent">
                <div class="card-header">
                    <h6 class="mb-0 stat-value--green"><i class="bi bi-exclamation-triangle me-2"></i>Pending Bookings</h6>
                </div>
                <div class="card-body">
                    @forelse($pendingBookingsList as $pb)
                        <div class="list-item-tourism d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $pb->user->name ?? 'Guest' }}</strong><br>
                                <small class="text-muted">{{ $pb->tourPackage->name ?? 'Booking' }}</small>
                            </div>
                            <form method="POST" action="{{ route('admin.bookings.status', $pb->id) }}"
                                  data-confirm
                                  data-confirm-title="Confirm Booking"
                                  data-confirm-message="Confirm booking for {{ $pb->user->name ?? 'Guest' }} — {{ $pb->tourPackage->name ?? 'Booking' }}?"
                                  data-confirm-type="success"
                                  data-confirm-btn="Yes, Confirm">
                                @csrf
                                <button type="submit" name="status" value="confirmed" class="btn btn-sm btn-accent-green">
                                    <i class="bi bi-check-lg"></i> Confirm
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-emoji-smile fs-2 d-block mb-2 stat-value--green"></i>
                            All clear — no pending bookings!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-5">
            <div class="admin-card card card-luxe">
                <div class="card-header d-flex justify-content-between card-header-accent">
                    <h6 class="mb-0"><i class="bi bi-person-plus me-2"></i>Recent Travelers</h6>
                    <a href="{{ route('admin.users') }}" class="small">Manage →</a>
                </div>
                <div class="card-body">
                    @forelse($recentUsers as $u)
                        <div class="list-item-tourism d-flex align-items-center">
                            <div class="user-avatar me-2" style="width:34px;height:34px;font-size:0.9rem">
                                {{ strtoupper(substr($u->name,0,1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->email }}</small>
                            </div>
                            <span class="badge bg-{{ $u->role && $u->role->name == 'admin' ? 'warning' : 'secondary' }} text-dark">{{ $u->role->name ?? 'user' }}</span>
                        </div>
                    @empty
                        <div class="text-muted text-center py-3">No recent registrations.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="admin-card card card-luxe">
                <div class="card-header d-flex justify-content-between align-items-center card-header-accent--teal">
                    <h6 class="mb-0"><i class="bi bi-envelope me-2"></i>Contact Messages <span class="badge bg-danger ms-1">{{ $stats['messages'] }}</span></h6>
                    <a href="{{ route('admin.management') }}" class="small">View all →</a>
                </div>
                <div class="card-body p-0">
                    @forelse($unreadMessages as $msg)
                        <div class="list-item-tourism d-flex justify-content-between align-items-start px-3">
                            <div class="flex-grow-1">
                                <strong>{{ $msg->name }}</strong> <small class="text-muted">{{ $msg->email }}</small><br>
                                <span class="small">{{ str($msg->message)->limit(80) }}</span>
                            </div>
                            <form method="POST" action="{{ route('admin.messages.read', $msg->id) }}"
                                  data-confirm
                                  data-confirm-title="Mark as Read"
                                  data-confirm-message="Mark message from {{ $msg->name }} as read?"
                                  data-confirm-type="info"
                                  data-confirm-btn="Yes, Mark Read">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-accent-teal" title="Mark as read"><i class="bi bi-check2"></i></button>
                            </form>
                        </div>
                    @empty
                        <div class="px-3 py-4 text-muted text-center">
                            <i class="bi bi-envelope-check fs-2 d-block mb-2 stat-value--teal"></i>
                            No unread messages — all caught up!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-center">
        <div class="tourism-footer-note">
            <img src="{{ asset('images/angkor-wat-logo.svg') }}" alt="" style="width:22px;height:22px;border-radius:4px">
            Powering Cambodia's digital tourism — Angkor, coastlines, culture &amp; adventure
        </div>
    </div>
@endsection