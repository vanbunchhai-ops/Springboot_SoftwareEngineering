# 2. Using Docker and Kubernetes

## One Project — Kingdom of Wonder

Everything runs from a **single folder**:

```
Kingdom of Wonder/
├── app/              Laravel web (PHP)
├── api/              Spring Boot REST API (Java)
├── docker-compose.yml
└── database/seeders/ Tourism data (Laravel seeds MySQL)
```

## Docker (Recommended)

```bash
cd "Kingdom of Wonder"
docker compose up --build
```

Or double-click **`run-docker.bat`**

### Services
| Service | URL | Role |
|---------|-----|------|
| **web** | http://localhost:8000 | Laravel tourism website |
| **api** | http://localhost:8081/api/health | Spring Boot REST API |
| **mysql** | localhost:3307 | Persistent data storage |
| **API Bridge** | http://localhost:8000/developer/api | Connection status |

### Data Storage
- MySQL data is stored in Docker volume: `kingdom-of-wonder-mysql-data`
- Laravel **migrates + seeds** all tourism data on startup
- Spring Boot API **reads the same database** (no duplicate seed)

### Stop (keep data)
```bash
docker compose down
```

### Stop and remove data
```bash
docker compose down -v
```

---

## Kubernetes

Manifests in `k8s/` folder.

```bash
docker build -t kingdom-of-wonder-web:1.0.0 .
docker build -t kingdom-of-wonder-api:1.0.0 ./api

kubectl apply -f k8s/
```

### Architecture
```
[Browser] → [Laravel :8000] ──→ [Spring Boot API :8081]
                │                        │
                └──── MySQL (persistent volume) ────┘
```