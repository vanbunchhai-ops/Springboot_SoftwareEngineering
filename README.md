# Kingdom of Wonder – Unified Tourism Platform

One project: **Laravel** (web) + **Spring Boot** (REST API) + **MySQL** (Docker).

## Structure
- `app/` — Laravel frontend
- `api/` — Spring Boot REST API
- `docker-compose.yml` — runs everything + stores data

## Quick Start
docker compose up --build

| Service | URL |
|---------|-----|
| Website | http://localhost:8000 |
| API Bridge | http://localhost:8000/developer/api |
| REST API | http://localhost:8081/api/health |
| MySQL | localhost:3307 |

Data persists in Docker volume `kingdom-of-wonder-mysql-data`.

## Assignment Docs
- docs/01-GIT-AND-AGILE.md
- docs/02-DOCKER-AND-KUBERNETES.md
- docs/03-JIRA.md
- docs/04-SPRING-BOOT-REST-API.md
