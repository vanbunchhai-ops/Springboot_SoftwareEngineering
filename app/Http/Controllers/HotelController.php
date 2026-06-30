<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FiltersByDestination;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    use FiltersByDestination;

    public function index(Request $request)
    {
        [$destinations, $selectedDestination] = $this->destinationFilterContext($request);

        $query = Hotel::orderBy('featured', 'desc');

        if ($selectedDestination) {
            $query->where('location', $selectedDestination->location);
        }

        $hotels = $query->paginate(9)->withQueryString();

        return view('hotels.index', compact('hotels', 'destinations', 'selectedDestination'));
    }

    public function show($slug)
    {
        $hotel = Hotel::where('slug', $slug)->with('reviews.user')->firstOrFail();
        return view('hotels.show', compact('hotel'));
    }
}
