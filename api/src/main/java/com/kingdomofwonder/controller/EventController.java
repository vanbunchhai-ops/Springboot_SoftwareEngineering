package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import com.kingdomofwonder.entity.Event;
import com.kingdomofwonder.service.EventService;
import org.springframework.web.bind.annotation.*;

import javax.validation.Valid;
import java.util.List;

@RestController
@RequestMapping("/api/events")
public class EventController {

    private final EventService service;

    public EventController(EventService service) {
        this.service = service;
    }

    @GetMapping
    public ApiResponse<List<Event>> list() {
        return ApiResponse.ok(service.findAll());
    }

    @GetMapping("/{id}")
    public ApiResponse<Event> get(@PathVariable Long id) {
        return ApiResponse.ok(service.findById(id));
    }

    @PostMapping
    public ApiResponse<Event> create(@Valid @RequestBody Event event) {
        return ApiResponse.ok("Created", service.create(event));
    }

    @PutMapping("/{id}")
    public ApiResponse<Event> update(@PathVariable Long id, @Valid @RequestBody Event event) {
        return ApiResponse.ok("Updated", service.update(id, event));
    }

    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        service.delete(id);
        return ApiResponse.ok("Deleted", null);
    }
}