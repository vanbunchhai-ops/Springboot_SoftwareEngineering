<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TourPackageController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/developer/api', [\App\Http\Controllers\ApiBridgeController::class, 'index'])->name('developer.api');
Route::get('/travel-guide', fn() => view('travel-guide'))->name('travel.guide');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit'); // handled in HomeController stub

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');

// Tour Packages
Route::get('/tours', [TourPackageController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourPackageController::class, 'show'])->name('tours.show');

// Hotels
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{slug}', [HotelController::class, 'show'])->name('hotels.show');

// Restaurants
Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/restaurants/{slug}', [RestaurantController::class, 'show'])->name('restaurants.show');

// Events
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Authentication (Custom)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated User routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('user.profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('user.profile.update');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('user.bookings');
    Route::get('/favorites', [ProfileController::class, 'favorites'])->name('user.favorites');

    // Booking actions
    Route::post('/book/tour/{slug}', [BookingController::class, 'bookTour'])->name('book.tour');
    Route::post('/book/hotel/{slug}', [BookingController::class, 'bookHotel'])->name('book.hotel');

    // Reviews
    Route::post('/reviews', [BookingController::class, 'storeReview'])->name('reviews.store');

    // Favorites toggle
    Route::post('/favorites/{destination}', [ProfileController::class, 'toggleFavorite'])->name('favorites.toggle');
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/management', [AdminController::class, 'management'])->name('admin.management');

    // Separate dedicated management pages (divided as requested)
    Route::get('/destinations', [AdminController::class, 'destinationsIndex'])->name('admin.destinations');
    Route::get('/hotels', [AdminController::class, 'hotelsIndex'])->name('admin.hotels');
    Route::get('/restaurants', [AdminController::class, 'restaurantsIndex'])->name('admin.restaurants');
    Route::get('/tours', [AdminController::class, 'toursIndex'])->name('admin.tours');
    Route::get('/bookings', [AdminController::class, 'bookingsIndex'])->name('admin.bookings');
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('admin.users');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

    // Basic resource actions for management (simple POST handlers in one controller for demo)
    Route::post('/destinations', [AdminController::class, 'storeDestination'])->name('admin.destinations.store');
    Route::delete('/destinations/{id}', [AdminController::class, 'destroyDestination'])->name('admin.destinations.destroy');

    Route::post('/hotels', [AdminController::class, 'storeHotel'])->name('admin.hotels.store');
    Route::delete('/hotels/{id}', [AdminController::class, 'destroyHotel'])->name('admin.hotels.destroy');

    Route::post('/restaurants', [AdminController::class, 'storeRestaurant'])->name('admin.restaurants.store');
    Route::delete('/restaurants/{id}', [AdminController::class, 'destroyRestaurant'])->name('admin.restaurants.destroy');

    Route::post('/tours', [AdminController::class, 'storeTour'])->name('admin.tours.store');
    Route::delete('/tours/{id}', [AdminController::class, 'destroyTour'])->name('admin.tours.destroy');

    Route::post('/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.status');
    Route::delete('/bookings/{id}', [AdminController::class, 'destroyBooking'])->name('admin.bookings.destroy');

    Route::post('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    Route::post('/messages/{id}/read', [AdminController::class, 'markMessageRead'])->name('admin.messages.read');
});
