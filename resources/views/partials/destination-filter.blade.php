@props(['route', 'destinations', 'selectedDestination' => null])

@php
    use App\Support\DestinationRegions;
    $groupedDestinations = DestinationRegions::group($destinations);
    $regionMeta = DestinationRegions::meta();
@endphp

<form method="GET" action="{{ route($route) }}" class="destination-filter mb-4">
    <div class="row align-items-end g-3">
        <div class="col-md-6 col-lg-5">
            <label for="destination-filter" class="form-label small fw-semibold mb-1">
                <i class="bi bi-funnel me-1"></i>Filter by Destination Category
            </label>
            <select name="destination" id="destination-filter" class="form-select" onchange="this.form.submit()">
                <option value="">All Destinations</option>
                @foreach($groupedDestinations as $region => $regionDestinations)
                    @php $label = $regionMeta[$region]['label'] ?? $region; @endphp
                    <optgroup label="{{ $label }}">
                        @foreach($regionDestinations as $destination)
                            <option value="{{ $destination->slug }}" @selected($selectedDestination?->slug === $destination->slug)>
                                {{ $destination->name }} — {{ $destination->location }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        @if($selectedDestination)
            <div class="col-auto">
                <a href="{{ route($route) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg me-1"></i>Clear filter
                </a>
            </div>
        @endif
    </div>
</form>