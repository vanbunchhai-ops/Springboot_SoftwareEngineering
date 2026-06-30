package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.Destination;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.DestinationRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class DestinationService {

    private final DestinationRepository repository;

    public DestinationService(DestinationRepository repository) {
        this.repository = repository;
    }

    public List<Destination> findAll() {
        return repository.findAll();
    }

    public List<Destination> findFeatured() {
        return repository.findByFeaturedTrue();
    }

    public Destination findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Destination not found: " + id));
    }

    public Destination findBySlug(String slug) {
        return repository.findBySlug(slug)
                .orElseThrow(() -> new ResourceNotFoundException("Destination not found: " + slug));
    }

    public Destination create(Destination destination) {
        return repository.save(destination);
    }

    public Destination update(Long id, Destination updated) {
        Destination existing = findById(id);
        existing.setName(updated.getName());
        existing.setSlug(updated.getSlug());
        existing.setDescription(updated.getDescription());
        existing.setLocation(updated.getLocation());
        existing.setRegion(updated.getRegion());
        existing.setLatitude(updated.getLatitude());
        existing.setLongitude(updated.getLongitude());
        existing.setBestTimeToVisit(updated.getBestTimeToVisit());
        existing.setEntryFee(updated.getEntryFee());
        existing.setOpeningHours(updated.getOpeningHours());
        existing.setFeatured(updated.getFeatured());
        existing.setHighlights(updated.getHighlights());
        return repository.save(existing);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}