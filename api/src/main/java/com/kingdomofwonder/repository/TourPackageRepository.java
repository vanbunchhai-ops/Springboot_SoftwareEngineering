package com.kingdomofwonder.repository;

import com.kingdomofwonder.entity.TourPackage;
import org.springframework.data.jpa.repository.JpaRepository;

import java.util.List;
import java.util.Optional;

public interface TourPackageRepository extends JpaRepository<TourPackage, Long> {
    Optional<TourPackage> findBySlug(String slug);
    List<TourPackage> findByIsActiveTrue();
}