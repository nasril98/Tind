#!/bin/bash

# TindApp Setup Script
# This script sets up both backend and frontend

set -e

echo "╔════════════════════════════════════════╗"
echo "║   TindApp Setup Script                 ║"
echo "╚════════════════════════════════════════╝"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[✓]${NC} $1"
}

print_error() {
    echo -e "${RED}[✗]${NC} $1"
}

print_info() {
    echo -e "${YELLOW}[ℹ]${NC} $1"
}

# Check prerequisites
print_info "Checking prerequisites..."

command -v php &> /dev/null || { print_error "PHP is not installed"; exit 1; }
command -v composer &> /dev/null || { print_error "Composer is not installed"; exit 1; }
command -v node &> /dev/null || { print_error "Node.js is not installed"; exit 1; }
command -v npm &> /dev/null || { print_error "npm is not installed"; exit 1; }

print_status "All prerequisites are installed"
echo ""

# Setup Backend
print_info "Setting up Laravel Backend..."
echo ""

cd backend

# Check if vendor directory exists
if [ ! -d "vendor" ]; then
    print_info "Installing PHP dependencies..."
    composer install
    print_status "PHP dependencies installed"
else
    print_status "PHP dependencies already installed"
fi

# Generate APP_KEY if not exists
if ! grep -q "APP_KEY=" .env || grep -q "APP_KEY=$" .env; then
    print_info "Generating application key..."
    php artisan key:generate
    print_status "Application key generated"
else
    print_status "Application key already exists"
fi

# Update database credentials (optional)
print_info "Database Configuration:"
read -p "Enter database name (default: tindapp): " DB_NAME
DB_NAME=${DB_NAME:-tindapp}

read -p "Enter database user (default: root): " DB_USER
DB_USER=${DB_USER:-root}

read -p "Enter database password (default: empty): " DB_PASS
DB_PASS=${DB_PASS:-}

# Update .env file
sed -i "s/DB_DATABASE=.*/DB_DATABASE=$DB_NAME/" .env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=$DB_USER/" .env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$DB_PASS/" .env

print_status "Database configuration updated"

# Install L5 Swagger if not installed
if ! grep -q "darkaonline/l5-swagger" composer.json; then
    print_info "Installing L5 Swagger..."
    composer require darkaonline/l5-swagger
    print_status "L5 Swagger installed"
fi

# Publish config
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider" --force 2>/dev/null || true

print_status "Backend setup complete"
echo ""

# Setup Frontend
print_info "Setting up React Native Frontend..."
echo ""

cd ../frontend

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
    print_info "Installing Node dependencies..."
    npm install
    print_status "Node dependencies installed"
else
    print_status "Node dependencies already installed"
fi

# Create .env if not exists
if [ ! -f ".env" ]; then
    print_info "Creating .env file..."
    cat > .env << EOF
EXPO_PUBLIC_API_URL=http://localhost:8000/api
EOF
    print_status ".env file created"
fi

print_status "Frontend setup complete"
echo ""

# Display next steps
echo "╔════════════════════════════════════════╗"
echo "║   Setup Complete!                      ║"
echo "╚════════════════════════════════════════╝"
echo ""
echo "Next Steps:"
echo ""
echo "1. Start the MySQL database:"
echo "   ${YELLOW}sudo systemctl start mysql${NC}"
echo ""
echo "2. Create the database:"
echo "   ${YELLOW}mysql -u root -p${NC}"
echo "   ${YELLOW}CREATE DATABASE $DB_NAME;${NC}"
echo "   ${YELLOW}exit${NC}"
echo ""
echo "3. Run database migrations:"
echo "   ${YELLOW}cd backend${NC}"
echo "   ${YELLOW}php artisan migrate${NC}"
echo "   ${YELLOW}php artisan db:seed --class=PeopleSeeder${NC}"
echo ""
echo "4. Generate Swagger documentation:"
echo "   ${YELLOW}php artisan l5-swagger:generate${NC}"
echo ""
echo "5. Start the Laravel server:"
echo "   ${YELLOW}php artisan serve${NC}"
echo ""
echo "6. Start the React Native frontend (in another terminal):"
echo "   ${YELLOW}cd frontend${NC}"
echo "   ${YELLOW}npm start${NC}"
echo ""
echo "API Documentation: ${YELLOW}http://localhost:8000/api/documentation${NC}"
echo "API Endpoint: ${YELLOW}http://localhost:8000/api${NC}"
echo ""
