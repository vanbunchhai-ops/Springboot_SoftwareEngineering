@extends('layouts.admin')
@section('title', 'My Profile')

@section('content')
    <div class="tourism-page-strip">
        <h2><i class="bi bi-person-gear me-2"></i>Admin Profile</h2>
        <p>Your account settings for the Kingdom of Wonder tourism platform.</p>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="admin-page-title mb-1">My Admin Profile</h2>
            <p class="text-muted mb-0">Manage your account details and password</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <div class="row g-4">
        <!-- Profile Info Card -->
        <div class="col-lg-7">
            <div class="admin-card card">
                <div class="card-header card-header-accent--blue">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                                <div class="form-text text-muted">Email cannot be changed here.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" value="{{ $user->phone }}" class="form-control" placeholder="+855 XX XXX XXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" value="{{ $user->address }}" class="form-control" placeholder="Phnom Penh, Cambodia">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Bio / Description</label>
                                <textarea name="bio" class="form-control" rows="3" placeholder="Short description about yourself...">{{ $user->bio }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3">Change Password</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" placeholder="Leave blank if not changing">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-accent-green px-4">
                                <i class="bi bi-check2-circle me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Info Sidebar -->
        <div class="col-lg-5">
            <div class="admin-card card mb-4">
                <div class="card-header card-header-accent">
                    <h6 class="mb-0">Account Summary</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="user-avatar me-3" style="width:60px;height:60px;font-size:1.5rem">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold fs-5">{{ $user->name }}</div>
                            <div class="text-muted">{{ $user->email }}</div>
                            <span class="badge bg-warning text-dark mt-1">Administrator</span>
                        </div>
                    </div>

                    <div class="small text-muted">
                        <div><strong>Member since:</strong> {{ $user->created_at->format('F Y') }}</div>
                        <div><strong>Last updated:</strong> {{ $user->updated_at->diffForHumans() }}</div>
                    </div>
                </div>
            </div>

            <div class="admin-card card">
                <div class="card-body">
                    <h6 class="mb-3">Quick Links</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-accent-blue btn-sm text-start">
                            <i class="bi bi-speedometer2 me-2"></i> Back to Dashboard
                        </a>
                        <a href="{{ route('admin.management') }}" class="btn btn-accent-teal btn-sm text-start">
                            <i class="bi bi-grid-1x2 me-2"></i> Management Console
                        </a>
                        <a href="{{ route('admin.reports') }}" class="btn btn-multi btn-sm text-start">
                            <i class="bi bi-bar-chart me-2"></i> View Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
