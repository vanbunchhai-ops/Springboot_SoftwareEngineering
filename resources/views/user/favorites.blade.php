@extends('layouts.app')
@section('title', 'My Favorites')
@section('content')
<div class="page-header">
    <div class="container"><h1>My Saved Destinations</h1></div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        @forelse($favorites as $f)
            <div class="col-md-4">
                <div class="beautiful-card card">
                    <img src="{{ $f->destination->images->first()?->image_path ?? 'https://picsum.photos/300/160' }}" class="card-img-top" style="height:160px;object-fit:cover">
                    <div class="card-body">
                        <a href="{{ route('destinations.show', $f->destination->slug) }}" class="fw-semibold text-dark">{{ $f->destination->name }}</a>
                        <div class="text-muted small">{{ $f->destination->location }}</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light text-center py-5">You haven’t saved any destinations yet.<br><a href="{{ route('destinations.index') }}">Start exploring beautiful places →</a></div>
            </div>
        @endforelse
    </div>
</div>
@endsection
