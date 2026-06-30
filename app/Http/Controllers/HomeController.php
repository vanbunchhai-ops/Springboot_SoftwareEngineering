<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Event;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDestinations = Destination::where('featured', true)->with('images')->take(4)->get();
        $popularTours = TourPackage::with('destination')->where('is_active', true)->take(3)->get();
        $upcomingEvents = Event::where('start_date', '>=', now())->orderBy('start_date')->take(3)->get();

        return view('home', compact('featuredDestinations', 'popularTours', 'upcomingEvents'));
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'nullable|string',
            'message' => 'required|string',
        ]);
        \App\Models\ContactMessage::create($data);
        return back()->with('success', 'Thank you! Your message has been received.');
    }
}
