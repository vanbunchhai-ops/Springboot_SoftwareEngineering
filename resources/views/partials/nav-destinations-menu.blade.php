<li class="tourism-mega-inner">
    <div class="row g-0">
        <div class="col-md-5 mega-intro">
            <div class="mega-intro-badge"><i class="bi bi-stars"></i> Kingdom of Wonder</div>
            <h6>Explore All Destinations</h6>
            <p>Ancient Angkor temples, emerald islands, vibrant cities, and wild highlands — discover Cambodia by region.</p>
            <div class="mega-stat"><i class="bi bi-bank2"></i> 2 UNESCO World Heritage Sites</div>
            <div class="mega-stat"><i class="bi bi-water"></i> 440 km of tropical coastline</div>
            <div class="mega-stat"><i class="bi bi-people"></i> Warm Khmer hospitality</div>
            <a href="{{ route('destinations.index') }}" class="mega-view-all">
                <i class="bi bi-grid me-1"></i>All Destinations
            </a>
        </div>
        <div class="col-md-7 mega-body mega-body--scroll">
            <div class="mega-section-label">Browse by Category</div>

            @foreach($navDestinationsByRegion as $region => $destinations)
                @php $meta = $navRegionMeta[$region] ?? ['label' => $region, 'icon' => 'bi-geo-alt', 'tone' => 'siem', 'summary' => '']; @endphp
                <div class="nav-cat-block">
                    <a href="{{ route('destinations.index', ['region' => $region]) }}" class="nav-cat-header nav-cat-header--link">
                        <span class="mega-region-icon mega-region-icon--{{ $meta['tone'] }}">
                            <i class="bi {{ $meta['icon'] }}"></i>
                        </span>
                        <div>
                            <strong>{{ $meta['label'] }}</strong>
                            @if(!empty($meta['summary']))
                                <small>{{ $meta['summary'] }}</small>
                            @endif
                        </div>
                        <i class="bi bi-chevron-right nav-cat-chevron"></i>
                    </a>
                    <div class="nav-cat-links">
                        @foreach($destinations as $destination)
                            <a href="{{ route('destinations.show', $destination->slug) }}" class="nav-cat-link">
                                {{ $destination->name }}
                                <span>{{ $destination->location }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="mega-footer-links">
                <a href="{{ route('destinations.index') }}">All Destinations</a>
                <a href="{{ route('travel.guide') }}">Travel Guide</a>
                <a href="{{ route('about') }}">About Cambodia</a>
            </div>
        </div>
    </div>
</li>