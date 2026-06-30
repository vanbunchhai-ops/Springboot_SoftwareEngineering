<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FiltersByDestination;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    use FiltersByDestination;

    public function index(Request $request)
    {
        [$destinations, $selectedDestination] = $this->destinationFilterContext($request);

        $query = Restaurant::withCount('menuItems')->orderBy('featured', 'desc');

        if ($selectedDestination) {
            $query->where('location', $selectedDestination->location);
        }

        $restaurants = $query->paginate(9)->withQueryString();

        return view('restaurants.index', compact('restaurants', 'destinations', 'selectedDestination'));
    }

    public function show($slug)
    {
        $restaurant = Restaurant::where('slug', $slug)
            ->with(['reviews.user', 'menuItems'])
            ->firstOrFail();
        return view('restaurants.show', compact('restaurant'));
    }
}
