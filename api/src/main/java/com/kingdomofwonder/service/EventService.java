package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.Event;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.EventRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class EventService {

    private final EventRepository repository;

    public EventService(EventRepository repository) {
        this.repository = repository;
    }

    public List<Event> findAll() {
        return repository.findAll();
    }

    public Event findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Event not found: " + id));
    }

    public Event create(Event event) {
        return repository.save(event);
    }

    public Event update(Long id, Event updated) {
        Event existing = findById(id);
        existing.setTitle(updated.getTitle());
        existing.setSlug(updated.getSlug());
        existing.setDescription(updated.getDescription());
        existing.setLocation(updated.getLocation());
        existing.setStartDate(updated.getStartDate());
        existing.setEndDate(updated.getEndDate());
        existing.setPrice(updated.getPrice());
        existing.setCategory(updated.getCategory());
        existing.setImagePath(updated.getImagePath());
        existing.setFeatured(updated.getFeatured());
        return repository.save(existing);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}