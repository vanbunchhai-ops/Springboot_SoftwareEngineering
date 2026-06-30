package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import com.kingdomofwonder.entity.Hotel;
import com.kingdomofwonder.service.HotelService;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;

@RestController
@RequestMapping("/api/hotels")
public class HotelController {

    private final HotelService service;

    public HotelController(HotelService service) {
        this.service = service;
    }

    @GetMapping
    public ApiResponse<List<Hotel>> list() {
        return ApiResponse.ok(service.findAll());
    }

    @GetMapping("/{id}")
    public ApiResponse<Hotel> get(@PathVariable Long id) {
        return ApiResponse.ok(service.findById(id));
    }

    @PostMapping
    public ApiResponse<Hotel> create(@Valid @RequestBody Hotel hotel) {
        return ApiResponse.ok("Created", service.create(hotel));
    }

    @PutMapping("/{id}")
    public ApiResponse<Hotel> update(@PathVariable Long id, @Valid @RequestBody Hotel hotel) {
        return ApiResponse.ok("Updated", service.update(id, hotel));
    }

    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        service.delete(id);
        return ApiResponse.ok("Deleted", null);
    }
}