# 1. Using Git and Agile

## Project: Kingdom of Wonder (Cambodia Tourism API)

This project was converted from the Laravel **Kingdom of Wonder** web app to a **Spring Boot REST API**.

## Git Workflow

### Repository setup
```bash
git init
git add .
git commit -m "feat: initial Spring Boot REST API for Cambodia Tourism"
git branch -M main
git remote add origin <your-github-url>
git push -u origin main
```

### Branch strategy (Git Flow / Agile)
| Branch | Purpose |
|--------|---------|
| `main` | Production-ready code |
| `develop` | Integration branch for sprints |
| `feature/*` | New features (e.g. `feature/booking-api`) |
| `bugfix/*` | Bug fixes |
| `release/*` | Release preparation |

### Example Agile sprint workflow
1. **Sprint Planning** – Pick user stories from backlog
2. **Create feature branch** – `git checkout -b feature/destinations-crud`
3. **Develop & commit** – Small, meaningful commits
4. **Pull Request** – Code review before merge to `develop`
5. **Sprint Review** – Demo REST endpoints to teacher/team
6. **Sprint Retrospective** – Improve process

### Commit message convention
```
feat: add destination REST endpoints
fix: correct booking total calculation
docs: update API documentation
chore: configure Docker Compose for MySQL
```

## Agile Roles (for team assignment)
- **Product Owner** – Defines tourism features (destinations, tours, hotels)
- **Scrum Master** – Facilitates sprints and removes blockers
- **Developers** – Build Spring Boot API, Docker, Kubernetes configs

## Sprint Backlog Example
| Story ID | User Story | Priority |
|----------|-----------|----------|
| US-01 | As a tourist, I can list destinations via REST API | High |
| US-02 | As a tourist, I can book a tour package | High |
| US-03 | As admin, I can manage hotels and restaurants | Medium |
| US-04 | As DevOps, I can deploy API with Docker/K8s | High |