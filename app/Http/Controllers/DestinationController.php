<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Support\DestinationRegions;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('images')->orderBy('featured', 'desc');

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->q.'%');
        }

        $destinations = $query->paginate(12)->withQueryString();
        $regionMeta = DestinationRegions::meta();

        return view('destinations.index', compact('destinations', 'regionMeta'));
    }

    public function show($slug)
    {
        $dest = Destination::where('slug', $slug)->with(['images', 'reviews.user', 'tourPackages'])->firstOrFail();
        $related = Destination::where('id', '!=', $dest->id)->inRandomOrder()->take(3)->get();

        return view('destinations.show', compact('dest', 'related'));
    }
}
