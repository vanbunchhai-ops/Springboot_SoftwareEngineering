<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FiltersByDestination;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class TourPackageController extends Controller
{
    use FiltersByDestination;

    public function index(Request $request)
    {
        [$destinations, $selectedDestination] = $this->destinationFilterContext($request);

        $query = TourPackage::with('destination')->where('is_active', true);

        if ($selectedDestination) {
            $query->where('destination_id', $selectedDestination->id);
        }

        $tours = $query->paginate(9)->withQueryString();

        return view('tours.index', compact('tours', 'destinations', 'selectedDestination'));
    }

    public function show($slug)
    {
        $tour = TourPackage::where('slug', $slug)->with('destination', 'reviews.user')->firstOrFail();
        return view('tours.show', compact('tour'));
    }
}
