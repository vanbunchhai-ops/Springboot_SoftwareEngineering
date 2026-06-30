# Open in IntelliJ IDEA (Spring Boot + Java)

## 1. Open project
1. Open **IntelliJ IDEA**
2. **File → Open**
3. Select folder: `Kingdom of Wonder/api`
4. Choose **Open as Project** (Maven)

## 2. Install JDK
- **File → Project Structure → Project SDK**
- Select **JDK 8** or higher (JDK 11/17 recommended)
- If missing: **Download JDK** → Temurin 8 or 17

## 3. Enable Lombok
1. **File → Settings → Plugins**
2. Search **Lombok** → Install → Restart IDE
3. **Settings → Build → Compiler → Annotation Processors**
4. Check **Enable annotation processing**

## 4. Load Maven
- Right-click `pom.xml` → **Maven → Reload Project**
- Wait for dependencies to download

## 5. Start MySQL (Docker)
```bash
cd "Kingdom of Wonder"
docker compose up -d mysql web
```
MySQL runs on **localhost:3307** with Laravel seed data.

## 6. Run Spring Boot
1. Open `CambodiaTourismApplication.java`
2. Click green **Run** button
3. Or use run config: **KingdomOfWonder API** (profile: `local`)

## 7. Test API
- http://localhost:8080/api/health
- http://localhost:8080/api/destinations

## Project structure (Java)
```
src/main/java/com/kingdomofwonder/
├── CambodiaTourismApplication.java   ← Main class (run this)
├── controller/    REST endpoints
├── service/       Business logic
├── repository/    JPA database access
├── entity/        MySQL table models
├── dto/           JSON response wrapper
├── config/        CORS, DataSeeder
└── exception/     Error handling
```

## Profiles
| Profile | Use |
|---------|-----|
| `local` | IntelliJ IDEA development |
| `docker` | Docker container |
| default | Local MySQL root |

## Troubleshooting
| Problem | Fix |
|---------|-----|
| Cannot connect to MySQL | Run `docker compose up -d mysql` |
| Lombok errors | Install Lombok plugin + enable annotation processing |
| Port 8080 busy | Change `server.port` in `application-local.properties` |
| Khmer path build fail | Open only the `api` folder in IntelliJ |