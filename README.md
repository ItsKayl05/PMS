# Project Management System (JIRA-like)

A full-stack project management application built with Laravel backend and Quasar Vue.js frontend.

## Features

### Core Features
- ✅ **Projects** - Create and manage projects
- ✅ **Tasks** - Create tasks with assignees, priorities, and due dates
- ✅ **Kanban Board** - Drag-drop tasks between columns (To Do, In Progress, Review, Done)
- ✅ **Comments/Discussion** - Per-task discussion threads
- ✅ **Task Details** - Comprehensive task information and management
- ✅ **API** - RESTful API with Laravel Eloquent

### Task Features
- Multiple status types: Todo, In Progress, Review, Done
- Priority levels: Low, Medium, High, Critical
- Story points for estimation
- Due dates
- Task assignees
- Comments on tasks

## Project Structure

```
PMS Test/
├── laravel-backend/
│   ├── app/
│   │   ├── Models/
│   │   │   ├── Project.php
│   │   │   ├── Task.php
│   │   │   ├── Team.php
│   │   │   └── Comment.php
│   │   └── Http/
│   │       └── Controllers/
│   │           └── Api/
│   │               ├── ProjectController.php
│   │               ├── TaskController.php
│   │               └── CommentController.php
│   ├── database/
│   │   └── migrations/
│   │       ├── create_projects_table.php
│   │       ├── create_tasks_table.php
│   │       ├── create_teams_table.php
│   │       ├── create_comments_table.php
│   │       ├── create_project_team_table.php
│   │       └── create_team_members_table.php
│   ├── routes/
│   │   └── api.php
│   ├── config/
│   │   ├── app.php
│   │   └── database.php
│   ├── composer.json
│   └── .env.example
│
└── quasar-frontend/
    ├── src/
    │   ├── pages/
    │   │   ├── ProjectsPage.vue
    │   │   ├── ProjectDetail.vue
    │   │   ├── TaskBoard.vue
    │   │   └── TaskDetail.vue
    │   ├── components/
    │   ├── layouts/
    │   │   └── MainLayout.vue
    │   ├── api/
    │   │   └── client.js
    │   ├── router/
    │   │   └── index.js
    │   ├── App.vue
    │   └── main.js
    ├── index.html
    ├── vite.config.js
    ├── package.json
    └── README.md
```

## Backend Setup (Laravel)

### Prerequisites
- PHP 8.1 or higher
- MySQL or MariaDB
- Composer

### Installation Steps

1. Navigate to the backend directory:
```bash
cd laravel-backend
```

2. Install dependencies:
```bash
composer install
```

3. Create `.env` file from example:
```bash
cp .env.example .env
```

4. Generate app key:
```bash
php artisan key:generate
```

5. Update database credentials in `.env`:
```
DB_DATABASE=pms_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

6. Create database:
```bash
mysql -u root -p -e "CREATE DATABASE pms_db;"
```

7. Run migrations:
```bash
php artisan migrate
```

8. (Optional) Seed database with sample data:
```bash
php artisan db:seed
```

9. Start the development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api`

## Frontend Setup (Quasar/Vue.js)

### Prerequisites
- Node.js 16 or higher
- npm or yarn

### Installation Steps

1. Navigate to the frontend directory:
```bash
cd quasar-frontend
```

2. Install dependencies:
```bash
npm install
```

3. Create environment file (optional):
```bash
cp .env.example .env.local
```

4. Update API URL if needed in `src/api/client.js`:
```javascript
const API_BASE_URL = process.env.VUE_APP_API_URL || 'http://localhost:8000/api'
```

5. Start development server:
```bash
npm run dev
```

The frontend will be available at `http://localhost:3000`

## API Endpoints

### Projects
- `GET /api/projects` - List all projects
- `POST /api/projects` - Create a new project
- `GET /api/projects/{id}` - Get project details
- `PUT /api/projects/{id}` - Update project
- `DELETE /api/projects/{id}` - Delete project

### Tasks
- `GET /api/projects/{projectId}/tasks` - List tasks for a project
- `POST /api/projects/{projectId}/tasks` - Create a new task
- `GET /api/projects/{projectId}/tasks/{id}` - Get task details
- `PUT /api/projects/{projectId}/tasks/{id}` - Update task
- `DELETE /api/projects/{projectId}/tasks/{id}` - Delete task

### Comments
- `GET /api/projects/{projectId}/tasks/{taskId}/comments` - List comments
- `POST /api/projects/{projectId}/tasks/{taskId}/comments` - Add comment
- `PUT /api/projects/{projectId}/tasks/{taskId}/comments/{id}` - Update comment
- `DELETE /api/projects/{projectId}/tasks/{taskId}/comments/{id}` - Delete comment

## Available Pages

1. **ProjectsPage** (`/`)
   - View all projects
   - Create new projects
   - Delete projects

2. **ProjectDetail** (`/projects/:id`)
   - View project details
   - List all tasks in a project
   - Create new tasks
   - Quick task status updates

3. **TaskBoard** (`/projects/:id/board`)
   - Kanban board view with drag-and-drop
   - Four columns: To Do, In Progress, Review, Done
   - Drag tasks between columns to update status

4. **TaskDetail** (`/projects/:projectId/tasks/:taskId`)
   - View complete task information
   - Edit task details (title, description, priority, due date, story points)
   - View and add comments
   - Assign task to team members
   - Delete task

## Database Schema

### Projects Table
```sql
CREATE TABLE projects (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  status VARCHAR(50) DEFAULT 'active',
  owner_id BIGINT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES users(id)
);
```

### Tasks Table
```sql
CREATE TABLE tasks (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  project_id BIGINT NOT NULL,
  assignee_id BIGINT,
  status VARCHAR(50) DEFAULT 'todo',
  priority VARCHAR(50) DEFAULT 'medium',
  due_date DATE,
  story_points INT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id),
  FOREIGN KEY (assignee_id) REFERENCES users(id)
);
```

### Comments Table
```sql
CREATE TABLE comments (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  content TEXT NOT NULL,
  task_id BIGINT NOT NULL,
  user_id BIGINT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (task_id) REFERENCES tasks(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

## Future Enhancements

- [ ] Authentication & Authorization
- [ ] Team management
- [ ] Sprint planning
- [ ] Burndown charts
- [ ] Time tracking
- [ ] File attachments
- [ ] Labels/Tags
- [ ] Activity feed
- [ ] Notifications
- [ ] Email notifications
- [ ] Advanced filters and search
- [ ] Custom fields
- [ ] Webhooks

## Development Tips

### Backend
- Models use Eloquent relationships
- Controllers use Resource routing
- All endpoints return JSON

### Frontend
- Built with Vue 3 Composition API
- Uses Quasar for UI components
- Axios for API calls
- Vue Router for navigation

### CORS Configuration
Make sure to enable CORS in your Laravel backend for the frontend URL:

```php
// Add to config/cors.php or middleware
'allowed_origins' => ['http://localhost:3000'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
'exposed_headers' => [],
'max_age' => 0,
'supports_credentials' => false,
```

## Testing

### Backend
```bash
php artisan test
```

### Frontend
```bash
npm run test
```

## License

This project is open source and available under the MIT license.

## Support

For issues and questions, please create an issue in the repository.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

---

**Built with ❤️ using Laravel and Vue.js**
# PMS
