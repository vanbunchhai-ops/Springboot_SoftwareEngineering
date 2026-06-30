package com.kingdomofwonder.repository;

import com.kingdomofwonder.entity.Restaurant;
import org.springframework.data.jpa.repository.JpaRepository;

import java.util.List;
import java.util.Optional;

public interface RestaurantRepository extends JpaRepository<Restaurant, Long> {
    Optional<Restaurant> findBySlug(String slug);
    List<Restaurant> findByFeaturedTrue();
}