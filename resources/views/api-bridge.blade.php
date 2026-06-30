@extends('layouts.app')
@section('title', 'API Bridge')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-2">Spring Boot REST API Bridge</h1>
            <p class="text-muted mb-0">
                Kingdom of Wonder (Laravel) connected to the Spring Boot + MySQL REST API backend.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            @if($connected)
                <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i> API Connected</span>
            @else
                <span class="badge bg-danger fs-6"><i class="bi bi-x-circle me-1"></i> API Offline</span>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-window me-2 text-primary"></i>Laravel Frontend</h5>
                    <p class="small text-muted mb-2">Web UI for tourists — destinations, tours, hotels, bookings.</p>
                    <code>{{ config('app.url') }}</code>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-hdd-network me-2 text-success"></i>Spring Boot API</h5>
                    <p class="small text-muted mb-2">RESTful JSON backend — shared MySQL database.</p>
                    <code>{{ $api->getBaseUrl() }}/api/health</code>
                </div>
            </div>
        </div>
    </div>

    @if($connected && $health)
    <div class="alert alert-success">
        <strong>Status:</strong> {{ $health['status'] ?? 'UP' }} —
        {{ $health['project'] ?? 'Cambodia Tourism API' }}
        ({{ $health['stack'] ?? 'Spring Boot + MySQL + RESTful' }})
    </div>
    @else
    <div class="alert alert-warning">
        Start the API with Docker: <code>docker compose up --build</code> from the project folder.
    </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach($stats as $label => $count)
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-primary">{{ $count }}</div>
                    <div class="small text-muted text-capitalize">{{ $label }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">REST Endpoints</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Description</th>
                        <th>Try</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($endpoints as [$method, $path, $desc])
                    <tr>
                        <td><span class="badge bg-secondary">{{ $method }}</span></td>
                        <td><code>{{ $path }}</code></td>
                        <td>{{ $desc }}</td>
                        <td>
                            @if($connected)
                            <a href="{{ $api->getBaseUrl() }}{{ $path }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <h5>Assignment Documentation</h5>
        <ul>
            <li><a href="{{ asset('docs/01-GIT-AND-AGILE.md') }}" target="_blank">Git & Agile</a></li>
            <li><a href="{{ asset('docs/02-DOCKER-AND-KUBERNETES.md') }}" target="_blank">Docker & Kubernetes</a></li>
            <li><a href="{{ asset('docs/03-JIRA.md') }}" target="_blank">Jira (Atlassian)</a></li>
            <li><a href="{{ asset('docs/04-SPRING-BOOT-REST-API.md') }}" target="_blank">Spring Boot REST API</a></li>
        </ul>
        <p class="small text-muted">Spring Boot source: <code>api/</code> (inside this project)</p>
    </div>
</div>
@endsection