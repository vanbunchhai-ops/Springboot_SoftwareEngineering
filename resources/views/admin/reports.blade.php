@extends('layouts.admin')
@section('title', 'Reports & Analytics')

@section('content')
    <div class="tourism-hero mb-4" style="padding: 1.5rem 2rem;">
        <div class="tourism-hero-content">
            <span class="tourism-badge"><i class="bi bi-bar-chart-line"></i> Analytics</span>
            <h2 style="font-size:1.45rem;">Reports &amp; Insights</h2>
            <p>Track bookings, revenue, and traveler trends across your Cambodia tourism platform.</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Performance Metrics</h2>
            <p class="text-muted mb-0">Bookings, revenue, and platform growth</p>
        </div>
        <div>
            <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm me-2">← Management</a>
            <button onclick="window.print()" class="btn btn-multi btn-sm">
                <i class="bi bi-printer"></i> Export / Print
            </button>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="admin-card stat-card stat-card--blue p-3">
                <div class="text-muted small">Total Bookings</div>
                <div class="fs-2 fw-bold">{{ number_format($totalBookings) }}</div>
                <div class="small text-success">+{{ $recentBookings }} in last 30 days</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="admin-card stat-card stat-card--green p-3">
                <div class="text-muted small">Total Revenue</div>
                <div class="fs-2 fw-bold">${{ number_format($totalRevenue) }}</div>
                <div class="small text-success">+${{ number_format($recentRevenue) }} (30 days)</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="admin-card stat-card stat-card--red p-3">
                <div class="text-muted small">Pending Bookings</div>
                <div class="fs-2 fw-bold stat-value--orange">{{ $pendingBookings }}</div>
                <div class="small">Need attention</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="admin-card stat-card stat-card--purple p-3">
                <div class="text-muted small">Active Users</div>
                <div class="fs-2 fw-bold">{{ $totalUsers }}</div>
                <div class="small text-success">+{{ $newUsers30 }} new (30d)</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Booking Status Breakdown -->
        <div class="col-lg-5">
            <div class="admin-card card h-100">
                <div class="card-header card-header-accent--blue"><strong>Booking Status Breakdown</strong></div>
                <div class="card-body">
                    @foreach($statusBreakdown as $status => $count)
                        @php
                            $percent = $totalBookings > 0 ? round(($count / $totalBookings) * 100) : 0;
                            $color = match($status) {
                                'pending' => 'warning',
                                'confirmed' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary'
                            };
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-capitalize">{{ $status }}</span>
                                <span><strong>{{ $count }}</strong> ({{ $percent }}%)</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-{{ $color }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Monthly Performance -->
        <div class="col-lg-7">
            <div class="admin-card card h-100">
                <div class="card-header card-header-accent--green"><strong>Monthly Performance (Last 6 Months)</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Month</th>
                                    <th>Bookings</th>
                                    <th>Revenue</th>
                                    <th style="width: 30%">Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyData as $row)
                                    @php
                                        $maxCount = max(array_column($monthlyData, 'count')) ?: 1;
                                        $barWidth = round(($row['count'] / $maxCount) * 100);
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $row['month'] }}</strong></td>
                                        <td>{{ $row['count'] }}</td>
                                        <td>${{ number_format($row['revenue']) }}</td>
                                        <td>
                                            <div class="progress" style="height: 14px;">
                                                <div class="progress-bar bg-success" style="width: {{ $barWidth }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Tours -->
        <div class="col-lg-6">
            <div class="admin-card card h-100">
                <div class="card-header card-header-accent--teal"><strong>Top Performing Tours</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tour Package</th>
                                <th class="text-end">Bookings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topTours as $tour)
                                <tr>
                                    <td>{{ $tour->name }}</td>
                                    <td class="text-end"><span class="badge bg-primary">{{ $tour->bookings_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center py-3 text-muted">No data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Destinations -->
        <div class="col-lg-6">
            <div class="admin-card card h-100">
                <div class="card-header card-header-accent--purple"><strong>Top Destinations by Tours</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Destination</th>
                                <th class="text-end">Tour Packages</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topDestinations as $dest)
                                <tr>
                                    <td>{{ $dest->name }}</td>
                                    <td class="text-end"><span class="badge bg-success">{{ $dest->tour_packages_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center py-3 text-muted">No data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="alert alert-light small">
            <strong>Note:</strong> This reports page pulls live data from the database. 
            For a full thesis, you can extend it with filters (date range), PDF export, or integrate with the Python AI recommender for "predicted demand" analytics.
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Optional: You can add Chart.js here later for real charts -->
    <script>
        // Future: Add Chart.js initialization for prettier graphs
        console.log('%c[Admin Reports] Page loaded with live analytics data', 'color:#6c757d');
    </script>
@endsection