# Deploy Kingdom of Wonder to Docker Desktop Kubernetes
$ErrorActionPreference = "Stop"
$ProjectRoot = $PSScriptRoot

Write-Host "=== Kingdom of Wonder - Kubernetes Deploy ===" -ForegroundColor Cyan

# Check Docker Desktop Kubernetes
try {
    $null = kubectl cluster-info 2>$null
} catch {
    Write-Host "ERROR: Kubernetes is not running." -ForegroundColor Red
    Write-Host ""
    Write-Host "Enable it in Docker Desktop:" -ForegroundColor Yellow
    Write-Host "  1. Open Docker Desktop" -ForegroundColor White
    Write-Host "  2. Settings -> Kubernetes" -ForegroundColor White
    Write-Host "  3. Check 'Enable Kubernetes' -> Apply & Restart" -ForegroundColor White
    Write-Host "  4. Wait until Kubernetes status is green" -ForegroundColor White
    Write-Host "  5. Run this script again" -ForegroundColor White
    exit 1
}

$context = kubectl config current-context 2>$null
Write-Host "Kubernetes context: $context" -ForegroundColor Gray
if ($context -ne "docker-desktop") {
    Write-Host "TIP: For Docker Desktop, context should be 'docker-desktop'" -ForegroundColor Yellow
}

Write-Host "`n[1/4] Building Docker images..." -ForegroundColor Green
Set-Location $ProjectRoot
docker build -t kingdomofwonder-web:1.0.0 .
if ($LASTEXITCODE -ne 0) { throw "Web image build failed" }

docker build -t kingdomofwonder-api:1.0.0 ./api
if ($LASTEXITCODE -ne 0) { throw "API image build failed" }

Write-Host "`n[2/4] Applying Kubernetes manifests..." -ForegroundColor Green
kubectl apply -k "$ProjectRoot/k8s"
if ($LASTEXITCODE -ne 0) { throw "kubectl apply failed" }

Write-Host "`n[3/4] Waiting for MySQL..." -ForegroundColor Green
kubectl wait --for=condition=available deployment/kingdom-mysql -n kingdom-of-wonder --timeout=180s

Write-Host "`n[4/4] Waiting for Web and API..." -ForegroundColor Green
kubectl wait --for=condition=available deployment/kingdom-web -n kingdom-of-wonder --timeout=300s
kubectl wait --for=condition=available deployment/kingdom-api -n kingdom-of-wonder --timeout=180s

Write-Host "`n=== DEPLOYED ===" -ForegroundColor Cyan
kubectl get pods,svc -n kingdom-of-wonder
Write-Host ""
Write-Host "  Web:  http://localhost:30080" -ForegroundColor White
Write-Host "  API:  http://localhost:30081/api/health" -ForegroundColor White
Write-Host "  Bridge: http://localhost:30080/developer/api" -ForegroundColor White
Write-Host ""