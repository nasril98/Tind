# TindApp - Tinder-like Dating Application

A complete Tinder-like dating application built with React Native (frontend) and Laravel (backend).

## Project Structure

```
TindApp/
├── backend/          # Laravel API backend
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Models/
│   │   └── Mail/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   └── api.php
│   ├── config/
│   │   └── l5-swagger.php
│   └── .env
└── frontend/         # React Native Expo app
    ├── src/
    │   ├── atoms/
    │   ├── components/
    │   ├── screens/
    │   ├── hooks/
    │   └── services/
    └── app.json
```

## Backend Setup (Laravel)

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL 8.0+

### Installation

1. Navigate to backend directory:
```bash
cd backend
```

2. Install dependencies:
```bash
composer install
```

3. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Update `.env` with database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tindapp
DB_USERNAME=root
DB_PASSWORD=
```

5. Create database and run migrations:
```bash
php artisan migrate
```

6. Seed test data:
```bash
php artisan db:seed --class=PeopleSeeder
```

7. Publish Swagger configuration:
```bash
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
```

8. Generate Swagger documentation:
```bash
php artisan l5-swagger:generate
```

9. Start the development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api`
Swagger documentation at `http://localhost:8000/api/documentation`

### Cron Job Setup

To enable the email notifications when someone gets 50+ likes:

1. Update your `.env` mail configuration with SMTP credentials
2. Schedule the command in `app/Console/Kernel.php`
3. Run: `php artisan schedule:work`

Alternatively, add to server crontab:
```bash
* * * * * cd /path/to/backend && php artisan schedule:run >> /dev/null 2>&1
```

## API Endpoints

### People
- `GET /api/v1/people` - List all recommended people (paginated)
- `GET /api/v1/people/{id}` - Get single person details

### Likes
- `POST /api/v1/like` - Like a person
- `POST /api/v1/dislike` - Dislike a person (remove from likes)
- `GET /api/v1/liked` - Get list of liked people (paginated)

## Frontend Setup (React Native)

### Prerequisites
- Node.js 16+
- npm or yarn
- Expo CLI

### Installation

1. Navigate to frontend directory:
```bash
cd frontend
```

2. Install dependencies:
```bash
npm install
```

3. Configure API endpoint in environment:
```bash
# Create .env file
EXPO_PUBLIC_API_URL=http://localhost:8000/api
```

4. Start the Expo development server:
```bash
npm start
```

5. Run on device/emulator:
- Android: Press `a`
- iOS: Press `i`
- Web: Press `w`

## Project Features

### Backend (Laravel)
- ✅ RESTful API with pagination
- ✅ People management (name, age, location, pictures)
- ✅ Like/Dislike system with session tracking
- ✅ MySQL database with proper schema
- ✅ Swagger/OpenAPI documentation
- ✅ Cron job for email notifications
- ✅ Seed data for testing

### Frontend (React Native)
- ✅ Splash screen
- ✅ Atomic Design pattern
- ✅ Main card swipe functionality (left = nope, right = like)
- ✅ Liked people list
- ✅ React Query for API calls
- ✅ Recoil for state management
- ✅ Gesture handlers for swipes
- ✅ Responsive design

## Database Schema

### People Table
- id (PK)
- name (string)
- age (integer)
- location (string)
- like_count (integer)
- created_at, updated_at

### Pictures Table
- id (PK)
- person_id (FK → people)
- image_url (string)
- image_path (string)
- order (integer)
- created_at, updated_at

### Likes Table
- id (PK)
- user_id (FK → users, nullable)
- person_id (FK → people)
- session_id (string, nullable)
- created_at, updated_at
- Unique constraint: (user_id, person_id)

## API Request Examples

### Get People
```bash
curl -X GET "http://localhost:8000/api/v1/people?page=1&per_page=10"
```

### Like a Person
```bash
curl -X POST "http://localhost:8000/api/v1/like" \
  -H "Content-Type: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "abc123"
  }'
```

### Get Liked People
```bash
curl -X GET "http://localhost:8000/api/v1/liked?page=1&per_page=10&session_id=abc123"
```

## Technology Stack

### Backend
- Laravel 10+
- MySQL
- L5 Swagger/OpenAPI
- Laravel Mail

### Frontend
- React Native (Expo)
- React Query
- Recoil
- React Native Gesture Handler
- React Native Reanimated

## Environment Variables

### Backend (.env)
```
APP_NAME=TindApp
APP_DEBUG=true
DB_DATABASE=tindapp
DB_USERNAME=root
MAIL_FROM_ADDRESS=noreply@tindapp.com
```

### Frontend (.env)
```
EXPO_PUBLIC_API_URL=http://localhost:8000/api
```

## Troubleshooting

### Database Connection
If you get connection errors, verify MySQL is running and `.env` has correct credentials.

### Swagger Documentation
If documentation doesn't appear:
```bash
php artisan l5-swagger:generate --force
```

### Frontend API Errors
- Check backend is running on `http://localhost:8000`
- Verify `.env` has correct API URL
- Check browser console for network errors

## License
MIT

## Author
TindApp Development Team
