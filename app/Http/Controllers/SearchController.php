<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Hotel;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q', '');

        $destinations = Destination::where('name', 'like', "%{$q}%")
            ->orWhere('location', 'like', "%{$q}%")
            ->with('images')->take(6)->get();

        $hotels = Hotel::where('name', 'like', "%{$q}%")
            ->orWhere('location', 'like', "%{$q}%")->take(6)->get();

        $tours = TourPackage::where('name', 'like', "%{$q}%")->take(5)->get();

        return view('search', compact('q', 'destinations', 'hotels', 'tours'));
    }
}
