<?php

namespace App\Support;

use Illuminate\Support\Str;

class CambodiaBulkData
{
    public const COUNT = 100;

    public static function locations(): array
    {
        return [
            ['Siem Reap', 'Northwest', 13.36, 103.86],
            ['Phnom Penh', 'Central', 11.56, 104.92],
            ['Sihanoukville', 'South', 10.63, 103.52],
            ['Koh Rong', 'South', 10.73, 103.25],
            ['Battambang', 'Northwest', 13.10, 103.20],
            ['Kampot', 'South', 10.61, 104.18],
            ['Kep', 'South', 10.48, 104.32],
            ['Mondulkiri', 'East', 12.45, 107.20],
            ['Preah Vihear', 'North', 14.39, 104.68],
            ['Koh Kong', 'Southwest', 11.08, 102.35],
            ['Ratanakiri', 'Northeast', 13.73, 107.02],
            ['Kampong Cham', 'Central', 11.99, 105.46],
            ['Pursat', 'Central', 12.54, 103.92],
            ['Takeo', 'South', 10.99, 104.78],
            ['Svay Rieng', 'East', 11.08, 105.80],
        ];
    }

    public static function destinationSuffixes(): array
    {
        return [
            'Heritage Site', 'Sacred Grove', 'Ancient Ruins', 'Riverside Walk',
            'Cultural Village', 'Nature Reserve', 'Scenic Viewpoint', 'Historic Quarter',
            'Temple Complex', 'Floating Community', 'Craft Workshop', 'Sunset Point',
            'Wildlife Sanctuary', 'Mountain Trail', 'Coastal Lookout', 'Island Bay',
            'Traditional Market', 'Spirit House', 'Stone Bridge', 'Lotus Pond',
        ];
    }

    public static function hotelPrefixes(): array
    {
        return ['Grand', 'Royal', 'Lotus', 'Mekong', 'Angkor', 'Emerald', 'Golden', 'Sapphire', 'Jasmine', 'Palm'];
    }

    public static function hotelTypes(): array
    {
        return ['Hotel', 'Resort', 'Suites', 'Lodge', 'Retreat', 'Inn', 'Boutique Hotel', 'Guesthouse'];
    }

    public static function restaurantPrefixes(): array
    {
        return ['Khmer', 'Golden', 'Lotus', 'Mekong', 'Spice', 'River', 'Temple', 'Sunset', 'Pepper', 'Coastal'];
    }

    public static function cuisineTypes(): array
    {
        return ['Khmer', 'Seafood', 'French-Khmer Fusion', 'Cafe', 'BBQ', 'Vegetarian', 'International', 'Street Food', 'Asian Fusion', 'Traditional Khmer'];
    }

    public static function tourTypes(): array
    {
        return ['Explorer', 'Discovery', 'Adventure', 'Heritage', 'Cultural', 'Sunrise', 'Eco', 'Food & Market', 'Temple', 'Coastal'];
    }

    public static function eventCategories(): array
    {
        return ['Festival', 'Arts', 'Food', 'Sports', 'Cultural', 'Religious', 'Nature', 'Nightlife', 'National', 'Music'];
    }

    public static function firstNames(): array
    {
        return ['Sokha', 'David', 'Emma', 'Hiro', 'Marie', 'James', 'Priya', 'Carlos', 'Anna', 'Michael', 'Yuki', 'Lisa', 'Raj', 'Sophie', 'Tom', 'Nina', 'Ahmed', 'Chantha', 'Kim', 'Srey', 'Bopha', 'Vanna', 'Rith', 'Sopheap', 'Dara'];
    }

    public static function lastNames(): array
    {
        return ['Lim', 'Chen', 'Wilson', 'Tanaka', 'Dubois', 'Sharma', 'Mendez', 'Kowalski', 'Brown', 'Sato', 'Anderson', 'Patel', 'Martin', 'Hughes', 'Berg', 'Hassan', 'Vong', 'Chan', 'Sok', 'Meas'];
    }

    public static function reviewComments(): array
    {
        return [
            'Absolutely breathtaking! A must-see in Cambodia.',
            'Wonderful experience with friendly locals and great food nearby.',
            'Exceeded expectations — would highly recommend to any traveler.',
            'Beautiful scenery and well-organized visit. Worth every dollar.',
            'A magical place. Go early to avoid crowds.',
            'Great value and authentic Khmer atmosphere.',
            'One of the highlights of our Southeast Asia trip.',
            'Stunning architecture and rich history at every turn.',
            'Perfect for families — kids loved it too.',
            'Peaceful and spiritual. Take time to explore slowly.',
        ];
    }

    public static function menuItems(): array
    {
        return [
            ['name' => 'Amok Trey', 'description' => 'Steamed fish curry in banana leaf', 'price' => 6.50, 'category' => 'Main'],
            ['name' => 'Lok Lak', 'description' => 'Stir-fried beef with lime sauce', 'price' => 5.00, 'category' => 'Main'],
            ['name' => 'Nom Banh Chok', 'description' => 'Khmer noodles with fish gravy', 'price' => 4.00, 'category' => 'Main'],
            ['name' => 'Fresh Spring Rolls', 'description' => 'Rice paper rolls with herbs', 'price' => 3.50, 'category' => 'Appetizer'],
            ['name' => 'Mango Sticky Rice', 'description' => 'Sweet mango with coconut rice', 'price' => 3.00, 'category' => 'Dessert'],
            ['name' => 'Grilled Blue Crab', 'description' => 'Whole crab with garlic butter', 'price' => 12.00, 'category' => 'Main'],
            ['name' => 'Fish Amok', 'description' => 'Traditional fish curry in coconut', 'price' => 7.00, 'category' => 'Main'],
            ['name' => 'Kampot Pepper Beef', 'description' => 'Beef stir-fry with green pepper', 'price' => 8.50, 'category' => 'Main'],
            ['name' => 'Green Mango Salad', 'description' => 'Spicy salad with peanuts', 'price' => 4.50, 'category' => 'Appetizer'],
            ['name' => 'Coconut Shake', 'description' => 'Fresh young coconut blended', 'price' => 3.00, 'category' => 'Drink'],
        ];
    }

    public static function contactSubjects(): array
    {
        return [
            'Group tour pricing', 'Hotel partnership request', 'Visa information needed',
            'Custom itinerary request', 'Wedding destination inquiry', 'Accessibility information',
            'Corporate retreat planning', 'Student discount availability', 'Family package details',
            'Transportation from airport', 'Restaurant recommendation', 'Eco-tourism options',
        ];
    }

    public static function extraDestination(int $index): array
    {
        $locations = self::locations();
        $suffixes = self::destinationSuffixes();
        $loc = $locations[$index % count($locations)];
        $suffix = $suffixes[$index % count($suffixes)];
        $name = "{$loc[0]} {$suffix} " . ($index + 1);
        $slug = Str::slug($name);

        return [
            'name' => $name,
            'slug' => $slug,
            'description' => "Discover {$suffix} near {$loc[0]} — an authentic Cambodian experience with temples, nature and warm Khmer hospitality.",
            'location' => $loc[0],
            'region' => $loc[1],
            'latitude' => $loc[2] + (($index % 10) * 0.01),
            'longitude' => $loc[3] + (($index % 10) * 0.01),
            'best_time_to_visit' => ['November - March', 'Year round', 'November - April'][$index % 3],
            'entry_fee' => ($index % 5) * 5,
            'opening_hours' => '8:00 AM - 5:00 PM',
            'featured' => $index % 7 === 0,
            'highlights' => "Scenic views, local culture, photo opportunities",
        ];
    }

    public static function extraHotel(int $index): array
    {
        $locations = self::locations();
        $loc = $locations[$index % count($locations)][0];
        $prefix = self::hotelPrefixes()[$index % count(self::hotelPrefixes())];
        $type = self::hotelTypes()[$index % count(self::hotelTypes())];
        $name = "{$prefix} {$loc} {$type}";
        $stars = ($index % 3) + 3;

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . ($index + 1),
            'location' => $loc,
            'description' => "Comfortable {$stars}-star accommodation in {$loc} with modern amenities and Khmer hospitality.",
            'price_per_night' => 35 + ($index % 20) * 12,
            'stars' => $stars,
            'amenities' => 'Pool,Free WiFi,Restaurant,Bar',
            'featured' => $index % 8 === 0,
        ];
    }

    public static function extraRestaurant(int $index): array
    {
        $locations = self::locations();
        $loc = $locations[$index % count($locations)][0];
        $prefix = self::restaurantPrefixes()[$index % count(self::restaurantPrefixes())];
        $cuisine = self::cuisineTypes()[$index % count(self::cuisineTypes())];
        $name = "{$prefix} Kitchen {$loc}";
        $priceRanges = ['$', '$$', '$$$'];

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . ($index + 1),
            'location' => $loc,
            'cuisine_type' => $cuisine,
            'description' => "Popular {$cuisine} dining in {$loc} serving fresh local ingredients and classic Cambodian flavours.",
            'price_range' => $priceRanges[$index % 3],
            'opening_hours' => '10:00 AM - 10:00 PM',
            'featured' => $index % 9 === 0,
        ];
    }

    public static function extraTour(int $index, int $destinationId): array
    {
        $locations = self::locations();
        $loc = $locations[$index % count($locations)][0];
        $type = self::tourTypes()[$index % count(self::tourTypes())];
        $name = "{$loc} {$type} Tour";
        $days = ($index % 5) + 1;

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . ($index + 1),
            'destination_id' => $destinationId,
            'description' => "Guided {$type} experience in {$loc} with expert local guides and seamless logistics.",
            'price' => 40 + ($index % 15) * 10,
            'duration_days' => $days,
            'max_people' => 6 + ($index % 10),
            'includes' => 'Guide, Transport, Water, Entrance fees',
            'is_active' => true,
        ];
    }

    public static function extraEvent(int $index): array
    {
        $locations = self::locations();
        $loc = $locations[$index % count($locations)][0];
        $category = self::eventCategories()[$index % count(self::eventCategories())];
        $title = "{$loc} {$category} Celebration " . (2026 + ($index % 3));
        $startMonth = ($index % 12) + 1;
        $startDay = ($index % 25) + 1;

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . ($index + 1),
            'description' => "Annual {$category} event in {$loc} celebrating Cambodian culture, food and community.",
            'location' => $loc,
            'start_date' => sprintf('2026-%02d-%02d 09:00:00', $startMonth, $startDay),
            'end_date' => sprintf('2026-%02d-%02d 21:00:00', $startMonth, min($startDay + 2, 28)),
            'price' => ($index % 4) * 10,
            'category' => $category,
            'featured' => $index % 10 === 0,
            'image_path' => 'https://picsum.photos/id/' . (200 + ($index % 80)) . '/800/500',
        ];
    }
}