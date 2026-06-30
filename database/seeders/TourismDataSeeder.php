<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\DestinationImage;
use App\Models\Event;
use App\Models\Favorite;
use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\RestaurantMenuItem;
use App\Models\Review;
use App\Models\Role;
use App\Models\TourPackage;
use App\Models\User;
use App\Support\CambodiaBulkData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourismDataSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Administrator with full access']);
        $userRole = Role::firstOrCreate(['name' => 'user'], ['description' => 'Regular registered tourist/user']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@cambodiatourism.test'],
            [
                'name' => 'Admin Cambodia',
                'password' => 'admin123',
                'role_id' => $adminRole->id,
                'phone' => '+855 12 345 678',
                'address' => 'Phnom Penh, Cambodia',
                'is_active' => true,
            ]
        );

        $destinations = $this->seedDestinations();
        $this->seedDestinationImages($destinations);
        $hotels = $this->seedHotels();
        $restaurants = $this->seedRestaurants();
        $this->seedMenuItems($restaurants);
        $tours = $this->seedTourPackages($destinations);
        $this->seedEvents();
        $users = $this->seedUsers($userRole, $admin);
        $this->seedReviews($users, $destinations, $hotels, $restaurants, $tours);
        $this->seedFavorites($users, $destinations);
        $bookings = $this->seedBookings($users, $tours);
        $this->seedPayments($users, $bookings);
        $this->seedHotelBookings($users, $hotels);
        $this->seedContactMessages();
    }

    private function seedDestinations(): array
    {
        $data = [
            ['name' => 'Angkor Wat', 'slug' => 'angkor-wat', 'description' => 'The largest religious monument in the world and a UNESCO World Heritage Site. A masterpiece of ancient Khmer architecture.', 'location' => 'Siem Reap', 'region' => 'Northwest', 'latitude' => 13.4125, 'longitude' => 103.8667, 'best_time_to_visit' => 'November - March', 'entry_fee' => 37.00, 'opening_hours' => '5:00 AM - 6:00 PM', 'featured' => true, 'highlights' => 'Sunrise views, intricate bas-reliefs, central tower climb'],
            ['name' => 'Bayon Temple', 'slug' => 'bayon-temple', 'description' => 'Famous for its 216 smiling stone faces in the heart of Angkor Thom.', 'location' => 'Siem Reap', 'region' => 'Northwest', 'latitude' => 13.4408, 'longitude' => 103.8590, 'best_time_to_visit' => 'November - March', 'entry_fee' => 37.00, 'opening_hours' => '7:30 AM - 5:30 PM', 'featured' => true, 'highlights' => 'Smiling faces, bas-reliefs of daily life'],
            ['name' => 'Phnom Penh Royal Palace', 'slug' => 'phnom-penh-royal-palace', 'description' => 'Official residence of the King with beautiful Khmer architecture and the Silver Pagoda.', 'location' => 'Phnom Penh', 'region' => 'Central', 'latitude' => 11.5753, 'longitude' => 104.9282, 'best_time_to_visit' => 'Year round', 'entry_fee' => 10.00, 'opening_hours' => '8:00 AM - 5:00 PM', 'featured' => true],
            ['name' => 'Sihanoukville Beaches', 'slug' => 'sihanoukville-beaches', 'description' => 'Cambodia\'s premier beach destination on the Gulf of Thailand with white sand and islands.', 'location' => 'Sihanoukville', 'region' => 'South', 'latitude' => 10.6253, 'longitude' => 103.5245, 'best_time_to_visit' => 'November - April', 'entry_fee' => 0, 'featured' => true],
            ['name' => 'Koh Rong Island', 'slug' => 'koh-rong-island', 'description' => 'Stunning island with pristine beaches, clear waters and vibrant nightlife.', 'location' => 'Koh Rong', 'region' => 'South', 'latitude' => 10.7333, 'longitude' => 103.2500, 'best_time_to_visit' => 'November - May', 'entry_fee' => 0],
            ['name' => 'Ta Prohm', 'slug' => 'ta-prohm', 'description' => 'Jungle temple famous for giant tree roots embracing ancient stone walls.', 'location' => 'Siem Reap', 'region' => 'Northwest', 'latitude' => 13.4347, 'longitude' => 103.8892, 'best_time_to_visit' => 'November - March', 'entry_fee' => 37.00, 'opening_hours' => '7:30 AM - 5:30 PM', 'featured' => true, 'highlights' => 'Tree-root covered ruins, photogenic corridors'],
            ['name' => 'Banteay Srei', 'slug' => 'banteay-srei', 'description' => 'Delicate pink sandstone temple known as the jewel of Khmer art.', 'location' => 'Siem Reap', 'region' => 'Northwest', 'latitude' => 13.5975, 'longitude' => 103.9628, 'best_time_to_visit' => 'November - March', 'entry_fee' => 37.00, 'featured' => true],
            ['name' => 'Tonle Sap Lake', 'slug' => 'tonle-sap-lake', 'description' => 'Southeast Asia\'s largest freshwater lake with floating villages and rich birdlife.', 'location' => 'Siem Reap', 'region' => 'Northwest', 'latitude' => 13.2000, 'longitude' => 103.9000, 'best_time_to_visit' => 'December - March', 'entry_fee' => 5.00],
            ['name' => 'Choeung Ek Killing Fields', 'slug' => 'choeung-ek-killing-fields', 'description' => 'Memorial site honoring victims of the Khmer Rouge regime.', 'location' => 'Phnom Penh', 'region' => 'Central', 'latitude' => 11.4844, 'longitude' => 104.9019, 'best_time_to_visit' => 'Year round', 'entry_fee' => 6.00, 'opening_hours' => '8:00 AM - 5:30 PM'],
            ['name' => 'Tuol Sleng Genocide Museum', 'slug' => 'tuol-sleng-genocide-museum', 'description' => 'Former security prison now a museum documenting Cambodia\'s tragic history.', 'location' => 'Phnom Penh', 'region' => 'Central', 'latitude' => 11.5494, 'longitude' => 104.9178, 'best_time_to_visit' => 'Year round', 'entry_fee' => 5.00, 'opening_hours' => '8:00 AM - 5:00 PM'],
            ['name' => 'Battambang Bamboo Train', 'slug' => 'battambang-bamboo-train', 'description' => 'Unique norry ride through rice paddies and countryside near Battambang.', 'location' => 'Battambang', 'region' => 'Northwest', 'latitude' => 13.0957, 'longitude' => 103.2022, 'best_time_to_visit' => 'November - February', 'entry_fee' => 5.00, 'featured' => true],
            ['name' => 'Kampot Pepper Plantations', 'slug' => 'kampot-pepper-plantations', 'description' => 'World-famous Kampot pepper farms along the Preaek Tuek Chhu river.', 'location' => 'Kampot', 'region' => 'South', 'latitude' => 10.6100, 'longitude' => 104.1819, 'best_time_to_visit' => 'November - March', 'entry_fee' => 3.00],
            ['name' => 'Bokor National Park', 'slug' => 'bokor-national-park', 'description' => 'Misty mountain plateau with colonial ruins, waterfalls and panoramic views.', 'location' => 'Kampot', 'region' => 'South', 'latitude' => 10.6333, 'longitude' => 104.0167, 'best_time_to_visit' => 'November - February', 'entry_fee' => 0, 'featured' => true],
            ['name' => 'Kep Crab Market', 'slug' => 'kep-crab-market', 'description' => 'Coastal town famous for fresh crab with Kampot pepper and seaside relaxation.', 'location' => 'Kep', 'region' => 'South', 'latitude' => 10.4833, 'longitude' => 104.3167, 'best_time_to_visit' => 'November - April', 'entry_fee' => 0],
            ['name' => 'Mondulkiri Elephant Valley', 'slug' => 'mondulkiri-elephant-valley', 'description' => 'Ethical elephant sanctuary in Cambodia\'s wild eastern highlands.', 'location' => 'Mondulkiri', 'region' => 'East', 'latitude' => 12.4500, 'longitude' => 107.2000, 'best_time_to_visit' => 'November - March', 'entry_fee' => 55.00, 'featured' => true],
            ['name' => 'Preah Vihear Temple', 'slug' => 'preah-vihear-temple', 'description' => 'Dramatic clifftop Khmer temple with sweeping views over the plains.', 'location' => 'Preah Vihear', 'region' => 'North', 'latitude' => 14.3908, 'longitude' => 104.6800, 'best_time_to_visit' => 'November - February', 'entry_fee' => 10.00, 'featured' => true],
            ['name' => 'Koh Ker Temple', 'slug' => 'koh-ker-temple', 'description' => 'Remote 10th-century capital with a towering pyramid temple in the jungle.', 'location' => 'Preah Vihear', 'region' => 'North', 'latitude' => 13.7833, 'longitude' => 104.5333, 'best_time_to_visit' => 'November - March', 'entry_fee' => 10.00],
            ['name' => 'Phnom Kulen', 'slug' => 'phnom-kulen', 'description' => 'Sacred mountain with riverbed carvings, waterfalls and jungle temples.', 'location' => 'Siem Reap', 'region' => 'Northwest', 'latitude' => 13.6167, 'longitude' => 104.1167, 'best_time_to_visit' => 'November - March', 'entry_fee' => 20.00],
            ['name' => 'Koh Kong Island', 'slug' => 'koh-kong-island', 'description' => 'Untouched island paradise near the Thai border with mangroves and beaches.', 'location' => 'Koh Kong', 'region' => 'Southwest', 'latitude' => 11.0833, 'longitude' => 102.3500, 'best_time_to_visit' => 'November - April', 'entry_fee' => 0],
            ['name' => 'Yeak Laom Lake', 'slug' => 'yeak-laom-lake', 'description' => 'Volcanic crater lake surrounded by rainforest in Ratanakiri province.', 'location' => 'Ratanakiri', 'region' => 'Northeast', 'latitude' => 13.7333, 'longitude' => 107.0167, 'best_time_to_visit' => 'November - March', 'entry_fee' => 2.00],
        ];

        for ($i = count($data); $i < CambodiaBulkData::COUNT; $i++) {
            $data[] = CambodiaBulkData::extraDestination($i);
        }

        $destinations = [];
        foreach ($data as $item) {
            $destinations[] = Destination::updateOrCreate(['slug' => $item['slug']], $item);
        }

        return $destinations;
    }

    private function seedDestinationImages(array $destinations): void
    {
        $captions = [
            'Stunning sunrise view', 'Ancient stone galleries', 'Iconic temple facade',
            'Jungle-covered ruins', 'River and countryside', 'Golden hour panorama',
            'Historic architecture', 'Local culture nearby', 'Scenic approach path',
            'UNESCO heritage site', 'Traditional Khmer design', 'Peaceful morning light',
            'Detailed stone carvings', 'Lush green surroundings', 'Visitor viewpoint',
            'Cultural landmark', 'Natural beauty', 'Temple reflection pool',
            'Evening silhouette', 'Aerial perspective',
        ];

        foreach ($destinations as $i => $destination) {
            DestinationImage::updateOrCreate(
                ['destination_id' => $destination->id, 'is_primary' => true],
                [
                    'image_path' => 'https://picsum.photos/id/' . (100 + ($i % 80)) . '/1200/630',
                    'caption' => $captions[$i % count($captions)],
                    'sort_order' => 1,
                ]
            );
        }
    }

    private function seedHotels(): array
    {
        $data = [
            ['name' => 'Sokha Angkor Resort', 'slug' => 'sokha-angkor-resort', 'location' => 'Siem Reap', 'description' => 'Luxury 5-star resort with traditional Khmer design and large pool.', 'price_per_night' => 145, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar,Gym', 'phone' => '+855 63 969 999', 'featured' => true],
            ['name' => 'Raffles Hotel Le Royal', 'slug' => 'raffles-hotel-le-royal', 'location' => 'Phnom Penh', 'description' => 'Historic luxury hotel in the heart of the capital with colonial charm.', 'price_per_night' => 210, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Multiple Restaurants', 'featured' => true],
            ['name' => 'Beach Club Resort', 'slug' => 'beach-club-resort', 'location' => 'Sihanoukville', 'description' => 'Relaxed beachfront hotel ideal for families and couples.', 'price_per_night' => 68, 'stars' => 4, 'amenities' => 'Beach Access,Pool,Restaurant,WiFi'],
            ['name' => 'Heritage Suites Hotel', 'slug' => 'heritage-suites-hotel', 'location' => 'Siem Reap', 'description' => 'Charming boutique hotel with French colonial architecture and gardens.', 'price_per_night' => 95, 'stars' => 4, 'amenities' => 'Pool,Free WiFi,Restaurant,Bar,Garden', 'featured' => true],
            ['name' => 'The Peninsula Phnom Penh', 'slug' => 'the-peninsula-phnom-penh', 'location' => 'Phnom Penh', 'description' => 'Iconic 5-star luxury hotel on the riverfront with world-class service.', 'price_per_night' => 320, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Multiple Restaurants,Bar,Gym', 'featured' => true],
            ['name' => 'Independence Hotel', 'slug' => 'independence-hotel', 'location' => 'Sihanoukville', 'description' => 'Historic beachfront hotel with stunning ocean views and large pool.', 'price_per_night' => 85, 'stars' => 4, 'amenities' => 'Beach Access,Pool,Restaurant,Free WiFi,Bar'],
            ['name' => 'Battambang Riverside Hotel', 'slug' => 'battambang-riverside-hotel', 'location' => 'Battambang', 'description' => 'Comfortable hotel on the Sangker River with modern rooms.', 'price_per_night' => 45, 'stars' => 3, 'amenities' => 'Pool,Free WiFi,Restaurant,Bar,River View'],
            ['name' => 'Koh Rong Paradise Resort', 'slug' => 'koh-rong-paradise-resort', 'location' => 'Koh Rong', 'description' => 'Luxury beach resort with private villas and direct beach access.', 'price_per_night' => 250, 'stars' => 5, 'amenities' => 'Beach Access,Pool,Spa,Free WiFi,Restaurant,Bar', 'featured' => true],
            ['name' => 'Victoria Angkor Resort', 'slug' => 'victoria-angkor-resort', 'location' => 'Siem Reap', 'description' => 'Elegant 5-star resort near Angkor with spa and fine dining.', 'price_per_night' => 175, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar,Gym', 'featured' => true],
            ['name' => 'Shinta Mani Angkor', 'slug' => 'shinta-mani-angkor', 'location' => 'Siem Reap', 'description' => 'Design-forward boutique hotel with philanthropic community programs.', 'price_per_night' => 195, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar'],
            ['name' => 'Rosewood Phnom Penh', 'slug' => 'rosewood-phnom-penh', 'location' => 'Phnom Penh', 'description' => 'Ultra-luxury skyscraper hotel with panoramic Mekong views.', 'price_per_night' => 380, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Multiple Restaurants,Bar,Gym,Concierge', 'featured' => true],
            ['name' => 'Hôtel de la Paix Siem Reap', 'slug' => 'hotel-de-la-paix-siem-reap', 'location' => 'Siem Reap', 'description' => 'Art-deco inspired luxury hotel with curated Khmer artwork.', 'price_per_night' => 165, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar,Gym'],
            ['name' => 'Sala Lodges Battambang', 'slug' => 'sala-lodges-battambang', 'location' => 'Battambang', 'description' => 'Unique floating wooden lodges in the Cambodian countryside.', 'price_per_night' => 120, 'stars' => 4, 'amenities' => 'Pool,Free WiFi,Restaurant,Garden,Bike Rental', 'featured' => true],
            ['name' => 'Knai Bang Chatt Kep', 'slug' => 'knai-bang-chatt-kep', 'location' => 'Kep', 'description' => 'Stylish seaside villas with infinity pool overlooking the Gulf.', 'price_per_night' => 155, 'stars' => 5, 'amenities' => 'Pool,Free WiFi,Restaurant,Bar,Beach Access'],
            ['name' => 'Raffles Grand Hotel d\'Angkor', 'slug' => 'raffles-grand-hotel-dangkor', 'location' => 'Siem Reap', 'description' => 'Legendary colonial-era hotel with timeless elegance near Angkor.', 'price_per_night' => 290, 'stars' => 5, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar,Gym,Tennis', 'featured' => true],
            ['name' => 'Borei Angkor Resort', 'slug' => 'borei-angkor-resort', 'location' => 'Siem Reap', 'description' => 'Popular 4-star resort with Khmer-style architecture and lush gardens.', 'price_per_night' => 78, 'stars' => 4, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar'],
            ['name' => 'Plantation Urban Resort', 'slug' => 'plantation-urban-resort', 'location' => 'Phnom Penh', 'description' => 'Tranquil urban oasis with tropical gardens in the capital.', 'price_per_night' => 110, 'stars' => 4, 'amenities' => 'Pool,Spa,Free WiFi,Restaurant,Bar,Garden'],
            ['name' => 'Koh Rong Tented Camp', 'slug' => 'koh-rong-tented-camp', 'location' => 'Koh Rong', 'description' => 'Eco-luxury tented camp on a secluded beach with coral reefs nearby.', 'price_per_night' => 135, 'stars' => 4, 'amenities' => 'Beach Access,Restaurant,Free WiFi,Snorkeling,Kayak'],
            ['name' => '4 Rivers Floating Lodge', 'slug' => '4-rivers-floating-lodge', 'location' => 'Koh Kong', 'description' => 'Floating tents on the Tatai River surrounded by pristine jungle.', 'price_per_night' => 198, 'stars' => 4, 'amenities' => 'Kayak,Restaurant,Free WiFi,Jungle Trek,Spa', 'featured' => true],
            ['name' => 'Mondulkiri Ecolodge', 'slug' => 'mondulkiri-ecolodge', 'location' => 'Mondulkiri', 'description' => 'Sustainable lodge in the highlands with elephant conservation nearby.', 'price_per_night' => 72, 'stars' => 3, 'amenities' => 'Restaurant,Free WiFi,Garden,Trekking,Wildlife Tours'],
        ];

        for ($i = count($data); $i < CambodiaBulkData::COUNT; $i++) {
            $data[] = CambodiaBulkData::extraHotel($i);
        }

        $hotels = [];
        foreach ($data as $item) {
            $hotels[] = Hotel::updateOrCreate(['slug' => $item['slug']], $item);
        }

        return $hotels;
    }

    private function seedRestaurants(): array
    {
        $data = [
            ['name' => 'Chanrey Tree', 'slug' => 'chanrey-tree', 'location' => 'Siem Reap', 'cuisine_type' => 'Khmer', 'description' => 'Elegant traditional Khmer fine dining in a beautiful wooden house.', 'price_range' => '$$', 'opening_hours' => '11:00 AM - 10:00 PM', 'featured' => true],
            ['name' => 'The Sugar Palm', 'slug' => 'sugar-palm', 'location' => 'Phnom Penh', 'cuisine_type' => 'Khmer', 'description' => 'Popular spot serving authentic home-style Cambodian dishes.', 'price_range' => '$', 'featured' => true],
            ['name' => 'Happy Beach Restaurant', 'slug' => 'happy-beach-restaurant', 'location' => 'Koh Rong', 'cuisine_type' => 'Seafood, International', 'description' => 'Fresh seafood on the beach with amazing sunset views.', 'price_range' => '$$'],
            ['name' => 'Khmer Kitchen', 'slug' => 'khmer-kitchen', 'location' => 'Siem Reap', 'cuisine_type' => 'Traditional Khmer', 'description' => 'Authentic home-cooked Khmer food in a relaxed garden setting.', 'price_range' => '$', 'featured' => true],
            ['name' => 'Le Malraux', 'slug' => 'le-malraux', 'location' => 'Phnom Penh', 'cuisine_type' => 'French-Khmer Fusion', 'description' => 'Elegant French cuisine with local Khmer influences.', 'price_range' => '$$$'],
            ['name' => 'Crab Shack', 'slug' => 'crab-shack', 'location' => 'Sihanoukville', 'cuisine_type' => 'Seafood', 'description' => 'Beachfront spot famous for fresh crab and grilled seafood.', 'price_range' => '$$'],
            ['name' => 'Marum Restaurant', 'slug' => 'marum-restaurant', 'location' => 'Siem Reap', 'cuisine_type' => 'Khmer Fusion', 'description' => 'Social enterprise restaurant training disadvantaged youth in hospitality.', 'price_range' => '$$', 'featured' => true],
            ['name' => 'Romdeng Restaurant', 'slug' => 'romdeng-restaurant', 'location' => 'Phnom Penh', 'cuisine_type' => 'Khmer', 'description' => 'Colorful colonial villa serving creative Khmer dishes.', 'price_range' => '$$'],
            ['name' => 'Kep Crab Market Stalls', 'slug' => 'kep-crab-market-stalls', 'location' => 'Kep', 'cuisine_type' => 'Seafood', 'description' => 'Fresh crab cooked with Kampot pepper right at the waterfront.', 'price_range' => '$'],
            ['name' => 'Bamboo Thai Restaurant', 'slug' => 'bamboo-thai-restaurant', 'location' => 'Battambang', 'cuisine_type' => 'Thai, Khmer', 'description' => 'Riverside dining with Thai and Cambodian favorites.', 'price_range' => '$'],
            ['name' => 'Federation Coffee', 'slug' => 'federation-coffee', 'location' => 'Phnom Penh', 'cuisine_type' => 'Cafe, International', 'description' => 'Trendy cafe with specialty coffee and light meals.', 'price_range' => '$'],
            ['name' => 'Sister Srey Cafe', 'slug' => 'sister-srey-cafe', 'location' => 'Siem Reap', 'cuisine_type' => 'Cafe, Healthy', 'description' => 'Bright cafe with smoothie bowls, coffee and wholesome brunch.', 'price_range' => '$', 'featured' => true],
            ['name' => 'Riverside Kitchen', 'slug' => 'riverside-kitchen', 'location' => 'Kampot', 'cuisine_type' => 'International, Khmer', 'description' => 'Relaxed riverside eatery with pepper-infused dishes.', 'price_range' => '$$'],
            ['name' => 'Labaab Restaurant', 'slug' => 'labaab-restaurant', 'location' => 'Siem Reap', 'cuisine_type' => 'Middle Eastern, Khmer', 'description' => 'Fusion of Middle Eastern spices with local ingredients.', 'price_range' => '$$'],
            ['name' => 'Mie Cafe', 'slug' => 'mie-cafe', 'location' => 'Siem Reap', 'cuisine_type' => 'Asian Fusion', 'description' => 'Intimate fine-dining with Asian-European tasting menus.', 'price_range' => '$$$'],
            ['name' => 'Sandan Restaurant', 'slug' => 'sandan-restaurant', 'location' => 'Sihanoukville', 'cuisine_type' => 'Khmer BBQ', 'description' => 'Training restaurant serving grilled meats and Khmer BBQ.', 'price_range' => '$'],
            ['name' => 'Pepper Crab House', 'slug' => 'pepper-crab-house', 'location' => 'Kep', 'cuisine_type' => 'Seafood', 'description' => 'Specialty crab with fresh Kampot green peppercorns.', 'price_range' => '$$', 'featured' => true],
            ['name' => 'Forest Lodge Restaurant', 'slug' => 'forest-lodge-restaurant', 'location' => 'Mondulkiri', 'cuisine_type' => 'Khmer, Hill Tribe', 'description' => 'Rustic lodge dining with highland ingredients and jungle views.', 'price_range' => '$$'],
            ['name' => 'Temple Coffee n Bakery', 'slug' => 'temple-coffee-n-bakery', 'location' => 'Siem Reap', 'cuisine_type' => 'Bakery, Cafe', 'description' => 'Artisan breads, pastries and specialty coffee near Pub Street.', 'price_range' => '$'],
            ['name' => 'Elephant Bar at Raffles', 'slug' => 'elephant-bar-raffles', 'location' => 'Phnom Penh', 'cuisine_type' => 'Bar, International', 'description' => 'Legendary colonial bar with classic cocktails and light bites.', 'price_range' => '$$$', 'featured' => true],
        ];

        for ($i = count($data); $i < CambodiaBulkData::COUNT; $i++) {
            $data[] = CambodiaBulkData::extraRestaurant($i);
        }

        $restaurants = [];
        foreach ($data as $item) {
            $restaurants[] = Restaurant::updateOrCreate(['slug' => $item['slug']], $item);
        }

        return $restaurants;
    }

    private function seedMenuItems(array $restaurants): void
    {
        $menuTemplates = CambodiaBulkData::menuItems();

        for ($i = 0; $i < CambodiaBulkData::COUNT; $i++) {
            $template = $menuTemplates[$i % count($menuTemplates)];
            $restaurant = $restaurants[$i % count($restaurants)];
            $name = $i < count($menuTemplates)
                ? $template['name']
                : $template['name'] . ' #' . ($i + 1);

            RestaurantMenuItem::updateOrCreate(
                ['restaurant_id' => $restaurant->id, 'name' => $name],
                array_merge($template, ['name' => $name, 'sort_order' => $i + 1, 'is_available' => true])
            );
        }
    }

    private function seedTourPackages(array $destinations): array
    {
        $templates = [
            ['name' => 'Angkor Wat Sunrise & Temples Full Day', 'slug' => 'angkor-sunrise-full-day', 'dest' => 0, 'description' => 'Magical sunrise over Angkor Wat followed by Ta Prohm and Bayon.', 'price' => 65, 'duration_days' => 1, 'max_people' => 12, 'includes' => 'Guide, Water, Hotel pickup, Entrance fees'],
            ['name' => 'Phnom Penh City Highlights', 'slug' => 'phnom-penh-city-tour', 'dest' => 2, 'description' => 'Royal Palace, National Museum and riverside landmarks.', 'price' => 49, 'duration_days' => 1, 'max_people' => 10, 'includes' => 'Guide, Transport, Entrance fees, Water'],
            ['name' => 'Koh Rong 3 Days / 2 Nights Escape', 'slug' => 'koh-rong-escape', 'dest' => 4, 'description' => 'Paradise beaches, snorkeling and island nightlife.', 'price' => 189, 'duration_days' => 3, 'max_people' => 8, 'includes' => 'Ferry, Hotel, Breakfast, Snorkeling, Guide'],
            ['name' => 'Angkor Temples Explorer - 3 Days', 'slug' => 'angkor-explorer-3days', 'dest' => 0, 'description' => 'In-depth exploration of Angkor, Bayon, Ta Prohm and Banteay Srei.', 'price' => 185, 'duration_days' => 3, 'max_people' => 10, 'includes' => 'Guide, Transport, Entrance fees, 3 lunches'],
            ['name' => 'Phnom Penh Cultural Immersion', 'slug' => 'phnom-penh-cultural', 'dest' => 2, 'description' => 'Khmer history, markets and traditional villages.', 'price' => 65, 'duration_days' => 2, 'max_people' => 12, 'includes' => 'Guide, Van, Entrance fees, Lunch'],
            ['name' => 'Sihanoukville & Koh Rong Beach Hop', 'slug' => 'sihanoukville-koh-rong-beach', 'dest' => 3, 'description' => 'Mainland beaches with island hopping and sunset cruises.', 'price' => 145, 'duration_days' => 4, 'max_people' => 8, 'includes' => 'Ferry, Hotels, Snorkel gear, Guide'],
            ['name' => 'Cambodia Food & Market Tour', 'slug' => 'cambodia-food-tour', 'dest' => 0, 'description' => 'Street food, cooking class and local markets in Siem Reap.', 'price' => 55, 'duration_days' => 1, 'max_people' => 10, 'includes' => 'Cooking class, Market visit, 3 meals, Guide'],
            ['name' => 'Battambang Adventure', 'slug' => 'battambang-adventure', 'dest' => 10, 'description' => 'Bamboo train, bat caves and countryside cycling.', 'price' => 95, 'duration_days' => 2, 'max_people' => 8, 'includes' => 'Transport, Guide, Bamboo train, Lunch'],
            ['name' => 'Tonle Sap Floating Village', 'slug' => 'tonle-sap-floating', 'dest' => 7, 'description' => 'Boat tour on the great lake and floating communities.', 'price' => 48, 'duration_days' => 1, 'max_people' => 12, 'includes' => 'Boat, Guide, Entrance fees, Water'],
            ['name' => 'Siem Reap to Phnom Penh Overland', 'slug' => 'siem-reap-phnom-penh-overland', 'dest' => 2, 'description' => 'Scenic drive with temple stops and rural villages.', 'price' => 78, 'duration_days' => 1, 'max_people' => 14, 'includes' => 'Vehicle, Guide, Lunch, Water'],
            ['name' => 'Koh Rong Snorkel & Sunset Kayak', 'slug' => 'koh-rong-snorkel-kayak', 'dest' => 4, 'description' => 'Snorkeling at coral reefs and sunset kayak with BBQ.', 'price' => 72, 'duration_days' => 1, 'max_people' => 10, 'includes' => 'Boat, Snorkel gear, Kayak, BBQ dinner'],
            ['name' => 'Khmer Silk & Craft Village', 'slug' => 'khmer-silk-craft', 'dest' => 0, 'description' => 'Silk farms, weaving demonstrations and artisan villages.', 'price' => 42, 'duration_days' => 1, 'max_people' => 12, 'includes' => 'Transport, Guide, Demo fees, Lunch'],
            ['name' => 'Sihanoukville Eco-Tour & Waterfalls', 'slug' => 'sihanoukville-eco-waterfalls', 'dest' => 3, 'description' => 'Jungle trek to waterfalls and fresh seafood lunch.', 'price' => 58, 'duration_days' => 1, 'max_people' => 10, 'includes' => 'Transport, Guide, Park fees, Lunch'],
            ['name' => 'Ta Prohm & Jungle Temple Circuit', 'slug' => 'ta-prohm-jungle-circuit', 'dest' => 5, 'description' => 'Half-day tour of jungle-embraced temples on the grand circuit.', 'price' => 52, 'duration_days' => 1, 'max_people' => 12, 'includes' => 'Guide, Transport, Entrance fees'],
            ['name' => 'Kampot Pepper & Bokor Day Trip', 'slug' => 'kampot-pepper-bokor', 'dest' => 11, 'description' => 'Pepper farm visit and misty Bokor plateau exploration.', 'price' => 68, 'duration_days' => 1, 'max_people' => 10, 'includes' => 'Transport, Guide, Lunch, Park fees'],
            ['name' => 'Mondulkiri Wildlife & Elephant Day', 'slug' => 'mondulkiri-wildlife-elephant', 'dest' => 14, 'description' => 'Ethical elephant encounter and waterfall trek in the highlands.', 'price' => 125, 'duration_days' => 2, 'max_people' => 6, 'includes' => 'Transport, Guide, Lodge, Meals'],
            ['name' => 'Preah Vihear & Koh Ker Expedition', 'slug' => 'preah-vihear-koh-ker', 'dest' => 15, 'description' => 'Remote temple adventure to clifftop Preah Vihear and Koh Ker.', 'price' => 155, 'duration_days' => 2, 'max_people' => 8, 'includes' => '4WD, Guide, Hotel, Entrance fees'],
            ['name' => 'Phnom Kulen Sacred Mountain', 'slug' => 'phnom-kulen-sacred-mountain', 'dest' => 17, 'description' => 'Waterfall swim, riverbed carvings and jungle pagodas.', 'price' => 58, 'duration_days' => 1, 'max_people' => 12, 'includes' => 'Transport, Guide, Park fees, Lunch'],
            ['name' => 'Kep & Kampot Coastal Retreat', 'slug' => 'kep-kampot-coastal-retreat', 'dest' => 13, 'description' => 'Crab market, pepper farms and riverside relaxation.', 'price' => 88, 'duration_days' => 2, 'max_people' => 10, 'includes' => 'Transport, Guide, Hotel, Meals'],
            ['name' => 'Ratanakiri Crater Lake Trek', 'slug' => 'ratanakiri-crater-lake-trek', 'dest' => 19, 'description' => 'Yeak Laom lake swim and indigenous village cultural visit.', 'price' => 98, 'duration_days' => 2, 'max_people' => 8, 'includes' => 'Transport, Guide, Lodge, Meals'],
        ];

        $tours = [];
        foreach ($templates as $item) {
            $tours[] = TourPackage::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'destination_id' => $destinations[$item['dest'] % count($destinations)]->id,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'duration_days' => $item['duration_days'],
                    'max_people' => $item['max_people'],
                    'includes' => $item['includes'],
                    'is_active' => true,
                ]
            );
        }

        for ($i = count($templates); $i < CambodiaBulkData::COUNT; $i++) {
            $extra = CambodiaBulkData::extraTour($i, $destinations[$i % count($destinations)]->id);
            $tours[] = TourPackage::updateOrCreate(['slug' => $extra['slug']], $extra);
        }

        return $tours;
    }

    private function seedEvents(): void
    {
        $data = [
            ['title' => 'Khmer New Year (Choul Chnam Thmey)', 'slug' => 'khmer-new-year-2026', 'description' => 'Cambodia\'s biggest festival with water fights, games and temple visits.', 'location' => 'Nationwide', 'start_date' => '2026-04-14 00:00:00', 'end_date' => '2026-04-16 23:59:00', 'price' => 0, 'category' => 'Festival', 'featured' => true],
            ['title' => 'Water Festival (Bonn Om Touk)', 'slug' => 'water-festival-2026', 'description' => 'Boat races, illuminated floats and fireworks on the Tonle Sap river.', 'location' => 'Phnom Penh', 'start_date' => '2026-11-05 07:00:00', 'end_date' => '2026-11-07 22:00:00', 'price' => 0, 'category' => 'Festival', 'featured' => true],
            ['title' => 'Pchum Ben Festival', 'slug' => 'pchum-ben-2026', 'description' => 'Ancestors\' Day with offerings at pagodas across the country.', 'location' => 'Nationwide', 'start_date' => '2026-09-22 06:00:00', 'end_date' => '2026-09-24 18:00:00', 'price' => 0, 'category' => 'Festival'],
            ['title' => 'Visak Bochea Day', 'slug' => 'visak-bochea-2026', 'description' => 'Buddha\'s birthday celebrated with candlelit processions at temples.', 'location' => 'Nationwide', 'start_date' => '2026-05-12 18:00:00', 'end_date' => '2026-05-12 23:00:00', 'price' => 0, 'category' => 'Religious'],
            ['title' => 'Angkor Photo Festival', 'slug' => 'angkor-photo-festival-2026', 'description' => 'International photography exhibition and workshops in Siem Reap.', 'location' => 'Siem Reap', 'start_date' => '2026-12-01 09:00:00', 'end_date' => '2026-12-10 21:00:00', 'price' => 15, 'category' => 'Arts', 'featured' => true],
            ['title' => 'Cambodia International Film Festival', 'slug' => 'cambodia-film-festival-2026', 'description' => 'Screenings of local and international films in Phnom Penh.', 'location' => 'Phnom Penh', 'start_date' => '2026-03-15 10:00:00', 'end_date' => '2026-03-22 22:00:00', 'price' => 8, 'category' => 'Arts'],
            ['title' => 'Sea Festival Sihanoukville', 'slug' => 'sea-festival-sihanoukville-2026', 'description' => 'Beach sports, concerts and seafood fairs on the coast.', 'location' => 'Sihanoukville', 'start_date' => '2026-12-20 08:00:00', 'end_date' => '2026-12-22 23:00:00', 'price' => 0, 'category' => 'Festival', 'featured' => true],
            ['title' => 'Royal Ploughing Ceremony', 'slug' => 'royal-ploughing-ceremony-2026', 'description' => 'Ancient ritual predicting the coming harvest season.', 'location' => 'Phnom Penh', 'start_date' => '2026-05-18 07:00:00', 'end_date' => '2026-05-18 12:00:00', 'price' => 0, 'category' => 'Cultural'],
            ['title' => 'Bon Kathen Robes Offering', 'slug' => 'bon-kathen-2026', 'description' => 'Buddhist ceremony offering robes to monks at pagodas.', 'location' => 'Nationwide', 'start_date' => '2026-10-10 06:00:00', 'end_date' => '2026-11-08 18:00:00', 'price' => 0, 'category' => 'Religious'],
            ['title' => 'Siem Reap Gastronomy Week', 'slug' => 'siem-reap-gastronomy-week-2026', 'description' => 'Celebration of Khmer cuisine with chef tables and street food tours.', 'location' => 'Siem Reap', 'start_date' => '2026-07-10 11:00:00', 'end_date' => '2026-07-17 22:00:00', 'price' => 25, 'category' => 'Food', 'featured' => true],
            ['title' => 'Kampot River Festival', 'slug' => 'kampot-river-festival-2026', 'description' => 'Dragon boat races and pepper-themed food stalls along the river.', 'location' => 'Kampot', 'start_date' => '2026-08-15 08:00:00', 'end_date' => '2026-08-17 20:00:00', 'price' => 0, 'category' => 'Festival'],
            ['title' => 'Battambang Circus Show', 'slug' => 'battambang-circus-show-2026', 'description' => 'Phare Ponleu Selpak acrobatic performances by talented youth.', 'location' => 'Battambang', 'start_date' => '2026-06-01 19:00:00', 'end_date' => '2026-06-30 21:00:00', 'price' => 14, 'category' => 'Arts'],
            ['title' => 'Mondulkiri Elephant Day', 'slug' => 'mondulkiri-elephant-day-2026', 'description' => 'Conservation awareness event with ethical elephant experiences.', 'location' => 'Mondulkiri', 'start_date' => '2026-08-12 08:00:00', 'end_date' => '2026-08-12 17:00:00', 'price' => 35, 'category' => 'Nature'],
            ['title' => 'Koh Rong Full Moon Party', 'slug' => 'koh-rong-full-moon-party-2026', 'description' => 'Beach party with fire shows and live DJs under the full moon.', 'location' => 'Koh Rong', 'start_date' => '2026-07-20 20:00:00', 'end_date' => '2026-07-21 04:00:00', 'price' => 10, 'category' => 'Nightlife'],
            ['title' => 'Independence Day Celebration', 'slug' => 'independence-day-2026', 'description' => 'National parade and fireworks marking Cambodia\'s independence.', 'location' => 'Phnom Penh', 'start_date' => '2026-11-09 07:00:00', 'end_date' => '2026-11-09 22:00:00', 'price' => 0, 'category' => 'National', 'featured' => true],
            ['title' => 'Constitution Day', 'slug' => 'constitution-day-2026', 'description' => 'Official holiday commemorating the Cambodian constitution.', 'location' => 'Phnom Penh', 'start_date' => '2026-09-24 08:00:00', 'end_date' => '2026-09-24 17:00:00', 'price' => 0, 'category' => 'National'],
            ['title' => 'King\'s Birthday Celebrations', 'slug' => 'kings-birthday-2026', 'description' => 'Public celebrations honoring His Majesty the King of Cambodia.', 'location' => 'Phnom Penh', 'start_date' => '2026-05-14 08:00:00', 'end_date' => '2026-05-16 20:00:00', 'price' => 0, 'category' => 'National'],
            ['title' => 'Angkor Marathon', 'slug' => 'angkor-marathon-2026', 'description' => 'International marathon through the Angkor temple complex.', 'location' => 'Siem Reap', 'start_date' => '2026-08-03 05:00:00', 'end_date' => '2026-08-03 12:00:00', 'price' => 65, 'category' => 'Sports', 'featured' => true],
            ['title' => 'Kep Seafood & Pepper Fair', 'slug' => 'kep-seafood-pepper-fair-2026', 'description' => 'Coastal food fair celebrating Kep crab and Kampot pepper.', 'location' => 'Kep', 'start_date' => '2026-11-28 10:00:00', 'end_date' => '2026-11-30 20:00:00', 'price' => 5, 'category' => 'Food'],
            ['title' => 'River Festival Kampong Cham', 'slug' => 'river-festival-kampong-cham-2026', 'description' => 'Boat races and cultural performances on the Mekong river.', 'location' => 'Kampong Cham', 'start_date' => '2026-03-08 07:00:00', 'end_date' => '2026-03-10 21:00:00', 'price' => 0, 'category' => 'Festival'],
        ];

        foreach ($data as $i => $item) {
            Event::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['image_path' => 'https://picsum.photos/id/' . (200 + ($i % 80)) . '/800/500'])
            );
        }

        for ($i = count($data); $i < CambodiaBulkData::COUNT; $i++) {
            $event = CambodiaBulkData::extraEvent($i);
            Event::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }

    private function seedUsers(Role $userRole, User $admin): array
    {
        $firstNames = CambodiaBulkData::firstNames();
        $lastNames = CambodiaBulkData::lastNames();
        $locations = array_column(CambodiaBulkData::locations(), 0);

        $users = [$admin];

        for ($i = 0; $i < CambodiaBulkData::COUNT - 1; $i++) {
            $name = $i === 0
                ? 'Visitor Demo'
                : $firstNames[$i % count($firstNames)] . ' ' . $lastNames[$i % count($lastNames)];
            $email = $i === 0 ? 'visitor@example.com' : 'tourist' . $i . '@example.com';

            $users[] = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'password123',
                    'role_id' => $userRole->id,
                    'phone' => '+855 ' . rand(10, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                    'address' => $locations[$i % count($locations)] . ', Cambodia',
                    'is_active' => true,
                ]
            );
        }

        return $users;
    }

    private function seedReviews(array $users, array $destinations, array $hotels, array $restaurants, array $tours): void
    {
        $comments = CambodiaBulkData::reviewComments();

        $reviewables = [
            ['type' => Destination::class, 'items' => $destinations],
            ['type' => Hotel::class, 'items' => $hotels],
            ['type' => Restaurant::class, 'items' => $restaurants],
            ['type' => TourPackage::class, 'items' => $tours],
        ];

        for ($i = 0; $i < CambodiaBulkData::COUNT; $i++) {
            $group = $reviewables[$i % 4];
            $item = $group['items'][$i % count($group['items'])];
            $user = $users[($i % (count($users) - 1)) + 1];

            Review::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'reviewable_id' => $item->id,
                    'reviewable_type' => $group['type'],
                ],
                [
                    'rating' => ($i % 5) + 1,
                    'comment' => $comments[$i % count($comments)],
                    'is_approved' => $i % 4 !== 3,
                ]
            );
        }
    }

    private function seedFavorites(array $users, array $destinations): void
    {
        for ($i = 0; $i < CambodiaBulkData::COUNT; $i++) {
            $user = $users[($i % (count($users) - 1)) + 1];
            $destination = $destinations[$i % count($destinations)];

            Favorite::updateOrCreate(
                ['user_id' => $user->id, 'destination_id' => $destination->id]
            );
        }
    }

    private function seedBookings(array $users, array $tours): array
    {
        $statuses = ['pending', 'confirmed', 'confirmed', 'confirmed', 'cancelled', 'completed'];
        $bookings = [];

        for ($i = 0; $i < CambodiaBulkData::COUNT; $i++) {
            $user = $users[($i % (count($users) - 1)) + 1];
            $tour = $tours[$i % count($tours)];
            $numPeople = ($i % 4) + 1;
            $total = $tour->price * $numPeople;

            $bookings[] = Booking::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'tour_package_id' => $tour->id,
                    'booking_date' => now()->addDays(5 + $i)->toDateString(),
                ],
                [
                    'num_people' => $numPeople,
                    'total_amount' => $total,
                    'status' => $statuses[$i % count($statuses)],
                    'notes' => $i % 3 === 0 ? 'Vegetarian meals preferred' : null,
                ]
            );
        }

        return $bookings;
    }

    private function seedPayments(array $users, array $bookings): void
    {
        $methods = ['cash', 'card', 'aba_pay', 'wing', 'cash'];
        $statuses = ['paid', 'paid', 'paid', 'pending', 'paid'];

        foreach ($bookings as $i => $booking) {
            Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'user_id' => $booking->user_id,
                    'amount' => $booking->total_amount,
                    'method' => $methods[$i % count($methods)],
                    'status' => $statuses[$i % count($statuses)],
                    'transaction_id' => 'TXN-' . Str::upper(Str::random(10)),
                ]
            );
        }
    }

    private function seedHotelBookings(array $users, array $hotels): void
    {
        $statuses = ['pending', 'confirmed', 'confirmed', 'confirmed', 'cancelled'];

        for ($i = 0; $i < CambodiaBulkData::COUNT; $i++) {
            $user = $users[($i % (count($users) - 1)) + 1];
            $hotel = $hotels[$i % count($hotels)];
            $checkIn = now()->addDays(10 + $i);
            $nights = ($i % 5) + 1;
            $guests = ($i % 3) + 1;

            HotelBooking::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'hotel_id' => $hotel->id,
                    'check_in' => $checkIn->toDateString(),
                ],
                [
                    'check_out' => $checkIn->copy()->addDays($nights)->toDateString(),
                    'guests' => $guests,
                    'total_price' => $hotel->price_per_night * $nights,
                    'status' => $statuses[$i % count($statuses)],
                    'special_requests' => $i % 4 === 0 ? 'Late check-in requested' : null,
                ]
            );
        }
    }

    private function seedContactMessages(): void
    {
        $subjects = CambodiaBulkData::contactSubjects();

        for ($i = 0; $i < CambodiaBulkData::COUNT; $i++) {
            $subject = $subjects[$i % count($subjects)] . ' #' . ($i + 1);
            ContactMessage::updateOrCreate(
                ['email' => 'inquiry' . $i . '@example.com', 'subject' => $subject],
                [
                    'name' => 'Inquirer ' . ($i + 1),
                    'message' => 'Hello, I would like more information about ' . strtolower($subject) . '. Please contact me at your earliest convenience. Thank you!',
                    'is_read' => $i % 3 === 0,
                ]
            );
        }
    }
}