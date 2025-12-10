# TindApp Deployment Guide

## Prerequisites

- Docker & Docker Compose
- Node.js 16+
- PHP 8.1+ (for local development without Docker)
- MySQL 8.0+ (for local development without Docker)
- Expo CLI

## Quick Start with Docker

### 1. Clone and Setup

```bash
cd TindApp
```

### 2. Run with Docker Compose

```bash
docker-compose up -d
```

This will:
- Create MySQL database
- Start Laravel API on `http://localhost:8000`
- Run migrations and seed data
- Generate Swagger documentation

### 3. Verify Setup

```bash
# Check running containers
docker-compose ps

# View logs
docker-compose logs -f laravel
```

### 4. Access Services

- **API**: http://localhost:8000/api/v1
- **Swagger Docs**: http://localhost:8000/api/documentation
- **Database**: localhost:3306 (user: `tindapp`, password: `tindapp_password`)

## Frontend Deployment

### 1. Install Dependencies

```bash
cd frontend
npm install
```

### 2. Configure Environment

Create/edit `.env`:
```
EXPO_PUBLIC_API_URL=http://localhost:8000/api
```

For production, update with your server IP:
```
EXPO_PUBLIC_API_URL=http://your-server-ip:8000/api
```

### 3. Start Development Server

```bash
npm start
```

### 4. Deploy to Device

- **Android**: Press `a` in terminal
- **iOS**: Press `i` in terminal
- **Web**: Press `w` in terminal

## Backend Local Deployment (Without Docker)

### 1. Setup Database

```bash
# Create MySQL database
mysql -u root -p
CREATE DATABASE tindapp;
exit
```

### 2. Install Dependencies

```bash
cd backend
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env`:
```
DB_DATABASE=tindapp
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
MAIL_FROM_ADDRESS=admin@tindapp.com
```

### 4. Setup Database

```bash
php artisan migrate
php artisan db:seed --class=PeopleSeeder
```

### 5. Generate Swagger Docs

```bash
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
php artisan l5-swagger:generate
```

### 6. Start Server

```bash
php artisan serve
```

Server runs on `http://localhost:8000`

## Cron Job Setup

### Using Laravel Scheduler

1. Edit `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('app:notify-popular-people')->hourly();
}
```

2. Run scheduler:

```bash
php artisan schedule:work
```

### Production Crontab

Add to server's crontab:

```bash
* * * * * cd /path/to/backend && php artisan schedule:run >> /dev/null 2>&1
```

## Email Configuration

Update `.env` with SMTP credentials:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=admin@tindapp.com
```

Or use any other email service (Gmail, SendGrid, etc.)

## Testing API

### Get People List

```bash
curl -X GET "http://localhost:8000/api/v1/people?page=1&per_page=10"
```

### Like a Person

```bash
curl -X POST "http://localhost:8000/api/v1/like" \
  -H "Content-Type: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "test_session_123"
  }'
```

### Get Liked People

```bash
curl -X GET "http://localhost:8000/api/v1/liked?page=1&per_page=10&session_id=test_session_123"
```

### Dislike a Person

```bash
curl -X POST "http://localhost:8000/api/v1/dislike" \
  -H "Content-Type: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "test_session_123"
  }'
```

## Production Deployment

### Backend (Laravel)

1. **Server Setup**
   - Ubuntu/Debian Linux server
   - PHP 8.2+ with extensions: `pdo`, `pdo_mysql`, `zip`, `curl`
   - MySQL 8.0+
   - Nginx or Apache

2. **Clone Repository**
   ```bash
   git clone <repo> /var/www/tindapp
   cd /var/www/tindapp/backend
   ```

3. **Install Dependencies**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

4. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   # Edit .env with production values
   ```

5. **Setup Database**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

6. **Configure Nginx**
   ```nginx
   server {
       listen 80;
       server_name your-domain.com;
       root /var/www/tindapp/backend/public;

       index index.php index.html index.htm;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
           fastcgi_index index.php;
           fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
           include fastcgi_params;
       }
   }
   ```

7. **Enable HTTPS with Let's Encrypt**
   ```bash
   sudo apt install certbot python3-certbot-nginx
   sudo certbot certonly --nginx -d your-domain.com
   ```

8. **Setup Cron Job**
   ```bash
   * * * * * cd /var/www/tindapp/backend && php artisan schedule:run >> /dev/null 2>&1
   ```

### Frontend (React Native)

1. **Build for Android**
   ```bash
   eas build --platform android
   ```

2. **Build for iOS**
   ```bash
   eas build --platform ios
   ```

3. **Web Deployment**
   ```bash
   npm run build
   # Deploy to Vercel, Netlify, or your server
   ```

## Troubleshooting

### Database Connection Error
- Verify MySQL is running: `sudo systemctl status mysql`
- Check `.env` credentials
- Verify database exists: `mysql -u root -p tindapp`

### API Returns 404
- Ensure Laravel is running: `php artisan serve`
- Check routes: `php artisan route:list`
- Verify `.env` is configured correctly

### Frontend Can't Connect to API
- Check backend is running on correct port
- Verify `.env` has correct `EXPO_PUBLIC_API_URL`
- Check CORS headers in Laravel (add middleware if needed)

### Swagger Documentation Not Loading
```bash
php artisan l5-swagger:generate --force
```

### Email Not Sending
- Verify SMTP credentials in `.env`
- Test with: `php artisan tinker`
- Run scheduler: `php artisan schedule:work`

## Monitoring

### Check API Health

```bash
curl http://localhost:8000/api/v1/people
```

### View Logs

```bash
# Laravel logs
tail -f backend/storage/logs/laravel.log

# Docker logs
docker-compose logs -f laravel
```

### Database Backup

```bash
mysqldump -u tindapp -p tindapp > backup.sql
```

## Support

For issues or questions, refer to:
- Laravel: https://laravel.com/docs
- React Native: https://reactnative.dev
- Expo: https://docs.expo.dev
- L5 Swagger: https://github.com/DarkaOnline/L5-Swagger
