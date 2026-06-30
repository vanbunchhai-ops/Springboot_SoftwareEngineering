@extends('layouts.admin')
@section('title', 'Manage Tour Packages')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-airplane me-2"></i>Tour Packages</h2>
        <p>Create guided adventures — Angkor sunrise tours, Mekong cruises, and cultural experiences.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="admin-page-title mb-1">Manage Tour Packages</h2>
        <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm">← Overview</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="admin-card card">
                <div class="card-header card-header-accent--teal"><strong>Add Tour Package</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.tours.store') }}">
                        @csrf
                        <input type="text" name="name" class="form-control mb-2" placeholder="Tour Name" required>
                        <input type="text" name="slug" class="form-control mb-2" placeholder="Slug" required>
                        <textarea name="description" class="form-control mb-2" placeholder="Description" rows="2" required></textarea>
                        <div class="row">
                            <div class="col"><input type="number" name="price" class="form-control mb-2" placeholder="Price" required></div>
                            <div class="col"><input type="number" name="duration_days" class="form-control mb-2" placeholder="Days" value="1"></div>
                        </div>
                        <button class="btn btn-accent-teal w-100">Add Tour Package</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="admin-card card">
                <div class="card-header card-header-accent--green"><strong>All Tour Packages</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Name</th><th>Price</th><th>Duration</th><th class="admin-action-cell">Action</th></tr></thead>
                        <tbody>
                            @forelse($tours as $t)
                            <tr>
                                <td><strong>{{ $t->name }}</strong></td>
                                <td>${{ number_format($t->price) }}</td>
                                <td>{{ $t->duration_days }} days</td>
                                <td class="admin-action-cell">
                                    <form method="POST" action="{{ route('admin.tours.destroy', $t->id) }}" class="d-inline"
                                          data-confirm
                                          data-confirm-title="Delete Tour Package"
                                          data-confirm-message="Permanently remove &quot;{{ $t->name }}&quot;? This cannot be undone."
                                          data-confirm-type="danger"
                                          data-confirm-btn="Yes, Delete">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-delete-center"><i class="bi bi-trash3"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty <tr><td colspan="4" class="text-center py-4">No tours.</td></tr> @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection