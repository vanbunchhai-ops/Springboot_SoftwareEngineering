<?php

namespace App\View\Composers;

use App\Models\Destination;
use App\Support\DestinationRegions;
use Illuminate\View\View;

class NavigationComposer
{
    public function compose(View $view): void
    {
        $destinations = Destination::orderBy('name')->get(['id', 'name', 'slug', 'location', 'region']);

        $view->with([
            'navDestinations' => $destinations,
            'navDestinationsByRegion' => DestinationRegions::group($destinations),
            'navRegionMeta' => DestinationRegions::meta(),
        ]);
    }
}