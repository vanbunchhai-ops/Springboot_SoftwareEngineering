package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.Hotel;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.HotelRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class HotelService {

    private final HotelRepository repository;

    public HotelService(HotelRepository repository) {
        this.repository = repository;
    }

    public List<Hotel> findAll() {
        return repository.findAll();
    }

    public Hotel findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Hotel not found: " + id));
    }

    public Hotel create(Hotel hotel) {
        return repository.save(hotel);
    }

    public Hotel update(Long id, Hotel updated) {
        Hotel existing = findById(id);
        existing.setName(updated.getName());
        existing.setSlug(updated.getSlug());
        existing.setLocation(updated.getLocation());
        existing.setDescription(updated.getDescription());
        existing.setPricePerNight(updated.getPricePerNight());
        existing.setStars(updated.getStars());
        existing.setAmenities(updated.getAmenities());
        existing.setPhone(updated.getPhone());
        existing.setEmail(updated.getEmail());
        existing.setWebsite(updated.getWebsite());
        existing.setLatitude(updated.getLatitude());
        existing.setLongitude(updated.getLongitude());
        existing.setFeatured(updated.getFeatured());
        return repository.save(existing);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}