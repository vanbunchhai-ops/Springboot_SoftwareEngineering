@extends('layouts.app')
@section('title', 'My Bookings')
@section('content')
<div class="page-header">
    <div class="container"><h1>My Bookings</h1></div>
</div>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-6">
            <h5 class="mb-3">Tour Packages</h5>
            @forelse($bookings as $b)
                <div class="beautiful-card card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="fw-semibold">{{ $b->tourPackage->name ?? 'Tour Package' }}</div>
                                <small class="text-muted">{{ $b->booking_date }} • {{ $b->num_people }} guests</small>
                            </div>
                            <span class="badge bg-{{ $b->status=='confirmed'?'success':($b->status=='pending'?'warning':'secondary') }}">{{ ucfirst($b->status) }}</span>
                        </div>
                        <div class="mt-2">Total: <strong>${{ number_format($b->total_amount) }}</strong></div>
                    </div>
                </div>
            @empty <p class="text-muted">No tour bookings yet.</p> @endforelse
        </div>

        <div class="col-lg-6">
            <h5 class="mb-3">Hotel Reservations</h5>
            @forelse($hotelBookings as $hb)
                <div class="beautiful-card card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="fw-semibold">{{ $hb->hotel->name }}</div>
                                <small class="text-muted">{{ $hb->check_in }} → {{ $hb->check_out }} • {{ $hb->guests }} guests</small>
                            </div>
                            <span class="badge bg-warning">{{ $hb->status }}</span>
                        </div>
                        <div class="mt-1">Total: <strong>${{ number_format($hb->total_price) }}</strong></div>
                    </div>
                </div>
            @empty <p class="text-muted">No hotel bookings yet.</p> @endforelse
        </div>
    </div>
</div>
@endsection
