@props([
    'route',
    'section' => 'tours',
    'icon' => 'bi-geo-alt',
])

@php
    $sectionCopy = [
        'tours' => [
            'badge' => 'Guided Adventures',
            'title' => 'Tour Packages by Destination',
            'text' => 'Sunrise temple tours, island escapes, cultural immersions — pick a region and find your perfect journey.',
            'all' => 'All Tour Packages',
            'footer' => 'Browse Tours',
        ],
        'stay' => [
            'badge' => 'Places to Stay',
            'title' => 'Hotels & Stays by Destination',
            'text' => 'From luxury riverside resorts to boutique beach lodges — find accommodation in every corner of Cambodia.',
            'all' => 'All Hotels & Stays',
            'footer' => 'Browse Stays',
        ],
        'dining' => [
            'badge' => 'Local Flavours',
            'title' => 'Dining by Destination',
            'text' => 'Street food, fine Khmer dining, fresh seafood — discover the best places to eat in each region.',
            'all' => 'All Restaurants',
            'footer' => 'Browse Dining',
        ],
    ];
    $copy = $sectionCopy[$section] ?? $sectionCopy['tours'];
@endphp

<li class="tourism-mega-inner">
    <div class="row g-0">
        <div class="col-md-5 mega-intro">
            <div class="mega-intro-badge"><i class="bi {{ $icon }}"></i> {{ $copy['badge'] }}</div>
            <h6>{{ $copy['title'] }}</h6>
            <p>{{ $copy['text'] }}</p>
            <a href="{{ route($route) }}" class="mega-view-all">
                <i class="bi bi-grid me-1"></i>{{ $copy['all'] }}
            </a>
        </div>
        <div class="col-md-7 mega-body mega-body--scroll">
            <div class="mega-section-label">Browse by Category</div>

            @foreach($navDestinationsByRegion as $region => $destinations)
                @php $meta = $navRegionMeta[$region] ?? ['label' => $region, 'icon' => 'bi-geo-alt', 'tone' => 'siem', 'summary' => '']; @endphp
                <div class="nav-cat-block">
                    <div class="nav-cat-header">
                        <span class="mega-region-icon mega-region-icon--{{ $meta['tone'] }}">
                            <i class="bi {{ $meta['icon'] }}"></i>
                        </span>
                        <div class="nav-cat-header-text">
                            <strong>{{ $meta['label'] }}</strong>
                            @if(!empty($meta['summary']))
                                <small>{{ $meta['summary'] }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="nav-cat-links">
                        @foreach($destinations as $destination)
                            <a href="{{ route($route, ['destination' => $destination->slug]) }}" class="nav-cat-link">
                                {{ $destination->name }}
                                <span>{{ $destination->location }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="mega-footer-links">
                <a href="{{ route($route) }}">{{ $copy['footer'] }}</a>
                <a href="{{ route('destinations.index') }}">All Destinations</a>
            </div>
        </div>
    </div>
</li>