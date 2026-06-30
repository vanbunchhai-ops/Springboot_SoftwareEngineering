@extends('layouts.admin')
@section('title', 'Manage Bookings')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-journal-check me-2"></i>Traveler Bookings</h2>
        <p>Manage reservations and confirmations for tours, hotels, and experiences.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Manage Bookings</h2>
            <p class="text-muted">View and update booking statuses</p>
        </div>
        <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm">← Overview</a>
    </div>

    <div class="admin-card card">
        <div class="card-header card-header-accent--green"><strong>All Bookings</strong></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Tour</th>
                            <th>Date</th>
                            <th>Guests</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="admin-action-cell">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $b)
                        <tr>
                            <td>{{ $b->user->name ?? 'N/A' }}</td>
                            <td>{{ $b->tourPackage->name ?? 'N/A' }}</td>
                            <td>{{ $b->booking_date }}</td>
                            <td>{{ $b->num_people }}</td>
                            <td>${{ number_format($b->total_amount) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.bookings.status', $b->id) }}" class="d-inline">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm"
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
                            <td class="admin-action-cell">
                                <form method="POST" action="{{ route('admin.bookings.destroy', $b->id) }}" class="d-inline"
                                      data-confirm
                                      data-confirm-title="Delete Booking"
                                      data-confirm-message="Permanently delete this booking for {{ $b->user->name ?? 'guest' }}? This cannot be undone."
                                      data-confirm-type="danger"
                                      data-confirm-btn="Yes, Delete">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-delete-center"><i class="bi bi-trash3"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4">No bookings found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection