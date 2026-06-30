@extends('layouts.app')
@section('title', 'Events & Festivals')
@section('content')
<div class="page-header">
    <div class="container">
        <h1>Events &amp; Festivals</h1>
        <p class="mb-0">Experience the vibrant culture and traditions of Cambodia</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        @forelse($events as $e)
            <div class="col-md-6 col-lg-4">
                <div class="beautiful-card card h-100 border-0">
                    @if($e->image_path)
                        <img src="{{ $e->image_path }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $e->title }}">
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="mb-1">{{ $e->title }}</h5>
                            @if($e->featured)
                                <span class="badge bg-warning text-dark">Featured</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-danger-subtle text-danger">{{ $e->category }}</span>
                        </div>
                        <p class="small text-muted mb-1">
                            <i class="bi bi-calendar3 me-1"></i> {{ $e->start_date->format('F j, Y') }}
                            @if($e->end_date)
                                – {{ $e->end_date->format('F j, Y') }}
                            @endif
                        </p>
                        <p class="small text-muted mb-3">{{ $e->location }}</p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success">
                                @if($e->price > 0)
                                    ${{ number_format($e->price, 2) }}
                                @else
                                    Free
                                @endif
                            </span>
                            <a href="{{ route('events.show', $e->slug) }}" class="btn btn-sm btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light text-center py-5">No upcoming events at the moment. Check back soon!</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
