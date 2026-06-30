@extends('layouts.admin')
@section('title', 'Manage Users')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-people me-2"></i>Travelers &amp; Team</h2>
        <p>Manage registered travelers, admins, and platform access roles.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Manage Users &amp; Roles</h2>
            <p class="text-muted">Control user access</p>
        </div>
        <a href="{{ route('admin.management') }}" class="btn btn-outline-secondary btn-sm">← Overview</a>
    </div>

    <div class="admin-card card">
        <div class="card-header card-header-accent--purple"><strong>Registered Users</strong></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="admin-action-cell">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong></td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="d-inline">
                                    @csrf
                                    <select name="role_id" class="form-select form-select-sm"
                                            data-confirm-change
                                            data-confirm-title="Change User Role"
                                            data-confirm-message="Assign role &quot;{value}&quot; to {{ $u->name }}?"
                                            data-confirm-type="warning"
                                            data-confirm-btn="Yes, Change Role">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ $u->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="admin-action-cell">
                                <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="d-inline"
                                      data-confirm
                                      data-confirm-title="Delete User"
                                      data-confirm-message="Permanently delete user &quot;{{ $u->name }}&quot;? All their data may be affected."
                                      data-confirm-type="danger"
                                      data-confirm-btn="Yes, Delete">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-delete-center"><i class="bi bi-trash3"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4">No users.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection