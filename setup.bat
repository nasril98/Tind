@echo off
REM TindApp Setup Script for Windows
REM This script sets up both backend and frontend

setlocal enabledelayedexpansion

title TindApp Setup Script
color 0A

echo.
echo ╔════════════════════════════════════════╗
echo ║   TindApp Setup Script (Windows)       ║
echo ╚════════════════════════════════════════╝
echo.

REM Check prerequisites
echo [*] Checking prerequisites...
where php >nul 2>nul
if errorlevel 1 (
    echo [X] PHP is not installed or not in PATH
    pause
    exit /b 1
)

where composer >nul 2>nul
if errorlevel 1 (
    echo [X] Composer is not installed or not in PATH
    pause
    exit /b 1
)

where node >nul 2>nul
if errorlevel 1 (
    echo [X] Node.js is not installed or not in PATH
    pause
    exit /b 1
)

where npm >nul 2>nul
if errorlevel 1 (
    echo [X] npm is not installed or not in PATH
    pause
    exit /b 1
)

echo [OK] All prerequisites are installed
echo.

REM Setup Backend
echo [*] Setting up Laravel Backend...
echo.

cd backend

if not exist "vendor" (
    echo [*] Installing PHP dependencies...
    call composer install
    echo [OK] PHP dependencies installed
) else (
    echo [OK] PHP dependencies already installed
)

REM Check if APP_KEY is set
findstr /m "APP_KEY=base64:" .env >nul
if errorlevel 1 (
    echo [*] Generating application key...
    call php artisan key:generate
    echo [OK] Application key generated
) else (
    echo [OK] Application key already exists
)

echo [OK] Backend setup complete
echo.

REM Setup Frontend
echo [*] Setting up React Native Frontend...
echo.

cd ..\frontend

if not exist "node_modules" (
    echo [*] Installing Node dependencies...
    call npm install
    echo [OK] Node dependencies installed
) else (
    echo [OK] Node dependencies already installed
)

if not exist ".env" (
    echo [*] Creating .env file...
    (
        echo EXPO_PUBLIC_API_URL=http://localhost:8000/api
    ) > .env
    echo [OK] .env file created
)

echo [OK] Frontend setup complete
echo.

REM Display next steps
echo.
echo ╔════════════════════════════════════════╗
echo ║   Setup Complete!                      ║
echo ╚════════════════════════════════════════╝
echo.
echo Next Steps:
echo.
echo 1. Make sure MySQL is running
echo.
echo 2. Create the database:
echo    - Open MySQL Command Line Client or MySQL Workbench
echo    - Run: CREATE DATABASE tindapp;
echo.
echo 3. Run database migrations:
echo    - cd backend
echo    - php artisan migrate
echo    - php artisan db:seed --class=PeopleSeeder
echo.
echo 4. Generate Swagger documentation:
echo    - php artisan l5-swagger:generate
echo.
echo 5. Start the Laravel server (Terminal 1):
echo    - cd backend
echo    - php artisan serve
echo.
echo 6. Start the React Native frontend (Terminal 2):
echo    - cd frontend
echo    - npm start
echo.
echo API Documentation: http://localhost:8000/api/documentation
echo API Endpoint: http://localhost:8000/api
echo.
pause
