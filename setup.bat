@echo off
chcp 65001 >nul
REM Laravel Tailwind CSS Setup Script for Windows
REM This script sets up the Laravel project with Tailwind CSS

echo Starting Laravel + Tailwind CSS setup...

REM Check if Docker is available
docker --version >nul 2>&1
if %errorlevel% == 0 (
    docker-compose --version >nul 2>&1
    if %errorlevel% == 0 (
        echo Docker detected - Setting up with Docker...
        
        REM Copy environment file
        if not exist .env (
            copy .env.example .env
            echo Environment file created
        )
        
        REM Configure .env for Docker
        echo Configuring environment for Docker...
        powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=sqlite', 'DB_CONNECTION=mysql' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_HOST=.*', 'DB_HOST=mysql' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_PORT=.*', 'DB_PORT=3306' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=.*', 'DB_DATABASE=laravel_tailwind' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_USERNAME=.*', 'DB_USERNAME=sail' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=password' | Set-Content .env"
        
        REM Start Docker containers
        echo Starting Docker containers...
        docker-compose up -d
        
        REM Wait for MySQL to be ready
        echo Waiting for MySQL to be ready...
        timeout /t 10 /nobreak >nul
        
        REM Install PHP dependencies inside container
        echo Installing PHP dependencies...
        docker exec laravel-tailwind-default-app-1 composer install
        
        REM Generate application key
        echo Generating application key...
        docker exec laravel-tailwind-default-app-1 php artisan key:generate
        
        REM Install Node.js dependencies locally (not in container)
        echo Installing Node.js dependencies locally...
        npm install
        
        REM Build assets locally
        echo Building assets locally...
        npm run build
        
        REM Run migrations
        echo Running database migrations...
        docker exec laravel-tailwind-default-app-1 php artisan migrate
        
        echo Setup complete! Your application is running at:
        echo    Main site: http://localhost:8000
        echo    phpMyAdmin: http://localhost:8080 (user: sail, pass: password)
        echo    Database: MySQL on localhost:3306
        
        goto :end
    )
)

echo Local setup (Docker not found)...

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP is required but not installed. Please install PHP 8.2 or higher.
    pause
    exit /b 1
)

REM Check required PHP extensions
echo Checking PHP extensions...
php -m | findstr /i "openssl" >nul || (echo ERROR: PHP OpenSSL extension is required && pause && exit /b 1)
php -m | findstr /i "pdo" >nul || (echo ERROR: PHP PDO extension is required && pause && exit /b 1)
php -m | findstr /i "mbstring" >nul || (echo ERROR: PHP Mbstring extension is required && pause && exit /b 1)
php -m | findstr /i "tokenizer" >nul || (echo ERROR: PHP Tokenizer extension is required && pause && exit /b 1)
php -m | findstr /i "xml" >nul || (echo ERROR: PHP XML extension is required && pause && exit /b 1)
php -m | findstr /i "ctype" >nul || (echo ERROR: PHP Ctype extension is required && pause && exit /b 1)
php -m | findstr /i "json" >nul || (echo ERROR: PHP JSON extension is required && pause && exit /b 1)
php -m | findstr /i "bcmath" >nul || (echo WARNING: PHP BCMath extension is recommended)
php -m | findstr /i "fileinfo" >nul || (echo WARNING: PHP Fileinfo extension is recommended)
echo PHP extensions check completed

REM Check if Composer is available
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer is required but not installed. Please install Composer.
    pause
    exit /b 1
)

REM Check if npm is available
npm --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Node.js/npm is required but not installed. Please install Node.js.
    pause
    exit /b 1
)

REM Copy environment file
if not exist .env (
    copy .env.example .env
    REM Configure for local development (SQLite)
    powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite' | Set-Content .env"
    powershell -Command "(Get-Content .env) -replace 'DB_HOST=mysql', 'DB_HOST=127.0.0.1' | Set-Content .env"
    powershell -Command "(Get-Content .env) -replace 'REDIS_HOST=redis', 'REDIS_HOST=127.0.0.1' | Set-Content .env"
    powershell -Command "(Get-Content .env) -replace 'CACHE_STORE=redis', 'CACHE_STORE=file' | Set-Content .env"
    powershell -Command "(Get-Content .env) -replace 'SESSION_DRIVER=redis', 'SESSION_DRIVER=file' | Set-Content .env"
    echo Environment file created and configured for local development (SQLite)
)

REM Install PHP dependencies
echo Installing PHP dependencies...
composer install

REM Generate application key
echo Generating application key...
php artisan key:generate

REM Install Node.js dependencies
echo Installing Node.js dependencies...
npm install

REM Build assets
echo Building assets...
npm run build

REM Create SQLite database if it doesn't exist
if not exist database\database.sqlite (
    type nul > database\database.sqlite
    echo SQLite database created
)

REM Run migrations
echo Running database migrations...
php artisan migrate

echo Setup complete!
echo    Start development server: php artisan serve
echo    Watch assets: npm run dev
echo    Your app will be at: http://localhost:8000

:end
echo.
echo Development Commands:
if exist docker-compose.yml (
    echo    Docker Commands:
    echo       Start containers: docker-compose up -d
    echo       Stop containers: docker-compose down
    echo       View logs: docker-compose logs -f
    echo       Container status: docker ps
    echo.
    echo    URLs (Docker):
    echo       Laravel app: http://localhost:8000
    echo       phpMyAdmin: http://localhost:8080 (user: sail, pass: password)
    echo.
)
echo    Local Commands:
echo       Start dev server: php artisan serve
echo       Watch assets: npm run dev
echo       Build assets: npm run build
echo       Clear cache: php artisan cache:clear
echo       List routes: php artisan route:list
echo.
echo Color Customization:
echo    Edit resources\css\variables.css to change colors
echo    Colors are automatically applied to Tailwind utilities
echo.
echo Happy coding with Laravel + Tailwind CSS!
pause