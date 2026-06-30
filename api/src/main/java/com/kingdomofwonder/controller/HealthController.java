package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;

import java.util.Arrays;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

@RestController
public class HealthController {

    private static final List<String> ENDPOINTS = Arrays.asList(
            "GET  /api/health",
            "GET  /api/destinations",
            "GET  /api/destinations/{id}",
            "GET  /api/destinations/slug/{slug}",
            "GET  /api/tours",
            "GET  /api/tours/{id}",
            "GET  /api/hotels",
            "GET  /api/hotels/{id}",
            "GET  /api/restaurants",
            "GET  /api/restaurants/{id}",
            "GET  /api/events",
            "GET  /api/events/{id}",
            "GET  /api/users",
            "GET  /api/users/{id}",
            "GET  /api/bookings",
            "GET  /api/bookings/{id}"
    );

    @GetMapping("/")
    public ApiResponse<Map<String, Object>> root() {
        Map<String, Object> info = new HashMap<String, Object>();
        info.put("status", "UP");
        info.put("project", "Kingdom of Wonder - Cambodia Tourism API");
        info.put("stack", "Spring Boot + MySQL + RESTful");
        info.put("message", "Welcome to the Kingdom of Wonder REST API");
        info.put("endpoints", ENDPOINTS);
        return ApiResponse.ok(info);
    }

    @GetMapping("/api/health")
    public ApiResponse<Map<String, String>> health() {
        Map<String, String> info = new HashMap<String, String>();
        info.put("status", "UP");
        info.put("project", "Kingdom of Wonder - Cambodia Tourism API");
        info.put("stack", "Spring Boot + MySQL + RESTful");
        return ApiResponse.ok(info);
    }
}