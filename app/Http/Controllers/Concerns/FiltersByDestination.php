<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Destination;
use Illuminate\Http\Request;

trait FiltersByDestination
{
    protected function destinationFilterContext(Request $request): array
    {
        $destinations = Destination::orderBy('name')->get(['id', 'name', 'slug', 'location', 'region']);
        $selectedDestination = null;

        if ($slug = $request->query('destination')) {
            $selectedDestination = Destination::where('slug', $slug)->first();
        }

        return [$destinations, $selectedDestination];
    }
}