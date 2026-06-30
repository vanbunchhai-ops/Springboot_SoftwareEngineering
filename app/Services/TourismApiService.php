<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TourismApiService
{
    protected string $baseUrl;
    protected int $timeout;
    protected bool $enabled;
    protected ?bool $connectedCache = null;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('tourism_api.base_url'), '/');
        $this->timeout = config('tourism_api.timeout');
        $this->enabled = config('tourism_api.enabled');
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function health(): ?array
    {
        return $this->get('/api/health');
    }

    public function isConnected(): bool
    {
        if (! $this->enabled) {
            return false;
        }

        if ($this->connectedCache !== null) {
            return $this->connectedCache;
        }

        $health = $this->health();
        $this->connectedCache = is_array($health) && ($health['status'] ?? null) === 'UP';

        return $this->connectedCache;
    }

    public function getDestinations(bool $featured = false): array
    {
        $path = $featured ? '/api/destinations?featured=true' : '/api/destinations';

        return $this->get($path) ?? [];
    }

    public function getTours(bool $active = true): array
    {
        $path = $active ? '/api/tours?active=true' : '/api/tours';

        return $this->get($path) ?? [];
    }

    public function getHotels(): array
    {
        return $this->get('/api/hotels') ?? [];
    }

    public function getRestaurants(): array
    {
        return $this->get('/api/restaurants') ?? [];
    }

    public function getEvents(): array
    {
        return $this->get('/api/events') ?? [];
    }

    public function getBookings(): array
    {
        return $this->get('/api/bookings') ?? [];
    }

    protected function get(string $path): ?array
    {
        if (! $this->enabled) {
            return null;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->get($this->baseUrl.$path);

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();

            if (! is_array($json) || ! ($json['success'] ?? false)) {
                return null;
            }

            return $json['data'] ?? null;
        } catch (\Throwable $e) {
            Log::warning('Tourism API request failed', [
                'url' => $this->baseUrl.$path,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}