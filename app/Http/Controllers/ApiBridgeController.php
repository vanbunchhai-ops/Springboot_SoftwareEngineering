<?php

namespace App\Http\Controllers;

use App\Services\TourismApiService;

class ApiBridgeController extends Controller
{
    public function index(TourismApiService $api)
    {
        $connected = $api->isConnected();
        $health = $api->health();

        $stats = [
            'destinations' => count($api->getDestinations()),
            'tours' => count($api->getTours()),
            'hotels' => count($api->getHotels()),
            'restaurants' => count($api->getRestaurants()),
            'events' => count($api->getEvents()),
            'bookings' => count($api->getBookings()),
        ];

        $endpoints = [
            ['GET', '/api/health', 'Health check'],
            ['GET', '/api/destinations', 'List destinations'],
            ['GET', '/api/tours', 'List tour packages'],
            ['GET', '/api/hotels', 'List hotels'],
            ['GET', '/api/restaurants', 'List restaurants'],
            ['GET', '/api/events', 'List events'],
            ['GET', '/api/bookings', 'List bookings'],
            ['GET', '/api/users', 'List users'],
        ];

        return view('api-bridge', compact('api', 'connected', 'health', 'stats', 'endpoints'));
    }
}