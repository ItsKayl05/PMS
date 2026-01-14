# Environment Configuration

## Backend (.env)

Create a `.env` file in `laravel-backend/` with:

```
APP_NAME=PMS
APP_ENV=local
APP_KEY=base64:your-app-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pms_db
DB_USERNAME=root
DB_PASSWORD=

FRONTEND_URL=http://localhost:3000
```

## Frontend (.env.local)

Create a `.env.local` file in `quasar-frontend/` with (optional):

```
VUE_APP_API_URL=http://localhost:8000/api
VUE_APP_NAME=Project Management System
```

## Database Setup

### Create Database
```sql
CREATE DATABASE pms_db;
CREATE USER 'pms_user'@'localhost' IDENTIFIED BY 'pms_password';
GRANT ALL PRIVILEGES ON pms_db.* TO 'pms_user'@'localhost';
FLUSH PRIVILEGES;
```

### Run Migrations
```bash
cd laravel-backend
php artisan migrate
```

## Development Servers

### Backend (Port 8000)
```bash
cd laravel-backend
php artisan serve
```

### Frontend (Port 3000)
```bash
cd quasar-frontend
npm run dev
```

## Production Build

### Backend
```bash
cd laravel-backend
php artisan config:cache
php artisan route:cache
```

### Frontend
```bash
cd quasar-frontend
npm run build
```

## Troubleshooting

### Port Already in Use
If port 8000 or 3000 is in use, specify a different port:

**Backend:**
```bash
php artisan serve --port=8001
```

**Frontend:**
```bash
npm run dev -- --port 3001
```

### Database Connection Error
Check your `.env` file:
- Correct DB_HOST (usually 127.0.0.1)
- Correct DB_PORT (usually 3306)
- Database exists and is accessible
- Credentials are correct

### Migration Errors
Make sure you're in the backend directory:
```bash
cd laravel-backend
php artisan migrate:reset
php artisan migrate
```

### API 404 Errors
Ensure backend is running and accessible:
```bash
curl http://localhost:8000/api/projects
```

### npm install Issues
Try clearing npm cache:
```bash
cd quasar-frontend
npm cache clean --force
rm -rf node_modules
npm install
```
