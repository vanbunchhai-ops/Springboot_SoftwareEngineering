package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import com.kingdomofwonder.entity.Destination;
import com.kingdomofwonder.service.DestinationService;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;

@RestController
@RequestMapping("/api/destinations")
public class DestinationController {

    private final DestinationService service;

    public DestinationController(DestinationService service) {
        this.service = service;
    }

    @GetMapping
    public ApiResponse<List<Destination>> list(@RequestParam(required = false) Boolean featured) {
        if (Boolean.TRUE.equals(featured)) {
            return ApiResponse.ok(service.findFeatured());
        }
        return ApiResponse.ok(service.findAll());
    }

    @GetMapping("/{id}")
    public ApiResponse<Destination> get(@PathVariable Long id) {
        return ApiResponse.ok(service.findById(id));
    }

    @GetMapping("/slug/{slug}")
    public ApiResponse<Destination> getBySlug(@PathVariable String slug) {
        return ApiResponse.ok(service.findBySlug(slug));
    }

    @PostMapping
    public ApiResponse<Destination> create(@Valid @RequestBody Destination destination) {
        return ApiResponse.ok("Created", service.create(destination));
    }

    @PutMapping("/{id}")
    public ApiResponse<Destination> update(@PathVariable Long id, @Valid @RequestBody Destination destination) {
        return ApiResponse.ok("Updated", service.update(id, destination));
    }

    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        service.delete(id);
        return ApiResponse.ok("Deleted", null);
    }
}