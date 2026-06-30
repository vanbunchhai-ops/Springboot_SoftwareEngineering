package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.Restaurant;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.RestaurantRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class RestaurantService {

    private final RestaurantRepository repository;

    public RestaurantService(RestaurantRepository repository) {
        this.repository = repository;
    }

    public List<Restaurant> findAll() {
        return repository.findAll();
    }

    public Restaurant findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Restaurant not found: " + id));
    }

    public Restaurant create(Restaurant restaurant) {
        return repository.save(restaurant);
    }

    public Restaurant update(Long id, Restaurant updated) {
        Restaurant existing = findById(id);
        existing.setName(updated.getName());
        existing.setSlug(updated.getSlug());
        existing.setLocation(updated.getLocation());
        existing.setCuisineType(updated.getCuisineType());
        existing.setDescription(updated.getDescription());
        existing.setPriceRange(updated.getPriceRange());
        existing.setOpeningHours(updated.getOpeningHours());
        existing.setPhone(updated.getPhone());
        existing.setEmail(updated.getEmail());
        existing.setLatitude(updated.getLatitude());
        existing.setLongitude(updated.getLongitude());
        existing.setFeatured(updated.getFeatured());
        return repository.save(existing);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}