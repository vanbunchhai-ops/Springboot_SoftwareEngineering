package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import com.kingdomofwonder.entity.Restaurant;
import com.kingdomofwonder.service.RestaurantService;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;

@RestController
@RequestMapping("/api/restaurants")
public class RestaurantController {

    private final RestaurantService service;

    public RestaurantController(RestaurantService service) {
        this.service = service;
    }

    @GetMapping
    public ApiResponse<List<Restaurant>> list() {
        return ApiResponse.ok(service.findAll());
    }

    @GetMapping("/{id}")
    public ApiResponse<Restaurant> get(@PathVariable Long id) {
        return ApiResponse.ok(service.findById(id));
    }

    @PostMapping
    public ApiResponse<Restaurant> create(@Valid @RequestBody Restaurant restaurant) {
        return ApiResponse.ok("Created", service.create(restaurant));
    }

    @PutMapping("/{id}")
    public ApiResponse<Restaurant> update(@PathVariable Long id, @Valid @RequestBody Restaurant restaurant) {
        return ApiResponse.ok("Updated", service.update(id, restaurant));
    }

    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        service.delete(id);
        return ApiResponse.ok("Deleted", null);
    }
}