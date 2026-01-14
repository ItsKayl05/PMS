# Quick Start Guide - Project Management System

## 🚀 Getting Started

Follow these steps to get both the backend and frontend running:

### Backend Setup (5 minutes)

1. **Navigate to backend directory:**
   ```bash
   cd laravel-backend
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Setup environment file:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database in `.env`:**
   ```
   DB_DATABASE=pms_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Create database and run migrations:**
   ```bash
   mysql -u root -e "CREATE DATABASE pms_db;"
   php artisan migrate
   ```

6. **Start Laravel server:**
   ```bash
   php artisan serve
   ```
   
   ✅ Backend running at: `http://localhost:8000`

### Frontend Setup (5 minutes)

1. **Open a new terminal and navigate to frontend:**
   ```bash
   cd quasar-frontend
   ```

2. **Install Node dependencies:**
   ```bash
   npm install
   ```

3. **Start development server:**
   ```bash
   npm run dev
   ```
   
   ✅ Frontend running at: `http://localhost:3000`

## 📋 What You Can Do

### Projects Page
- ✅ View all projects
- ✅ Create new projects
- ✅ Delete projects
- ✅ Navigate to project details

### Project Details
- ✅ View project information
- ✅ See all tasks in the project
- ✅ Create new tasks
- ✅ Update task status

### Task Board (Kanban)
- ✅ Drag and drop tasks between columns
- ✅ See tasks organized by status
- ✅ Click tasks to view details

### Task Details
- ✅ View complete task information
- ✅ Edit title and description
- ✅ Update priority and status
- ✅ Set due dates
- ✅ Add story points
- ✅ View and add comments
- ✅ Assign tasks to team members

## 🗂️ File Structure

### Key Backend Files
- `laravel-backend/app/Models/` - Database models
- `laravel-backend/app/Http/Controllers/Api/` - API controllers
- `laravel-backend/database/migrations/` - Database schema
- `laravel-backend/routes/api.php` - API routes

### Key Frontend Files
- `quasar-frontend/src/pages/` - Page components
- `quasar-frontend/src/api/client.js` - API client
- `quasar-frontend/src/router/index.js` - Routes configuration
- `quasar-frontend/src/App.vue` - Root component

## 🔧 API Endpoints

### Get All Projects
```bash
GET http://localhost:8000/api/projects
```

### Create Project
```bash
POST http://localhost:8000/api/projects
Content-Type: application/json

{
  "name": "My Project",
  "description": "Project description",
  "owner_id": 1
}
```

### Get Project Tasks
```bash
GET http://localhost:8000/api/projects/{projectId}/tasks
```

### Create Task
```bash
POST http://localhost:8000/api/projects/{projectId}/tasks
Content-Type: application/json

{
  "title": "Task Title",
  "description": "Task description",
  "priority": "high",
  "assignee_id": 1
}
```

## 📦 Database

The following tables are created:
- `projects` - Project management
- `tasks` - Task management
- `comments` - Task comments
- `teams` - Team management
- `project_team` - Project-Team relation
- `team_members` - Team members

## 🛠️ Technology Stack

**Backend:**
- Laravel 10
- MySQL/MariaDB
- PHP 8.1+
- Eloquent ORM

**Frontend:**
- Vue 3
- Quasar Framework
- Vite
- Axios

## ⚠️ Important Notes

1. **Users**: Currently hardcoded user_id as `1`. Update to use authenticated users
2. **Database**: Make sure MySQL is running before starting backend
3. **CORS**: Frontend communicates with backend via API at `http://localhost:8000/api`
4. **Ports**: Backend on 8000, Frontend on 3000 (ensure both are available)

## 🎯 Next Steps

1. Add user authentication (Laravel Sanctum)
2. Implement user login/registration
3. Add team management features
4. Implement notifications
5. Add file attachments
6. Create sprint planning features
7. Add burndown charts
8. Implement time tracking

## 📚 Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Vue 3 Documentation](https://vuejs.org)
- [Quasar Documentation](https://quasar.dev)
- [Full README](./README.md)

## ✨ Features Included

✅ Project Management
✅ Task Management with Status & Priority
✅ Kanban Board with Drag-Drop
✅ Task Comments
✅ Task Assignment
✅ Due Dates & Story Points
✅ RESTful API
✅ Responsive UI

---

**Ready to build? Start with `npm run dev` in the frontend directory!**
