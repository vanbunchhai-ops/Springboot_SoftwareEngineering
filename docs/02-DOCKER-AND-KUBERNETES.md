# 2. Using Docker and Kubernetes

## Full Stack (Recommended)

Run **everything** from Kingdom of Wonder:

```bash
cd "Kingdom of Wonder"
docker compose up --build
```

Or double-click **`run-docker.bat`**

### Services
| Service | URL | Description |
|---------|-----|-------------|
| **web** (Laravel) | http://localhost:8000 | Tourism website UI |
| **api** (Spring Boot) | http://localhost:8080/api/health | REST API |
| **mysql** | localhost:3307 | Shared MySQL database |
| **API Bridge** | http://localhost:8000/developer/api | Connection status page |

### Test
```bash
curl http://localhost:8000/developer/api
curl http://localhost:8080/api/destinations
```

### Stop
```bash
docker compose down
```

---

## Spring Boot API Only

```bash
cd ../cambodia_tourism
docker compose up --build
```

---

## Kubernetes

Manifests are in `k8s/` folder.

```bash
docker build -t kingdom-of-wonder-api:1.0.0 ../cambodia_tourism
docker build -t kingdom-of-wonder-web:1.0.0 .

kubectl apply -f k8s/namespace.yaml
kubectl apply -f k8s/secret.yaml
kubectl apply -f k8s/configmap.yaml
kubectl apply -f k8s/mysql-deployment.yaml
kubectl apply -f k8s/mysql-service.yaml
kubectl apply -f k8s/app-deployment.yaml
kubectl apply -f k8s/app-service.yaml
```

### Architecture
```
[Browser] → [Laravel Web :8000] ──HTTP──→ [Spring Boot API :8080]
                │                              │
                └──────── MySQL :3306 ─────────┘
```