# 4. Project: Spring Boot, MySQL and RESTful API

## Overview
**Kingdom of Wonder** – Cambodia Tourism Management REST API

Located in `api/` folder inside Kingdom of Wonder:
- **Spring Boot 2.7** (Java 8+)
- **MySQL 8**
- **RESTful JSON API**

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/health` | Health check |
| GET | `/api/destinations` | List all destinations |
| GET | `/api/destinations?featured=true` | Featured destinations |
| GET | `/api/destinations/{id}` | Get destination by ID |
| GET | `/api/destinations/slug/{slug}` | Get by slug |
| POST | `/api/destinations` | Create destination |
| PUT | `/api/destinations/{id}` | Update destination |
| DELETE | `/api/destinations/{id}` | Delete destination |
| GET | `/api/tours` | List tour packages |
| GET | `/api/tours?active=true` | Active tours only |
| POST/PUT/DELETE | `/api/tours/{id}` | CRUD tours |
| GET/POST/PUT/DELETE | `/api/hotels/{id}` | Hotel CRUD |
| GET/POST/PUT/DELETE | `/api/restaurants/{id}` | Restaurant CRUD |
| GET/POST/PUT/DELETE | `/api/events/{id}` | Event CRUD |
| GET/POST/PUT/DELETE | `/api/users/{id}` | User CRUD |
| GET/POST/DELETE | `/api/bookings/{id}` | Booking CRUD |
| PATCH | `/api/bookings/{id}/status` | Update booking status |

## Response format
```json
{
  "success": true,
  "message": "OK",
  "data": [ ... ]
}
```

## Local setup (without Docker)

### 1. Create MySQL database
```sql
CREATE DATABASE cambodia_tourism;
```

### 2. Configure `application.properties`
```properties
spring.datasource.username=root
spring.datasource.password=your_password
```

### 3. Build and run
```bash
./mvnw spring-boot:run
# or on Windows:
mvnw.cmd spring-boot:run
```

### 4. Test
```bash
curl http://localhost:8080/api/health
curl http://localhost:8080/api/destinations
curl http://localhost:8080/api/tours
```

## Demo data (auto-seeded)
- **Admin**: `admin@cambodiatourism.test` / `admin123`
- **User**: `visitor@example.com` / `visitor123`
- Sample destinations: Angkor Wat, Royal Palace, Sihanoukville
- Sample tours, hotels, restaurants, events, bookings

## Project structure
```
api/src/main/java/com/kingdomofwonder/
├── CambodiaTourismApplication.java
├── config/          # DataSeeder, CORS
├── controller/      # REST controllers
├── dto/             # ApiResponse wrapper
├── entity/          # JPA entities
├── exception/       # Error handling
├── repository/      # Spring Data JPA
└── service/         # Business logic
```