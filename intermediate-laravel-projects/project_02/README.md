# Task Management System

## Description
A comprehensive task management system built with Laravel that enables teams to organize, assign, and track tasks within projects. The system includes user roles, project management, task assignment, and progress tracking capabilities.

## Features
- User authentication and role management
- Create, update, and track tasks with due dates and priorities
- Project creation and management
- Task assignment to team members
- File attachments for tasks
- Comment system for task collaboration
- Task status tracking (To Do, In Progress, Review, Completed)
- Team member management within projects

## Technologies Used
- Laravel 9.x
- PHP 8.0+
- MySQL/MariaDB
- Bootstrap (for frontend styling)

## Installation

1. Clone the repository:
```bash
git clone https://github.com/student/task-management-system.git
```

2. Navigate to the project directory:
```bash
cd task-management-system
```

3. Install dependencies:
```bash
composer install
```

4. Copy the environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your database settings in the `.env` file

7. Run migrations:
```bash
php artisan migrate
```

8. Seed the database with initial data (optional):
```bash
php artisan db:seed
```

9. Start the development server:
```bash
php artisan serve
```

The application will be accessible at http://localhost:8000

## Database Schema
- users: id, name, email, password, phone, department, position, avatar, created_at, updated_at
- projects: id, name, description, owner_id, start_date, end_date, status, created_at, updated_at
- project_members: id, project_id, user_id, role, created_at, updated_at
- tasks: id, title, description, assigned_to, created_by, due_date, priority, status, project_id, created_at, updated_at
- task_attachments: id, task_id, file_name, file_path, file_size, file_type, uploaded_by, created_at, updated_at
- task_comments: id, task_id, user_id, comment, parent_id, created_at, updated_at