@extends('layouts.app')

@section('title', 'Destinations')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h1>Discover Cambodia</h1>
                <p class="mb-0">Iconic temples, pristine beaches, vibrant cities &amp; hidden natural gems</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-light btn-sm mt-2 mt-md-0">← Back to Home</a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <!-- Filters -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <form class="row g-2" method="GET">
            <div class="col-auto">
                <select name="region" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($regionMeta as $key => $meta)
                        <option value="{{ $key }}" {{ request('region') == $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search destinations..." class="form-control form-control-sm" style="width:230px">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Apply Filters</button>
                <a href="{{ route('destinations.index') }}" class="btn btn-sm btn-link px-2">Reset</a>
            </div>
        </form>
        <div class="text-muted small align-self-center">{{ $destinations->total() }} destinations</div>
    </div>

    <!-- Beautiful Destination Cards -->
    <div class="row g-4">
        @forelse($destinations as $d)
            <div class="col-sm-6 col-lg-4">
                <div class="beautiful-card card h-100 border-0">
                    <div class="position-relative">
                        <img src="{{ $d->images->first()?->image_path ?? 'https://picsum.photos/id/1016/600/340' }}" class="card-img-top" style="height:225px;object-fit:cover">
                        @if($d->featured)
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-warning text-dark px-3 py-1 shadow-sm">Featured</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <h5 class="mb-1">{{ $d->name }}</h5>
                                <span class="badge bg-success-subtle text-success">{{ $d->location }}</span>
                                @if($d->region)<span class="badge bg-light text-muted">{{ $d->region }}</span>@endif
                            </div>
                            <div class="text-end">
                                <div class="text-warning">★ {{ $d->rating_avg ?: '4.8' }}</div>
                                <small class="text-muted">${{ number_format($d->entry_fee) }}</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">{{ Str::limit($d->description, 118) }}</p>

                        <div class="d-flex align-items-center justify-content-between">
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $d->best_time_to_visit ?? 'All year' }}</small>
                            <a href="{{ route('destinations.show', $d->slug) }}" class="btn btn-sm btn-primary">Explore &amp; Reviews</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light text-center py-4">No destinations found. Try different filters.</div></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $destinations->links() }}</div>

    <!-- Why these destinations section -->
    <div class="mt-5 pt-4 border-top">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <i class="bi bi-temple fs-1" style="color:#d4af37"></i>
                <h6 class="mt-2">Ancient Khmer Heritage</h6>
                <p class="small text-muted mb-0">Step inside the largest religious monument on Earth and dozens of other incredible temple complexes.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-water fs-1 text-primary"></i>
                <h6 class="mt-2">Tropical Islands &amp; Beaches</h6>
                <p class="small text-muted mb-0">Over 200 islands with powdery white sand, turquoise water, and incredible marine life.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-people fs-1 text-success"></i>
                <h6 class="mt-2">Living Culture &amp; Warmth</h6>
                <p class="small text-muted mb-0">Meet incredibly hospitable people, enjoy world-renowned cuisine, and participate in rich festivals.</p>
            </div>
        </div>
    </div>
</div>
@endsection
