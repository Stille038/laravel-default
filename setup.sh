#!/bin/bash

# Laravel Tailwind CSS Setup Script for Mac/Linux
# This script sets up the Laravel project with Tailwind CSS

echo "Starting Laravel + Tailwind CSS setup..."

# Check if Docker is available
if command -v docker &> /dev/null && command -v docker-compose &> /dev/null; then
    echo "Docker detected - Setting up with Docker..."
    
    # Copy environment file
    if [ ! -f .env ]; then
        cp .env.example .env
        echo "Environment file created"
    fi
    
    # Configure .env for Docker
    echo "Configuring environment for Docker..."
    sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=mysql/' .env
    sed -i 's/DB_HOST=.*/DB_HOST=mysql/' .env
    sed -i 's/DB_PORT=.*/DB_PORT=3306/' .env
    sed -i 's/DB_DATABASE=.*/DB_DATABASE=laravel_tailwind/' .env
    sed -i 's/DB_USERNAME=.*/DB_USERNAME=sail/' .env
    sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=password/' .env
    
    # Start Docker containers
    echo "Starting Docker containers..."
    docker-compose up -d
    
    # Wait for MySQL to be ready
    echo "Waiting for MySQL to be ready..."
    sleep 10
    
    # Install PHP dependencies inside container
    echo "Installing PHP dependencies..."
    docker exec laravel-tailwind-default-app-1 composer install
    
    # Generate application key
    echo "Generating application key..."
    docker exec laravel-tailwind-default-app-1 php artisan key:generate
    
    # Install Node.js dependencies locally (not in container)
    echo "Installing Node.js dependencies locally..."
    npm install
    
    # Build assets locally
    echo "Building assets locally..."
    npm run build
    
    # Run migrations
    echo "Running database migrations..."
    docker exec laravel-tailwind-default-app-1 php artisan migrate
    
    echo "Setup complete! Your application is running at:"
    echo "   Main site: http://localhost:8000"
    echo "   phpMyAdmin: http://localhost:8080 (user: sail, pass: password)"
    echo "   Database: MySQL on localhost:3306"
    
else
    echo "Local setup (Docker not found)..."
    
    # Check if PHP is available
    if ! command -v php &> /dev/null; then
        echo "ERROR: PHP is required but not installed. Please install PHP 8.2 or higher."
        exit 1
    fi
    
    # Check required PHP extensions
    echo "Checking PHP extensions..."
    php -m | grep -i openssl > /dev/null || { echo "ERROR: PHP OpenSSL extension is required"; exit 1; }
    php -m | grep -i pdo > /dev/null || { echo "ERROR: PHP PDO extension is required"; exit 1; }
    php -m | grep -i mbstring > /dev/null || { echo "ERROR: PHP Mbstring extension is required"; exit 1; }
    php -m | grep -i tokenizer > /dev/null || { echo "ERROR: PHP Tokenizer extension is required"; exit 1; }
    php -m | grep -i xml > /dev/null || { echo "ERROR: PHP XML extension is required"; exit 1; }
    php -m | grep -i ctype > /dev/null || { echo "ERROR: PHP Ctype extension is required"; exit 1; }
    php -m | grep -i json > /dev/null || { echo "ERROR: PHP JSON extension is required"; exit 1; }
    php -m | grep -i bcmath > /dev/null || echo "WARNING: PHP BCMath extension is recommended"
    php -m | grep -i fileinfo > /dev/null || echo "WARNING: PHP Fileinfo extension is recommended"
    echo "PHP extensions check completed"
    
    # Check if Composer is available
    if ! command -v composer &> /dev/null; then
        echo "ERROR: Composer is required but not installed. Please install Composer."
        exit 1
    fi
    
    # Check if npm is available
    if ! command -v npm &> /dev/null; then
        echo "ERROR: Node.js/npm is required but not installed. Please install Node.js."
        exit 1
    fi
    
    # Copy environment file
    if [ ! -f .env ]; then
        cp .env.example .env
        # Configure for local development (SQLite)
        sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env
        sed -i 's/DB_HOST=mysql/DB_HOST=127.0.0.1/' .env
        sed -i 's/REDIS_HOST=redis/REDIS_HOST=127.0.0.1/' .env
        sed -i 's/CACHE_STORE=redis/CACHE_STORE=file/' .env
        sed -i 's/SESSION_DRIVER=redis/SESSION_DRIVER=file/' .env
        echo "Environment file created and configured for local development (SQLite)"
    fi
    
    # Install PHP dependencies
    echo "Installing PHP dependencies..."
    composer install
    
    # Generate application key
    echo "Generating application key..."
    php artisan key:generate
    
    # Install Node.js dependencies
    echo "Installing Node.js dependencies..."
    npm install
    
    # Build assets
    echo "Building assets..."
    npm run build
    
    # Create SQLite database if it doesn't exist
    if [ ! -f database/database.sqlite ]; then
        touch database/database.sqlite
        echo "SQLite database created"
    fi
    
    # Run migrations
    echo "Running database migrations..."
    php artisan migrate
    
    echo "Setup complete!"
    echo "   Start development server: php artisan serve"
    echo "   Watch assets: npm run dev"
    echo "   Your app will be at: http://localhost:8000"
fi

echo ""
echo "Development Commands:"
if [ -f docker-compose.yml ]; then
    echo "   Docker Commands:"
    echo "      Start containers: docker-compose up -d"
    echo "      Stop containers: docker-compose down"
    echo "      View logs: docker-compose logs -f"
    echo "      Container status: docker ps"
    echo ""
    echo "   URLs (Docker):"
    echo "      Laravel app: http://localhost:8000"
    echo "      phpMyAdmin: http://localhost:8080 (user: sail, pass: password)"
    echo ""
fi
echo "   Local Commands:"
echo "      Start dev server: php artisan serve"
echo "      Watch assets: npm run dev"
echo "      Build assets: npm run build"
echo "      Clear cache: php artisan cache:clear"
echo "      List routes: php artisan route:list"
echo ""
echo "Color Customization:"
echo "   Edit resources/css/variables.css to change colors"
echo "   Colors are automatically applied to Tailwind utilities"
echo ""
echo "Happy coding with Laravel + Tailwind CSS!"