@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="page-header">
    <div class="container"><h1>My Profile</h1></div>
</div>

<div class="container pb-5" style="max-width:720px">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="beautiful-card card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('user.profile.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input name="name" value="{{ $user->name }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input value="{{ $user->email }}" class="form-control" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input name="phone" value="{{ $user->phone }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <input name="address" value="{{ $user->address }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">About Me</label>
                        <textarea name="bio" class="form-control" rows="3">{{ $user->bio }}</textarea>
                    </div>
                </div>

                <hr>
                <h6 class="mb-3">Change Password</h6>
                <div class="row g-3">
                    <div class="col-md-4"><input type="password" name="current_password" class="form-control" placeholder="Current password"></div>
                    <div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="New password"></div>
                    <div class="col-md-4"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm"></div>
                </div>

                <button class="btn btn-gold mt-4">Save Profile Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
