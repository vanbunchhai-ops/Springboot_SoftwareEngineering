package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import com.kingdomofwonder.entity.TourPackage;
import com.kingdomofwonder.service.TourPackageService;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;

@RestController
@RequestMapping("/api/tours")
public class TourPackageController {

    private final TourPackageService service;

    public TourPackageController(TourPackageService service) {
        this.service = service;
    }

    @GetMapping
    public ApiResponse<List<TourPackage>> list(@RequestParam(required = false) Boolean active) {
        if (Boolean.TRUE.equals(active)) {
            return ApiResponse.ok(service.findActive());
        }
        return ApiResponse.ok(service.findAll());
    }

    @GetMapping("/{id}")
    public ApiResponse<TourPackage> get(@PathVariable Long id) {
        return ApiResponse.ok(service.findById(id));
    }

    @PostMapping
    public ApiResponse<TourPackage> create(@Valid @RequestBody TourPackage tourPackage) {
        return ApiResponse.ok("Created", service.create(tourPackage));
    }

    @PutMapping("/{id}")
    public ApiResponse<TourPackage> update(@PathVariable Long id, @Valid @RequestBody TourPackage tourPackage) {
        return ApiResponse.ok("Updated", service.update(id, tourPackage));
    }

    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        service.delete(id);
        return ApiResponse.ok("Deleted", null);
    }
}