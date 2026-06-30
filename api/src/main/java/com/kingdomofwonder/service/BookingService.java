package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.Booking;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.BookingRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class BookingService {

    private final BookingRepository repository;

    public BookingService(BookingRepository repository) {
        this.repository = repository;
    }

    public List<Booking> findAll() {
        return repository.findAll();
    }

    public Booking findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Booking not found: " + id));
    }

    public List<Booking> findByUserId(Long userId) {
        return repository.findByUserId(userId);
    }

    public Booking create(Booking booking) {
        return repository.save(booking);
    }

    public Booking updateStatus(Long id, String status) {
        Booking booking = findById(id);
        booking.setStatus(status);
        return repository.save(booking);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}