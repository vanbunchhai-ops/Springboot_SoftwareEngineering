package com.kingdomofwonder.repository;

import com.kingdomofwonder.entity.Hotel;
import org.springframework.data.jpa.repository.JpaRepository;

import java.util.List;
import java.util.Optional;

public interface HotelRepository extends JpaRepository<Hotel, Long> {
    Optional<Hotel> findBySlug(String slug);
    List<Hotel> findByFeaturedTrue();
}