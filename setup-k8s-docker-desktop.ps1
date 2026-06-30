# Fix kubectl + start Kubernetes on Docker Desktop 4.51+
$ErrorActionPreference = "Continue"

Write-Host "=== Docker Desktop Kubernetes Setup ===" -ForegroundColor Cyan
Write-Host ""

# Check Docker Desktop Kubernetes status
$status = docker desktop kubernetes status 2>&1 | Out-String
Write-Host $status -ForegroundColor Gray

if ($status -match "State:\s+running") {
    Write-Host "Kubernetes is RUNNING." -ForegroundColor Green
} else {
    Write-Host "Kubernetes is NOT running. Follow these steps:" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "  1. Open Docker Desktop" -ForegroundColor White
    Write-Host "  2. Click 'Kubernetes' in the left sidebar" -ForegroundColor White
    Write-Host "  3. Click 'Create cluster'" -ForegroundColor White
    Write-Host "  4. Choose 'kind' (recommended) -> 1 node -> Create" -ForegroundColor White
    Write-Host "  5. Wait until status shows Running (green)" -ForegroundColor White
    Write-Host ""
    Write-Host "Waiting for cluster to start (press Ctrl+C to cancel)..." -ForegroundColor Yellow

    $ready = $false
    for ($i = 0; $i -lt 60; $i++) {
        Start-Sleep -Seconds 5
        $s = docker desktop kubernetes status 2>&1 | Out-String
        if ($s -match "State:\s+running") {
            $ready = $true
            break
        }
        Write-Host "  ...still waiting ($($i * 5)s)" -ForegroundColor Gray
    }

    if (-not $ready) {
        Write-Host ""
        Write-Host "Cluster not running yet. Create it in Docker Desktop UI first." -ForegroundColor Red
        exit 1
    }
}

# Wait for kubeconfig
$kubeConfig = Join-Path $env:USERPROFILE ".kube\config"
if (-not (Test-Path $kubeConfig)) {
    Write-Host "Waiting for kubeconfig at $kubeConfig ..." -ForegroundColor Yellow
    for ($i = 0; $i -lt 30; $i++) {
        Start-Sleep -Seconds 2
        if (Test-Path $kubeConfig) { break }
    }
}

if (-not (Test-Path $kubeConfig)) {
    Write-Host "ERROR: kubeconfig not found. Restart Docker Desktop after creating cluster." -ForegroundColor Red
    exit 1
}

# Set context
$env:KUBECONFIG = $kubeConfig
kubectl config use-context docker-desktop 2>$null
if ($LASTEXITCODE -ne 0) {
    kubectl config get-contexts
    Write-Host "TIP: Run: kubectl config use-context docker-desktop" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Testing cluster..." -ForegroundColor Green
kubectl get nodes
if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "SUCCESS! Kubernetes is ready." -ForegroundColor Green
    Write-Host "Now run: .\deploy-k8s.ps1" -ForegroundColor Cyan
} else {
    Write-Host "kubectl still cannot connect. Try restarting Docker Desktop." -ForegroundColor Red
    exit 1
}