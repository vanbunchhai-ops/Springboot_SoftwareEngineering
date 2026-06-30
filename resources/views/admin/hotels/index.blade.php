@extends('layouts.admin')
@section('title', 'Manage Hotels')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-building me-2"></i>Hotels &amp; Stays</h2>
        <p>Manage accommodations from Siem Reap guesthouses to Phnom Penh luxury hotels.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Manage Hotels</h2>
            <p class="text-muted mb-0">Add and manage accommodation properties</p>
        </div>
        <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm">← Back to Overview</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="admin-card card">
                <div class="card-header card-header-accent--red"><strong>Add New Hotel</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.hotels.store') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Hotel Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="slug" class="form-control" placeholder="Slug" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="location" class="form-control" placeholder="Location (e.g. Siem Reap)" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <input type="number" name="price_per_night" class="form-control" placeholder="Price/night" required>
                            </div>
                            <div class="col-6 mb-3">
                                <input type="number" name="stars" class="form-control" placeholder="Stars (1-5)" min="1" max="5" value="3">
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="description" class="form-control" placeholder="Short description" rows="2" required></textarea>
                        </div>
                        <button class="btn btn-accent-red w-100">Add Hotel</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="admin-card card">
                <div class="card-header card-header-accent--blue"><strong>All Hotels</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Location</th>
                                <th>Price/Night</th>
                                <th>Stars</th>
                                <th class="admin-action-cell">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hotels as $h)
                            <tr>
                                <td><strong>{{ $h->name }}</strong></td>
                                <td>{{ $h->location }}</td>
                                <td>${{ number_format($h->price_per_night) }}</td>
                                <td>{{ str_repeat('★', $h->stars) }}</td>
                                <td class="admin-action-cell">
                                    <form method="POST" action="{{ route('admin.hotels.destroy', $h->id) }}" class="d-inline"
                                          data-confirm
                                          data-confirm-title="Delete Hotel"
                                          data-confirm-message="Permanently remove &quot;{{ $h->name }}&quot;? This cannot be undone."
                                          data-confirm-type="danger"
                                          data-confirm-btn="Yes, Delete">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-delete-center"><i class="bi bi-trash3"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No hotels added yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection