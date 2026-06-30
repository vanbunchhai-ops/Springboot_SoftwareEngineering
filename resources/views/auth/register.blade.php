@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
<div class="container py-5" style="max-width:480px">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="mb-3 text-center">Join Cambodia Tourism</h3>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone (optional)</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Create Account</button>
            </form>

            <div class="text-center mt-3">
                <small>Already have an account? <a href="{{ route('login') }}">Login</a></small><br>
                <small class="text-muted">Admin demo: admin@cambodiatourism.test / admin123</small>
            </div>
        </div>
    </div>
</div>
@endsection
