# 3. Using Jira (Atlassian)

Website: https://www.atlassian.com/software

## Setup Jira for Kingdom of Wonder Project

### Step 1: Create Atlassian account
1. Go to https://www.atlassian.com/software/jira
2. Sign up for **Jira Free** (up to 10 users)
3. Create a new site (e.g. `kingdomofwonder.atlassian.net`)

### Step 2: Create project
1. Click **Create project**
2. Choose **Software development** → **Scrum** or **Kanban**
3. Project name: **Kingdom of Wonder**
4. Project key: `KOW`

### Step 3: Configure board columns (Kanban)
| Column | Jira Status |
|--------|-------------|
| Backlog | To Do |
| In Progress | In Progress |
| Code Review | In Review |
| Testing | Testing |
| Done | Done |

### Step 4: Create Epics
| Epic | Description |
|------|-------------|
| KOW-1 | REST API Development |
| KOW-2 | Database & MySQL Integration |
| KOW-3 | Docker & Kubernetes Deployment |
| KOW-4 | Git & Agile Process |

### Step 5: Sample User Stories (linked to this project)
| Key | Story | Epic |
|-----|-------|------|
| KOW-10 | Implement GET /api/destinations | KOW-1 |
| KOW-11 | Implement POST /api/bookings | KOW-1 |
| KOW-12 | Configure MySQL with JPA/Hibernate | KOW-2 |
| KOW-13 | Create Dockerfile and compose.yaml | KOW-3 |
| KOW-14 | Deploy to Kubernetes cluster | KOW-3 |
| KOW-15 | Set up Git repository with feature branches | KOW-4 |

### Step 6: Sprint planning
1. Create **Sprint 1** (2 weeks)
2. Drag stories KOW-10, KOW-11, KOW-12 into sprint
3. Assign to team members
4. Track progress on the board daily (Daily Standup)

### Step 7: Link Git commits to Jira
In commit messages, include the Jira key:
```
KOW-10 feat: add destination list and detail endpoints
```

### Reporting for assignment submission
- **Burndown chart** – Sprint progress
- **Velocity chart** – Team throughput
- **Backlog** – All planned features
- Screenshot the Jira board for your report