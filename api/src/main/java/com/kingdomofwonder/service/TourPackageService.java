package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.TourPackage;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.TourPackageRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class TourPackageService {

    private final TourPackageRepository repository;

    public TourPackageService(TourPackageRepository repository) {
        this.repository = repository;
    }

    public List<TourPackage> findAll() {
        return repository.findAll();
    }

    public List<TourPackage> findActive() {
        return repository.findByIsActiveTrue();
    }

    public TourPackage findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Tour package not found: " + id));
    }

    public TourPackage create(TourPackage tourPackage) {
        return repository.save(tourPackage);
    }

    public TourPackage update(Long id, TourPackage updated) {
        TourPackage existing = findById(id);
        existing.setName(updated.getName());
        existing.setSlug(updated.getSlug());
        existing.setDestination(updated.getDestination());
        existing.setDescription(updated.getDescription());
        existing.setPrice(updated.getPrice());
        existing.setDurationDays(updated.getDurationDays());
        existing.setMaxPeople(updated.getMaxPeople());
        existing.setIncludes(updated.getIncludes());
        existing.setItinerary(updated.getItinerary());
        existing.setAvailableFrom(updated.getAvailableFrom());
        existing.setAvailableTo(updated.getAvailableTo());
        existing.setIsActive(updated.getIsActive());
        return repository.save(existing);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}