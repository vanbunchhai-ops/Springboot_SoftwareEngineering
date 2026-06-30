<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Role;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'new_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'destinations' => Destination::count(),
            'hotels' => Hotel::count(),
            'tours' => TourPackage::count(),
            'bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
            'total_revenue' => (int) Booking::sum('total_amount'),
        ];

        $recentBookings = Booking::with('user', 'tourPackage')->latest()->take(8)->get();
        $recentUsers = User::with('role')->latest()->take(6)->get();
        $unreadMessages = ContactMessage::where('is_read', false)->latest()->take(6)->get();
        $pendingBookingsList = Booking::with(['user', 'tourPackage'])->where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'recentUsers', 'unreadMessages', 'pendingBookingsList'));
    }

    public function markMessageRead($id)
    {
        $msg = ContactMessage::findOrFail($id);
        $msg->is_read = true;
        $msg->save();

        return back()->with('success', 'Message marked as read.');
    }

    public function management()
    {
        // Overview stats for the Management Overview page
        $overviewStats = [
            'destinations' => Destination::count(),
            'hotels' => Hotel::count(),
            'restaurants' => Restaurant::count(),
            'tours' => TourPackage::count(),
            'bookings' => Booking::count(),
            'users' => User::count(),
        ];

        // Small recent lists for overview cards
        $destinations = Destination::latest()->take(5)->get();
        $hotels = Hotel::latest()->take(5)->get();
        $restaurants = Restaurant::latest()->take(5)->get();
        $tours = TourPackage::latest()->take(5)->get();
        $bookings = Booking::with(['user', 'tourPackage'])->latest()->take(5)->get();
        $users = User::with('role')->latest()->take(5)->get();
        $roles = Role::all();

        return view('admin.management', compact('overviewStats', 'destinations', 'hotels', 'restaurants', 'tours', 'bookings', 'users', 'roles'));
    }

    // Separate pages for better organization
    public function destinationsIndex()
    {
        $destinations = Destination::latest()->paginate(12);
        return view('admin.destinations.index', compact('destinations'));
    }

    public function hotelsIndex()
    {
        $hotels = Hotel::latest()->paginate(12);
        return view('admin.hotels.index', compact('hotels'));
    }

    public function restaurantsIndex()
    {
        $restaurants = Restaurant::latest()->paginate(12);
        return view('admin.restaurants.index', compact('restaurants'));
    }

    public function toursIndex()
    {
        $tours = TourPackage::with('destination')->latest()->paginate(12);
        return view('admin.tours.index', compact('tours'));
    }

    public function bookingsIndex()
    {
        $bookings = Booking::with(['user', 'tourPackage'])->latest()->paginate(12);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function usersIndex()
    {
        $users = User::with('role')->latest()->paginate(12);
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }

    // Destroy methods
    public function destroyDestination($id)
    {
        Destination::destroy($id);
        return back()->with('success', 'Destination deleted.');
    }

    public function destroyHotel($id)
    {
        Hotel::destroy($id);
        return back()->with('success', 'Hotel deleted.');
    }

    public function destroyRestaurant($id)
    {
        Restaurant::destroy($id);
        return back()->with('success', 'Restaurant deleted.');
    }

    public function destroyTour($id)
    {
        TourPackage::destroy($id);
        return back()->with('success', 'Tour package deleted.');
    }

    public function destroyBooking($id)
    {
        Booking::destroy($id);
        return back()->with('success', 'Booking deleted.');
    }

    public function destroyUser($id)
    {
        User::destroy($id);
        return back()->with('success', 'User deleted.');
    }

    // Simple CRUD handlers (demo for thesis admin module)
    public function storeDestination(Request $request)
    {
        $d = Destination::create($request->validate([
            'name' => 'required', 'slug' => 'required|unique:destinations,slug',
            'description' => 'required', 'location' => 'required',
        ]) + ['featured' => $request->boolean('featured')]);
        return back()->with('success', 'Destination added: '.$d->name);
    }

    public function storeHotel(Request $request)
    {
        Hotel::create($request->validate(['name'=>'required','slug'=>'required|unique:hotels,slug','location'=>'required','description'=>'required','price_per_night'=>'required|numeric']));
        return back()->with('success', 'Hotel added.');
    }

    public function storeRestaurant(Request $request)
    {
        Restaurant::create($request->validate(['name'=>'required','slug'=>'required|unique:restaurants,slug','location'=>'required']));
        return back()->with('success', 'Restaurant added.');
    }

    public function storeTour(Request $request)
    {
        TourPackage::create($request->validate([
            'name' => 'required', 'slug' => 'required|unique:tour_packages,slug',
            'description' => 'required', 'price' => 'required|numeric',
        ]));
        return back()->with('success', 'Tour package added.');
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $b = Booking::findOrFail($id);
        $b->update(['status' => $request->status]);
        return back()->with('success', 'Booking status updated.');
    }

    public function updateUserRole(Request $request, $id)
    {
        $u = User::findOrFail($id);
        $u->role_id = $request->role_id;
        $u->save();
        return back()->with('success', 'User role updated.');
    }

    /**
     * Reports & Analytics (Insights section)
     * Provides real data for beautiful reports page.
     */
    public function reports()
    {
        // Core Stats
        $totalBookings = Booking::count();
        $totalRevenue = Booking::sum('total_amount');
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        // Status breakdown for visualization
        $statusBreakdown = [
            'pending'   => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        // Recent 30-day activity
        $recentBookings = Booking::where('created_at', '>=', now()->subDays(30))->count();
        $recentRevenue  = Booking::where('created_at', '>=', now()->subDays(30))->sum('total_amount');

        // Top 5 Tours by bookings
        $topTours = TourPackage::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Top 5 Destinations (based on tour packages)
        $topDestinations = Destination::withCount('tourPackages')
            ->orderBy('tour_packages_count', 'desc')
            ->take(5)
            ->get();

        // Last 6 months data (for bar chart / table)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count   = Booking::whereYear('created_at', $month->year)
                              ->whereMonth('created_at', $month->month)
                              ->count();
            $revenue = Booking::whereYear('created_at', $month->year)
                              ->whereMonth('created_at', $month->month)
                              ->sum('total_amount');

            $monthlyData[] = [
                'month'   => $month->format('M Y'),
                'count'   => $count,
                'revenue' => $revenue,
            ];
        }

        // User statistics
        $totalUsers = User::count();
        $newUsers30 = User::where('created_at', '>=', now()->subDays(30))->count();

        return view('admin.reports', compact(
            'totalBookings', 'totalRevenue', 'pendingBookings', 'confirmedBookings',
            'statusBreakdown', 'recentBookings', 'recentRevenue',
            'topTours', 'topDestinations', 'monthlyData',
            'totalUsers', 'newUsers30'
        ));
    }

    /**
     * Admin Profile Management (inside admin dashboard)
     */
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'bio' => 'nullable|string|max:1000',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($data['password'])) {
            if (!\Illuminate\Support\Facades\Hash::check($data['current_password'] ?? '', $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->password = \Illuminate\Support\Facades\Hash::make($data['password']);
        }

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? $user->phone;
        $user->address = $data['address'] ?? $user->address;
        $user->bio = $data['bio'] ?? $user->bio;
        $user->save();

        return back()->with('success', 'Admin profile updated successfully.');
    }
}
