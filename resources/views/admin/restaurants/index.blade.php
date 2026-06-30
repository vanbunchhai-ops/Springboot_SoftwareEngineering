@extends('layouts.admin')
@section('title', 'Manage Restaurants')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-cup-straw me-2"></i>Restaurants &amp; Dining</h2>
        <p>Showcase Khmer cuisine, street food spots, and fine dining across Cambodia.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="admin-page-title mb-1">Manage Restaurants</h2>
        <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm">← Overview</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="admin-card card">
                <div class="card-header card-header-accent--orange"><strong>Add Restaurant</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.restaurants.store') }}">
                        @csrf
                        <input type="text" name="name" class="form-control mb-3" placeholder="Restaurant Name" required>
                        <input type="text" name="slug" class="form-control mb-3" placeholder="Slug" required>
                        <input type="text" name="location" class="form-control mb-3" placeholder="Location" required>
                        <button class="btn btn-accent-orange w-100">Add Restaurant</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="admin-card card">
                <div class="card-header card-header-accent--red"><strong>All Restaurants</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Name</th><th>Location</th><th class="admin-action-cell">Action</th></tr></thead>
                        <tbody>
                            @forelse($restaurants as $r)
                            <tr>
                                <td><strong>{{ $r->name }}</strong></td>
                                <td>{{ $r->location }}</td>
                                <td class="admin-action-cell">
                                    <form method="POST" action="{{ route('admin.restaurants.destroy', $r->id) }}" class="d-inline"
                                          data-confirm
                                          data-confirm-title="Delete Restaurant"
                                          data-confirm-message="Permanently remove &quot;{{ $r->name }}&quot;? This cannot be undone."
                                          data-confirm-type="danger"
                                          data-confirm-btn="Yes, Delete">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-delete-center"><i class="bi bi-trash3"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty <tr><td colspan="3" class="text-center py-4">No restaurants.</td></tr> @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection