# Blog Management System

## Description
A comprehensive blog management system built with Laravel that allows users to create, manage, and publish blog posts. The system includes user authentication, category management, comment systems, and administrative controls.

## Features
- User registration and authentication
- Create, read, update, and delete blog posts
- Category management for organizing posts
- Comment system with nested replies
- Draft and published post statuses
- User profile management
- Responsive design for mobile and desktop

## Technologies Used
- Laravel 9.x
- PHP 8.0+
- MySQL/MariaDB
- Bootstrap (for frontend styling)

## Installation

1. Clone the repository:
```bash
git clone https://github.com/student/blog-management-system.git
```

2. Navigate to the project directory:
```bash
cd blog-management-system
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
- users: id, name, email, password, bio, avatar, role, created_at, updated_at
- categories: id, name, slug, description, created_at, updated_at
- blogs: id, title, content, author_id, category_id, status, published_at, created_at, updated_at
- comments: id, blog_id, user_id, content, parent_id, status, created_at, updated_at