# Kubernetes on Docker Desktop

## 1. Enable Kubernetes in Docker Desktop

1. Open **Docker Desktop**
2. **Settings → Kubernetes**
3. Check **Enable Kubernetes**
4. Click **Apply & Restart**
5. Wait until Kubernetes shows **Running** (green)

## 2. Verify kubectl

```powershell
kubectl config current-context
# Should show: docker-desktop

kubectl get nodes
```

## 3. Deploy (one command)

From project root, double-click **`deploy-k8s.bat`** or run:

```powershell
cd "Kingdom of Wonder"
.\deploy-k8s.ps1
```

This will:
1. Build Docker images (`kingdomofwonder-web`, `kingdomofwonder-api`)
2. Apply all manifests in `k8s/`
3. Wait for pods to become ready

## 4. Access services

| Service | URL |
|---------|-----|
| Laravel Web | http://localhost:30080 |
| Spring Boot API | http://localhost:30081/api/health |
| API Bridge | http://localhost:30080/developer/api |

## 5. Useful commands

```powershell
# Check status
kubectl get all -n kingdom-of-wonder

# View logs
kubectl logs -f deployment/kingdom-web -n kingdom-of-wonder
kubectl logs -f deployment/kingdom-api -n kingdom-of-wonder

# Delete everything (keep data in PVC)
kubectl delete namespace kingdom-of-wonder

# Delete including stored MySQL data
kubectl delete namespace kingdom-of-wonder
kubectl delete pvc kingdom-mysql-pvc -n kingdom-of-wonder
```

## Architecture

```
                    Docker Desktop Kubernetes
┌─────────────────────────────────────────────────────┐
│  NodePort :30080          NodePort :30081           │
│       │                        │                    │
│  [kingdom-web]            [kingdom-api]             │
│   Laravel UI              Spring Boot               │
│       │                        │                    │
│       └──── [kingdom-mysql] ───┘                    │
│              PVC: kingdom-mysql-pvc                 │
└─────────────────────────────────────────────────────┘
```