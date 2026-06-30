package com.kingdomofwonder.controller;

import com.kingdomofwonder.dto.ApiResponse;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;

import java.util.HashMap;
import java.util.Map;

@RestController
public class HealthController {

    @GetMapping("/api/health")
    public ApiResponse<Map<String, String>> health() {
        Map<String, String> info = new HashMap<String, String>();
        info.put("status", "UP");
        info.put("project", "Kingdom of Wonder - Cambodia Tourism API");
        info.put("stack", "Spring Boot + MySQL + RESTful");
        return ApiResponse.ok(info);
    }
}