# Task Manager

A Laravel-based task management application with user authentication.

## ✨ Features
✅ Create, edit, delete tasks  
✅ Set due dates with reminders  
✅ Task status tracking (Pending/In Progress/Completed)  
✅ User authentication  
✅ Responsive design  

## 🛠️ Local Setup

1. Clone repository:
   ```bash
   git clone https://github.com/YOUR-USERNAME/task-manager.git
   cd task-manager
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install && npm run dev
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Database setup:
   ```bash
   php artisan migrate --seed
   ```

5. Run development server:
   ```bash
   php artisan serve
   ```

## ☁️ Deployment Options

### Option 1: Heroku
[![Deploy to Heroku](https://www.herokucdn.com/deploy/button.svg)](https://heroku.com/deploy?template=https://github.com/YOUR-USERNAME/task-manager)

**Manual Heroku Setup:**
```bash
# Create Heroku app
heroku create your-app-name

# Set buildpacks
heroku buildpacks:add heroku/php
heroku buildpacks:add heroku/nodejs

# Configure environment
heroku config:set APP_ENV=production
heroku config:set APP_KEY=$(php artisan key:generate --show)

# Deploy
git push heroku main

# Run migrations
heroku run php artisan migrate --force
```

### Option 2: Railway
[![Deploy on Railway](https://railway.app/button.svg)](https://railway.app/new/template?template=laravel)

## 📦 Requirements
- PHP 8.0+
- MySQL/PostgreSQL
- Node.js 16+

## 🌐 Live Demo
[View Live App](https://your-heroku-app.herokuapp.com)
