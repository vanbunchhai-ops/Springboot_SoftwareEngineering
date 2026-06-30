<?php

namespace App\Support;

use Illuminate\Support\Collection;

class DestinationRegions
{
    public static function meta(): array
    {
        return [
            'Northwest' => [
                'label' => 'Siem Reap & Angkor',
                'icon' => 'bi-bank2',
                'tone' => 'siem',
                'summary' => 'Temples, sunrise tours, ancient Khmer history',
            ],
            'Central' => [
                'label' => 'Phnom Penh',
                'icon' => 'bi-building',
                'tone' => 'phnom',
                'summary' => 'Royal Palace, museums, riverside culture',
            ],
            'South' => [
                'label' => 'South Coast',
                'icon' => 'bi-water',
                'tone' => 'coast',
                'summary' => 'Koh Rong, beaches, islands & seafood',
            ],
            'East' => [
                'label' => 'Eastern Highlands',
                'icon' => 'bi-tree',
                'tone' => 'east',
                'summary' => 'Mondulkiri waterfalls, elephants, adventure',
            ],
            'North' => [
                'label' => 'Northern Temples',
                'icon' => 'bi-moon-stars',
                'tone' => 'siem',
                'summary' => 'Preah Vihear & remote jungle temples',
            ],
            'Southwest' => [
                'label' => 'Southwest',
                'icon' => 'bi-signpost-split',
                'tone' => 'coast',
                'summary' => 'Koh Kong mangroves & floating lodges',
            ],
            'Northeast' => [
                'label' => 'Northeast',
                'icon' => 'bi-flower1',
                'tone' => 'east',
                'summary' => 'Ratanakiri lakes & indigenous culture',
            ],
        ];
    }

    public static function order(): array
    {
        return array_keys(self::meta());
    }

    public static function group(Collection $destinations): Collection
    {
        $grouped = $destinations->groupBy(fn ($d) => $d->region ?: 'Other');

        return collect(self::order())
            ->filter(fn ($region) => $grouped->has($region))
            ->mapWithKeys(fn ($region) => [$region => $grouped[$region]]);
    }
}