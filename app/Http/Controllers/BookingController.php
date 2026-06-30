<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\HotelBooking;
use App\Models\Payment;
use App\Models\TourPackage;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function myBookings()
    {
        $bookings = Auth::user()->bookings()->with('tourPackage.destination')->latest()->get();
        $hotelBookings = Auth::user()->hotelBookings()->with('hotel')->latest()->get();
        return view('user.bookings', compact('bookings', 'hotelBookings'));
    }

    public function bookTour(Request $request, $slug)
    {
        $tour = TourPackage::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'num_people' => 'required|integer|min:1|max:'.$tour->max_people,
            'booking_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $total = $tour->price * $validated['num_people'];

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'tour_package_id' => $tour->id,
            'booking_date' => $validated['booking_date'],
            'num_people' => $validated['num_people'],
            'total_amount' => $total,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Optional immediate fake payment record
        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'amount' => $total,
            'method' => 'cash',
            'status' => 'pending',
            'transaction_id' => 'BK-' . Str::upper(Str::random(6)),
        ]);

        return redirect()->route('user.bookings')->with('success', 'Tour booking placed! Pay on arrival or contact us.');
    }

    public function bookHotel(Request $request, $slug)
    {
        $hotel = Hotel::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $nights = (new \DateTime($validated['check_in']))->diff(new \DateTime($validated['check_out']))->days;
        $total = $hotel->price_per_night * max(1, $nights);

        HotelBooking::create([
            'user_id' => Auth::id(),
            'hotel_id' => $hotel->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'total_price' => $total,
            'status' => 'pending',
            'special_requests' => $validated['special_requests'] ?? null,
        ]);

        return redirect()->route('user.bookings')->with('success', "Hotel reservation request sent. Total est. \${$total} for {$nights} nights.");
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'reviewable_type' => 'required|string',
            'reviewable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:800',
        ]);

        // Map string to model class
        $map = [
            'destination' => Destination::class,
            'hotel' => Hotel::class,
            'tour' => TourPackage::class,
            'restaurant' => \App\Models\Restaurant::class,
        ];

        $type = $map[$validated['reviewable_type']] ?? Destination::class;

        Review::create([
            'user_id' => Auth::id(),
            'reviewable_type' => $type,
            'reviewable_id' => $validated['reviewable_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Thank you! Your review was submitted.');
    }
}
