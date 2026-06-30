package com.kingdomofwonder.config;

import com.kingdomofwonder.entity.*;
import com.kingdomofwonder.repository.*;
import org.springframework.boot.CommandLineRunner;
import org.springframework.boot.autoconfigure.condition.ConditionalOnProperty;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.LocalDateTime;

@Configuration
public class DataSeeder {

    @Bean
    @ConditionalOnProperty(name = "app.seed.enabled", havingValue = "true", matchIfMissing = true)
    CommandLineRunner seedData(
            DestinationRepository destinationRepository,
            TourPackageRepository tourPackageRepository,
            HotelRepository hotelRepository,
            RestaurantRepository restaurantRepository,
            EventRepository eventRepository,
            UserRepository userRepository,
            BookingRepository bookingRepository) {

        return args -> {
            if (destinationRepository.count() > 0) {
                return;
            }

            Destination angkor = createDestination(destinationRepository,
                    "Angkor Wat", "angkor-wat",
                    "The largest religious monument in the world and a UNESCO World Heritage Site.",
                    "Siem Reap", "Northwest", true, new BigDecimal("37.00"));

            Destination palace = createDestination(destinationRepository,
                    "Phnom Penh Royal Palace", "phnom-penh-royal-palace",
                    "Official residence of the King with beautiful Khmer architecture.",
                    "Phnom Penh", "Central", true, new BigDecimal("10.00"));

            createDestination(destinationRepository,
                    "Sihanoukville Beaches", "sihanoukville-beaches",
                    "Cambodia's premier beach destination on the Gulf of Thailand.",
                    "Sihanoukville", "South", true, BigDecimal.ZERO);

            TourPackage angkorTour = new TourPackage();
            angkorTour.setName("Angkor Sunrise Explorer");
            angkorTour.setSlug("angkor-sunrise-explorer");
            angkorTour.setDestination(angkor);
            angkorTour.setDescription("3-day guided tour of Angkor temples with sunrise at Angkor Wat.");
            angkorTour.setPrice(new BigDecimal("299.00"));
            angkorTour.setDurationDays(3);
            angkorTour.setMaxPeople(12);
            angkorTour.setIncludes("Guide, Transport, Breakfast");
            angkorTour.setIsActive(true);
            tourPackageRepository.save(angkorTour);

            TourPackage cityTour = new TourPackage();
            cityTour.setName("Phnom Penh Heritage Tour");
            cityTour.setSlug("phnom-penh-heritage-tour");
            cityTour.setDestination(palace);
            cityTour.setDescription("Full-day city tour covering Royal Palace, Silver Pagoda and riverside.");
            cityTour.setPrice(new BigDecimal("89.00"));
            cityTour.setDurationDays(1);
            cityTour.setMaxPeople(15);
            cityTour.setIncludes("Guide, Transport, Lunch");
            cityTour.setIsActive(true);
            tourPackageRepository.save(cityTour);

            Hotel raffles = new Hotel();
            raffles.setName("Raffles Hotel Le Royal");
            raffles.setSlug("raffles-hotel-le-royal");
            raffles.setLocation("Phnom Penh");
            raffles.setDescription("Historic luxury hotel in the heart of Phnom Penh.");
            raffles.setPricePerNight(new BigDecimal("250.00"));
            raffles.setStars(5);
            raffles.setAmenities("WiFi,Pool,Spa,Restaurant");
            raffles.setFeatured(true);
            hotelRepository.save(raffles);

            Hotel angkorResort = new Hotel();
            angkorResort.setName("Angkor Village Resort");
            angkorResort.setSlug("angkor-village-resort");
            angkorResort.setLocation("Siem Reap");
            angkorResort.setDescription("Boutique resort near Angkor temples with Khmer-style villas.");
            angkorResort.setPricePerNight(new BigDecimal("120.00"));
            angkorResort.setStars(4);
            angkorResort.setAmenities("WiFi,Pool,Restaurant,Spa");
            angkorResort.setFeatured(true);
            hotelRepository.save(angkorResort);

            Restaurant malis = new Restaurant();
            malis.setName("Malis Restaurant");
            malis.setSlug("malis-restaurant");
            malis.setLocation("Phnom Penh");
            malis.setCuisineType("Khmer");
            malis.setDescription("Upscale Cambodian cuisine celebrating traditional flavors.");
            malis.setPriceRange("$$$");
            malis.setFeatured(true);
            restaurantRepository.save(malis);

            Restaurant sugarPalm = new Restaurant();
            sugarPalm.setName("Sugar Palm");
            sugarPalm.setSlug("sugar-palm");
            sugarPalm.setLocation("Siem Reap");
            sugarPalm.setCuisineType("Khmer");
            sugarPalm.setDescription("Popular Siem Reap restaurant serving authentic Khmer dishes.");
            sugarPalm.setPriceRange("$$");
            sugarPalm.setFeatured(true);
            restaurantRepository.save(sugarPalm);

            Event waterFestival = new Event();
            waterFestival.setTitle("Bon Om Touk - Water Festival");
            waterFestival.setSlug("bon-om-touk-water-festival");
            waterFestival.setDescription("Annual boat racing festival on the Tonle Sap and Mekong rivers.");
            waterFestival.setLocation("Phnom Penh");
            waterFestival.setStartDate(LocalDateTime.of(2026, 11, 15, 8, 0));
            waterFestival.setEndDate(LocalDateTime.of(2026, 11, 17, 20, 0));
            waterFestival.setPrice(BigDecimal.ZERO);
            waterFestival.setCategory("Festival");
            waterFestival.setFeatured(true);
            eventRepository.save(waterFestival);

            Event khmerNewYear = new Event();
            khmerNewYear.setTitle("Khmer New Year Celebration");
            khmerNewYear.setSlug("khmer-new-year");
            khmerNewYear.setDescription("Traditional Cambodian New Year with games, music and ceremonies.");
            khmerNewYear.setLocation("Nationwide");
            khmerNewYear.setStartDate(LocalDateTime.of(2026, 4, 14, 0, 0));
            khmerNewYear.setEndDate(LocalDateTime.of(2026, 4, 16, 23, 59));
            khmerNewYear.setPrice(BigDecimal.ZERO);
            khmerNewYear.setCategory("Cultural");
            khmerNewYear.setFeatured(true);
            eventRepository.save(khmerNewYear);

            User admin = new User();
            admin.setName("Admin Cambodia");
            admin.setEmail("admin@cambodiatourism.test");
            admin.setPassword("admin123");
            admin.setRole("admin");
            admin.setPhone("+855 12 345 678");
            admin.setAddress("Phnom Penh, Cambodia");
            userRepository.save(admin);

            User visitor = new User();
            visitor.setName("Visitor Example");
            visitor.setEmail("visitor@example.com");
            visitor.setPassword("visitor123");
            visitor.setRole("user");
            visitor.setPhone("+855 98 765 432");
            userRepository.save(visitor);

            Booking booking = new Booking();
            booking.setUser(visitor);
            booking.setTourPackage(angkorTour);
            booking.setBookingDate(LocalDate.now().plusDays(14));
            booking.setNumPeople(2);
            booking.setTotalAmount(new BigDecimal("598.00"));
            booking.setStatus("confirmed");
            bookingRepository.save(booking);
        };
    }

    private Destination createDestination(
            DestinationRepository repository,
            String name, String slug, String description,
            String location, String region, boolean featured, BigDecimal entryFee) {

        Destination destination = new Destination();
        destination.setName(name);
        destination.setSlug(slug);
        destination.setDescription(description);
        destination.setLocation(location);
        destination.setRegion(region);
        destination.setFeatured(featured);
        destination.setEntryFee(entryFee);
        destination.setBestTimeToVisit("November - March");
        return repository.save(destination);
    }
}