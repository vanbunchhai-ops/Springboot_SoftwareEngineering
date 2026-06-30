@extends('layouts.admin')
@section('title', 'Manage Destinations')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-geo-alt me-2"></i>Destinations</h2>
        <p>Curate Cambodia's temples, beaches, cities, and hidden gems for travelers.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Manage Destinations</h2>
            <p class="text-muted mb-0">Add, view and remove tourist attractions</p>
        </div>
        <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm">← Back to Overview</a>
    </div>

    <div class="row g-4">
        <!-- Create Form -->
        <div class="col-lg-4">
            <div class="admin-card card">
                <div class="card-header card-header-accent--blue">
                    <strong>Add New Destination</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.destinations.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Slug (URL)</label>
                            <input type="text" name="slug" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="featured" id="featured">
                            <label class="form-check-label small" for="featured">Featured Destination</label>
                        </div>
                        <button type="submit" class="btn btn-accent-blue w-100">Add Destination</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- List Table -->
        <div class="col-lg-8">
            <div class="admin-card card">
                <div class="card-header d-flex justify-content-between card-header-accent--teal">
                    <strong>All Destinations</strong>
                    <span class="badge bg-light text-dark">{{ $destinations->total() ?? count($destinations) }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Entry Fee</th>
                                    <th>Featured</th>
                                    <th class="admin-action-cell">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($destinations as $d)
                                <tr>
                                    <td><strong>{{ $d->name }}</strong><br><small class="text-muted">{{ $d->slug }}</small></td>
                                    <td>{{ $d->location }}</td>
                                    <td>${{ number_format($d->entry_fee) }}</td>
                                    <td>
                                        @if($d->featured)
                                            <span class="badge bg-warning text-dark">Yes</span>
                                        @else
                                            <span class="badge bg-light">No</span>
                                        @endif
                                    </td>
                                    <td class="admin-action-cell">
                                        <form method="POST" action="{{ route('admin.destinations.destroy', $d->id) }}" class="d-inline"
                                              data-confirm
                                              data-confirm-title="Delete Destination"
                                              data-confirm-message="Permanently remove &quot;{{ $d->name }}&quot;? This cannot be undone."
                                              data-confirm-type="danger"
                                              data-confirm-btn="Yes, Delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger btn-delete-center"><i class="bi bi-trash3"></i> Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No destinations yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection