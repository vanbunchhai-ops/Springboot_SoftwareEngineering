@echo off
echo ============================================
echo  Kingdom of Wonder - Full Stack Docker
echo  Kingdom of Wonder - One Project
echo  Laravel Web + Spring Boot API + MySQL
echo ============================================
echo.
docker compose up --build -d
echo.
echo  Web (Laravel):  http://localhost:8000
echo  API (Spring):   http://localhost:8081/api/health
echo  API Bridge:     http://localhost:8000/developer/api
echo  MySQL:          localhost:3307
echo.
pause