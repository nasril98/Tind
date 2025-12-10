# TindApp - Quick Reference Guide

## 🚀 Quick Start (5 minutes)

### Windows Users
```powershell
# 1. Run setup script
.\setup.bat

# 2. Create database in MySQL
mysql -u root -p
CREATE DATABASE tindapp;
exit

# 3. Run migrations
cd backend
php artisan migrate
php artisan db:seed --class=PeopleSeeder
php artisan l5-swagger:generate

# 4. Terminal 1: Start backend
php artisan serve

# 5. Terminal 2: Start frontend
cd ../frontend
npm start
```

### Mac/Linux Users
```bash
# 1. Run setup script
bash setup.sh

# 2. Create database
mysql -u root -p
CREATE DATABASE tindapp;
exit

# 3. Run migrations
cd backend
php artisan migrate
php artisan db:seed --class=PeopleSeeder
php artisan l5-swagger:generate

# 4. Terminal 1: Start backend
php artisan serve

# 5. Terminal 2: Start frontend
cd ../frontend
npm start
```

### Docker Users
```bash
# Just one command!
docker-compose up -d

# Access:
# API: http://localhost:8000/api
# Docs: http://localhost:8000/api/documentation
# DB: localhost:3306
```

---

## 🌐 Access Points

| Service | URL | Username | Password |
|---------|-----|----------|----------|
| **API** | http://localhost:8000/api | - | - |
| **Swagger Docs** | http://localhost:8000/api/documentation | - | - |
| **MySQL** | localhost:3306 | root | (empty) |
| **Expo App** | Terminal shows QR code | - | - |

---

## 📱 Frontend URLs

- **Android Emulator**: Press `a` in Expo terminal
- **iOS Simulator**: Press `i` in Expo terminal  
- **Web Browser**: Press `w` in Expo terminal
- **Physical Device**: Scan QR code with Expo Go app

---

## 🔌 API Quick Tests

### Test 1: Get People
```bash
curl http://localhost:8000/api/v1/people?page=1&per_page=5
```

### Test 2: Like Someone
```bash
curl -X POST http://localhost:8000/api/v1/like \
  -H "Content-Type: application/json" \
  -d '{"person_id":1,"session_id":"test123"}'
```

### Test 3: Get Your Likes
```bash
curl http://localhost:8000/api/v1/liked?session_id=test123
```

---

## 📁 Key Files

### Backend
| File | Purpose |
|------|---------|
| `routes/api.php` | API route definitions |
| `app/Models/Person.php` | Person model |
| `app/Http/Controllers/Api/PeopleController.php` | People endpoints |
| `app/Http/Controllers/Api/LikeController.php` | Like endpoints |
| `database/migrations/` | Database schema |
| `database/seeders/PeopleSeeder.php` | Test data |
| `.env` | Configuration |

### Frontend
| File | Purpose |
|------|---------|
| `App.jsx` | Root component |
| `src/screens/HomeScreen.tsx` | Main swipe interface |
| `src/screens/LikesScreen.tsx` | Liked people list |
| `src/hooks/useApi.ts` | API data fetching |
| `src/store/atoms.ts` | State management |
| `src/navigation/index.tsx` | App navigation |
| `.env` | Configuration |

---

## 🔧 Common Commands

### Backend Commands
```bash
cd backend

# Migrations
php artisan migrate              # Run migrations
php artisan migrate:fresh        # Reset database
php artisan migrate:rollback     # Undo last migration

# Seeders
php artisan db:seed --class=PeopleSeeder    # Seed test data
php artisan db:seed                         # Seed all

# Artisan
php artisan tinker              # Interactive shell
php artisan make:model Post     # Create model
php artisan make:controller     # Create controller
php artisan make:migration      # Create migration

# Server
php artisan serve               # Start dev server (port 8000)
php artisan serve --port 8001   # Custom port

# Swagger
php artisan l5-swagger:generate # Generate docs
php artisan l5-swagger:generate --force # Force regenerate
```

### Frontend Commands
```bash
cd frontend

# Dependencies
npm install                 # Install packages
npm install <package-name>  # Add package

# Development
npm start                   # Start dev server
npm run build              # Build for production
npm run lint               # Run linter

# Platform-specific
expo build:android         # Build APK
expo build:ios             # Build IPA
```

---

## 🐛 Troubleshooting Quick Fixes

### "Cannot connect to database"
```bash
# Check MySQL is running
sudo systemctl status mysql    # Linux/Mac
# or just ensure MySQL is started

# Verify credentials in .env
# DB_HOST=127.0.0.1
# DB_DATABASE=tindapp
# DB_USERNAME=root
# DB_PASSWORD=
```

### "Port 8000 already in use"
```bash
# Use different port
php artisan serve --port 8001

# Update frontend .env
EXPO_PUBLIC_API_URL=http://localhost:8001/api
```

### "Cannot find module '@tanstack/react-query'"
```bash
cd frontend
npm install
```

### "Swagger documentation not loading"
```bash
cd backend
php artisan l5-swagger:generate --force
```

### "Frontend can't connect to API"
```bash
# Check .env in frontend
# EXPO_PUBLIC_API_URL=http://localhost:8000/api

# For Android Emulator (use host IP instead of localhost)
# EXPO_PUBLIC_API_URL=http://10.0.2.2:8000/api
```

---

## 🎯 Development Workflow

### Working on Backend
```bash
cd backend
php artisan serve

# Edit files in app/Http/Controllers/Api/
# Edit files in app/Models/
# Changes auto-reload

# When adding migration/model:
php artisan make:migration create_new_table
php artisan migrate
```

### Working on Frontend
```bash
cd frontend
npm start

# Edit files in src/
# Changes auto-reload
# Scan QR with Expo Go to test
```

### Git Workflow
```bash
git status
git add .
git commit -m "Your message"
git push origin main
```

---

## 📊 Database Quick Queries

```bash
# Connect to MySQL
mysql -u root tindapp

# View people
SELECT * FROM people LIMIT 10;

# View likes
SELECT * FROM likes LIMIT 10;

# Count total likes for a person
SELECT COUNT(*) FROM likes WHERE person_id = 1;

# Get popular people (50+ likes)
SELECT * FROM people WHERE like_count >= 50;

# View pictures
SELECT * FROM pictures WHERE person_id = 1;
```

---

## 🚀 Deployment Checklist

- [ ] Database created and migrated
- [ ] Seed data loaded
- [ ] .env configured with production values
- [ ] Backend tests passing
- [ ] Frontend builds successfully
- [ ] API documentation generated
- [ ] Email configured for notifications
- [ ] CORS configured for frontend domain
- [ ] HTTPS enabled (production)
- [ ] SSL certificate installed
- [ ] Cron jobs configured
- [ ] Database backups scheduled
- [ ] Monitoring setup
- [ ] Error logging configured

---

## 📱 App Features Summary

### For Users
✅ Swipe right to like  
✅ Swipe left to skip  
✅ View liked people  
✅ Smooth animations  
✅ Infinite scroll pagination  

### For Admin
✅ REST API endpoints  
✅ Swagger documentation  
✅ Database with relationships  
✅ Email notifications for popular profiles  
✅ Cron job automation  

---

## 🔐 Security Notes

- [ ] Update `.env` before production
- [ ] Never commit `.env` to git
- [ ] Use strong database passwords
- [ ] Enable HTTPS in production
- [ ] Setup rate limiting
- [ ] Configure CORS properly
- [ ] Keep dependencies updated
- [ ] Use environment variables for secrets

---

## 💡 Pro Tips

1. **Session ID Generation**: Use UUID v4 for better security
2. **Pagination**: Always use pagination for large datasets
3. **Caching**: Cache API responses on client side
4. **Images**: Optimize images before storing
5. **Error Handling**: Show user-friendly error messages
6. **Loading States**: Always show loading indicators
7. **Animations**: Use React Native Reanimated for smooth animations
8. **Database**: Create indexes on frequently queried columns

---

## 📞 Getting Help

1. **API Issues**: Check API_TESTING.md
2. **Deployment Issues**: Check DEPLOYMENT.md
3. **Database Issues**: Check DATABASE_SCHEMA.md
4. **General**: Check README.md
5. **Project Overview**: Check PROJECT_SUMMARY.md

---

## 🔗 Quick Links

- [Laravel Docs](https://laravel.com/docs)
- [React Native Docs](https://reactnative.dev)
- [Expo Docs](https://docs.expo.dev)
- [React Query Docs](https://tanstack.com/query)
- [Recoil Docs](https://recoiljs.org)
- [L5 Swagger](https://github.com/DarkaOnline/L5-Swagger)

---

## ✅ Verification Checklist

After setup, verify everything works:

```bash
# 1. Backend running
curl http://localhost:8000/api/v1/people

# 2. Database populated
mysql -u root tindapp -e "SELECT COUNT(*) FROM people;"

# 3. Swagger accessible
curl http://localhost:8000/api/documentation

# 4. Frontend dependencies installed
cd frontend && npm ls react

# 5. Can start frontend
npm start
```

All checks should pass! ✓

---

**Last Updated**: December 10, 2025  
**Version**: 1.0.0
