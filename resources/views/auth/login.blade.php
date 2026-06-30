@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container py-5" style="max-width:460px">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="mb-3 text-center">Welcome Back</h3>
            <p class="text-center text-muted">Sign in to manage bookings and favorites</p>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="text-center mt-3">
                <small>Don't have an account? <a href="{{ route('register') }}">Register here</a></small>
            </div>

            <div class="mt-4 p-3 rounded-3" style="background:rgba(212,175,55,0.08);border:1px solid rgba(212,175,55,0.2)">
                <div class="small fw-semibold mb-2 text-center">Demo accounts</div>
                <div class="small text-muted">
                    <div><strong>Admin:</strong> admin@cambodiatourism.test / admin123</div>
                    <div class="mt-1"><strong>Visitor:</strong> visitor@example.com / password123</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
