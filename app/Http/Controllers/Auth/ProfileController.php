<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user()->load(['bookings.tourPackage', 'hotelBookings.hotel', 'favorites.destination']);
        return view('user.dashboard', compact('user'));
    }

    public function edit()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'bio' => 'nullable|string|max:500',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($data['password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password incorrect.']);
            }
            $user->password = Hash::make($data['password']);
        }

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? $user->phone;
        $user->address = $data['address'] ?? $user->address;
        $user->bio = $data['bio'] ?? $user->bio;
        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function favorites()
    {
        $favorites = Auth::user()->favorites()->with('destination.images')->get();
        return view('user.favorites', compact('favorites'));
    }

    public function toggleFavorite(Request $request, $destinationId)
    {
        $user = Auth::user();
        $fav = Favorite::where('user_id', $user->id)->where('destination_id', $destinationId)->first();

        if ($fav) {
            $fav->delete();
            $msg = 'Removed from favorites.';
        } else {
            Favorite::create(['user_id' => $user->id, 'destination_id' => $destinationId]);
            $msg = 'Added to favorites!';
        }

        return back()->with('success', $msg);
    }
}
