package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import com.kingdomofwonder.entity.Booking;
import com.kingdomofwonder.service.BookingService;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/bookings")
public class BookingController {

    private final BookingService service;

    public BookingController(BookingService service) {
        this.service = service;
    }

    @GetMapping
    public ApiResponse<List<Booking>> list(@RequestParam(required = false) Long userId) {
        if (userId != null) {
            return ApiResponse.ok(service.findByUserId(userId));
        }
        return ApiResponse.ok(service.findAll());
    }

    @GetMapping("/{id}")
    public ApiResponse<Booking> get(@PathVariable Long id) {
        return ApiResponse.ok(service.findById(id));
    }

    @PostMapping
    public ApiResponse<Booking> create(@Valid @RequestBody Booking booking) {
        return ApiResponse.ok("Created", service.create(booking));
    }

    @PatchMapping("/{id}/status")
    public ApiResponse<Booking> updateStatus(@PathVariable Long id, @RequestBody Map<String, String> body) {
        return ApiResponse.ok("Updated", service.updateStatus(id, body.get("status")));
    }

    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        service.delete(id);
        return ApiResponse.ok("Deleted", null);
    }
}