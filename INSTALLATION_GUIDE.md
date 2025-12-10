# TindApp - Installation & Testing Guide

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

### Required
- **PHP** 8.2+ ([Download](https://www.php.net/downloads))
- **MySQL** 8.0+ ([Download](https://www.mysql.com/downloads/))
- **Node.js** 16+ ([Download](https://nodejs.org/))
- **Composer** ([Download](https://getcomposer.org/download/))

### Optional
- **Docker** & **Docker Compose** (for containerized setup)
- **Git** (for version control)
- **Postman** (for API testing)

### Verify Installation
```bash
php --version          # Should show PHP 8.2+
mysql --version        # Should show MySQL 8.0+
node --version         # Should show Node 16+
npm --version          # Should show npm 8+
composer --version     # Should show Composer 2+
```

---

## 🚀 Installation Methods

## Method 1: Automated Setup (Recommended)

### Windows
```powershell
# Navigate to project directory
cd D:\reactnative\TindApp

# Run setup script
.\setup.bat

# Follow prompts and wait for completion
```

### Mac/Linux
```bash
# Navigate to project directory
cd ~/path/to/TindApp

# Make script executable
chmod +x setup.sh

# Run setup script
./setup.sh

# Follow prompts and wait for completion
```

---

## Method 2: Docker Setup (Easiest)

### Prerequisites
- Docker Desktop installed and running

### Steps
```bash
# 1. Navigate to project
cd TindApp

# 2. Start all services
docker-compose up -d

# 3. Wait for services to start (about 30 seconds)

# 4. Verify services running
docker-compose ps

# 5. Check logs
docker-compose logs -f
```

### Access Points
- **API**: http://localhost:8000/api
- **Swagger**: http://localhost:8000/api/documentation
- **MySQL**: localhost:3306 (user: `tindapp`, pass: `tindapp_password`)

### Stopping Services
```bash
docker-compose down
```

---

## Method 3: Manual Setup (Full Control)

### Step 1: Backend Setup

```bash
cd backend

# Install PHP dependencies
composer install

# Generate application key
php artisan key:generate

# Create MySQL database
mysql -u root -p
CREATE DATABASE tindapp;
exit

# Update .env with database credentials
# Edit backend/.env:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=tindapp
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed --class=PeopleSeeder

# Publish Swagger configuration
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"

# Generate Swagger documentation
php artisan l5-swagger:generate

# Start development server
php artisan serve
```

Backend is now running on **http://localhost:8000**

### Step 2: Frontend Setup (New Terminal)

```bash
cd frontend

# Install Node dependencies
npm install

# Create/verify .env file
# EXPO_PUBLIC_API_URL=http://localhost:8000/api

# Start development server
npm start
```

Frontend is now running and shows a QR code

---

## 🧪 Testing the Installation

### Test 1: Backend API Health Check

```bash
# In your browser or terminal
curl http://localhost:8000/api/v1/people

# Expected response (200 OK):
{
  "success": true,
  "data": [...8 people...],
  "pagination": {
    "total": 8,
    "per_page": 10,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 8
  }
}
```

### Test 2: Swagger Documentation

```bash
# In your browser
Open: http://localhost:8000/api/documentation

# You should see interactive API documentation
# Try "Try it out" on the /v1/people endpoint
```

### Test 3: Database Connection

```bash
# Connect to MySQL
mysql -u root -p tindapp

# Query people
SELECT COUNT(*) FROM people;
# Expected: 8

# Check pictures
SELECT COUNT(*) FROM pictures;
# Expected: 8+

# Exit
exit
```

### Test 4: Like Functionality

```bash
# Generate a session ID
SESSION_ID="test_$(date +%s)"

# Like a person
curl -X POST "http://localhost:8000/api/v1/like" \
  -H "Content-Type: application/json" \
  -d '{
    "person_id": 1,
    "session_id": "'$SESSION_ID'"
  }'

# Expected response:
{
  "success": true,
  "message": "Person liked successfully",
  "data": {
    "person_id": 1,
    "like_count": 1
  }
}
```

### Test 5: Get Liked People

```bash
# Get your likes
curl "http://localhost:8000/api/v1/liked?session_id=$SESSION_ID"

# Expected: Array with 1 person
```

### Test 6: Frontend App

```bash
# Option A: Android Emulator
# In npm terminal: Press 'a'

# Option B: iOS Simulator  
# In npm terminal: Press 'i'

# Option C: Physical Device
# Scan QR code with Expo Go app

# Option D: Web Browser
# In npm terminal: Press 'w'

# The app should load with:
# - Tinder-like red header
# - First person card
# - Like and Nope buttons
# - Working swipe gestures
```

---

## 🔍 Verification Checklist

Run through this checklist to ensure everything is working:

### Backend ✓
- [ ] `php artisan serve` starts without errors
- [ ] http://localhost:8000/api/v1/people returns data
- [ ] Swagger docs load at http://localhost:8000/api/documentation
- [ ] MySQL database exists and contains 8 people
- [ ] Can like a person via API
- [ ] Can get liked people via API
- [ ] Can dislike a person via API

### Frontend ✓
- [ ] `npm start` starts without errors
- [ ] Expo app loads (QR code displays)
- [ ] App shows splash screen briefly
- [ ] Home screen displays person card
- [ ] Card shows name, age, location, and image
- [ ] Swipe gesture works (right = like, left = nope)
- [ ] Like/Nope buttons work
- [ ] Likes tab shows liked people
- [ ] Tab navigation works
- [ ] Pagination works (scroll for more)

### Integration ✓
- [ ] Frontend connects to backend API
- [ ] Like/dislike actions update the app
- [ ] Liked list shows correct people
- [ ] No console errors in Expo
- [ ] No backend errors in terminal

---

## 🐛 Troubleshooting

### "Cannot connect to database"

**Problem**: Laravel can't connect to MySQL

**Solution**:
```bash
# 1. Check MySQL is running
sudo systemctl status mysql  # Linux
# or Start MySQL in GUI (Mac/Windows)

# 2. Verify .env credentials
nano backend/.env
# Check: DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD

# 3. Test connection manually
mysql -u root -p -e "SHOW DATABASES;"
```

### "Port 8000 already in use"

**Problem**: Another process uses port 8000

**Solution**:
```bash
# Use different port
php artisan serve --port 8001

# Update frontend .env:
EXPO_PUBLIC_API_URL=http://localhost:8001/api
```

### "Cannot find module" (Frontend)

**Problem**: Missing npm packages

**Solution**:
```bash
cd frontend
npm install
# If still fails:
rm -rf node_modules package-lock.json
npm install
```

### "Swagger documentation not showing"

**Problem**: Swagger cache is stale

**Solution**:
```bash
cd backend
php artisan l5-swagger:generate --force
php artisan cache:clear
```

### "Frontend can't reach API"

**Problem**: Wrong API URL

**Solution**:
```bash
# 1. Check frontend .env
cat frontend/.env
# Should show: EXPO_PUBLIC_API_URL=http://localhost:8000/api

# 2. For Android Emulator, use:
EXPO_PUBLIC_API_URL=http://10.0.2.2:8000/api

# 3. Test API is accessible
curl http://localhost:8000/api/v1/people
```

### "JavaScript error in frontend"

**Problem**: Missing dependencies or syntax error

**Solution**:
```bash
cd frontend
npm install
# Check for TypeScript errors
npm start

# Look at terminal and fix any errors shown
```

---

## 📱 Mobile Device Testing

### Android Device
1. Install Expo Go from Google Play
2. Go to project directory
3. Run `npm start`
4. Scan QR code with phone camera
5. Opens in Expo Go automatically

### iOS Device
1. Install Expo Go from App Store
2. Go to project directory
3. Run `npm start`
4. Open Expo Go app
5. Scan QR code from app

### Troubleshooting Mobile
- Ensure device is on same WiFi network
- Check firewall isn't blocking connection
- Try USB cable connection instead
- Restart Expo: `Ctrl+C` then `npm start`

---

## 🔄 Development Workflow

### Making Changes

**Backend**:
```bash
cd backend
# Edit files in app/Http/Controllers/Api/
# Edit files in app/Models/

# Create new migration if needed:
php artisan make:migration create_new_table

# Run migrations:
php artisan migrate

# Server auto-reloads changes
# Just refresh browser
```

**Frontend**:
```bash
cd frontend
# Edit files in src/

# Changes auto-reload in Expo
# Just refresh phone or web browser
```

### Git Workflow
```bash
# Check status
git status

# Stage changes
git add .

# Commit
git commit -m "Your message"

# Push
git push origin main
```

---

## 📊 Testing with Different Data Volumes

### Add More Test Data

```bash
# Edit backend/database/seeders/PeopleSeeder.php
# Add more people data
# Run:
php artisan migrate:fresh --seed
```

### Test Pagination

```bash
# Frontend: Try per_page values
# API: /v1/people?page=1&per_page=5
# API: /v1/people?page=2&per_page=5
```

### Load Testing

```bash
# Use Apache Bench
ab -n 100 -c 10 http://localhost:8000/api/v1/people

# Or use WRK
wrk -t4 -c100 -d30s http://localhost:8000/api/v1/people
```

---

## 📈 Performance Monitoring

### Backend Performance
```bash
# Monitor Laravel queries
# In terminal where php artisan serve runs
# Look for query times

# Enable query logging in config/database.php
'log_queries' => true,
```

### Frontend Performance
```bash
# In Expo, check:
# - Time to load first screen
# - Swipe animation FPS
# - Network request times

# Use React DevTools
npm install -g react-devtools
react-devtools
```

---

## 🔐 Security Checklist

Before going to production:

- [ ] Change database password
- [ ] Generate new APP_KEY
- [ ] Update MAIL credentials
- [ ] Enable HTTPS
- [ ] Setup rate limiting
- [ ] Configure CORS properly
- [ ] Update environment variables
- [ ] Remove debug mode
- [ ] Setup backups
- [ ] Configure monitoring

---

## 📚 Next Steps

### For Development
1. Understand the codebase
2. Make changes to features
3. Test thoroughly
4. Commit to git
5. Deploy to staging

### For Deployment
1. Follow DEPLOYMENT.md
2. Setup production server
3. Configure environment
4. Run migrations
5. Setup SSL/HTTPS
6. Configure cron jobs
7. Setup monitoring
8. Deploy frontend

### For Customization
1. Modify colors in theme
2. Add new fields to models
3. Create new API endpoints
4. Design new screens
5. Add authentication
6. Integrate social login

---

## 💡 Pro Tips

1. **Use Postman**: Import API collection for easier testing
2. **Keep terminals open**: One for backend, one for frontend
3. **Watch logs**: Errors appear in terminal first
4. **Test APIs**: Use Swagger before building frontend
5. **Cache bust**: Hard refresh (Ctrl+Shift+R) on browser
6. **Debug mobile**: Use Expo DevTools
7. **Database backup**: Before running migrations
8. **Version control**: Commit frequently

---

## 📞 Getting Help

### Check Documentation
1. QUICK_REFERENCE.md - Quick answers
2. API_TESTING.md - API issues
3. DATABASE_SCHEMA.md - Database questions
4. DEPLOYMENT.md - Setup issues

### Common Issues
All documented in QUICK_REFERENCE.md with solutions

### External Help
- Laravel: https://laravel.com/docs
- React Native: https://reactnative.dev
- Expo: https://docs.expo.dev
- Stack Overflow: Tag your questions appropriately

---

## ✅ Installation Complete!

When you see all green checkmarks (✓) above, your installation is complete!

### You're ready to:
- 🎨 Develop new features
- 🧪 Test the application
- 🚀 Deploy to production
- 📱 Build mobile apps
- 🔧 Customize the app

**Enjoy building with TindApp!** 🎉

---

**Last Updated**: December 10, 2025  
**Version**: 1.0.0
