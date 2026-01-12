# Task Management System

A comprehensive task management system built with Laravel that allows users to create, organize, and track their tasks efficiently.

## Features

- User authentication and authorization
- Create, read, update, and delete tasks
- Task categorization by priority (low, medium, high)
- Task status tracking (pending, in progress, completed)
- Due date management with overdue warnings
- Filter tasks by status
- Responsive UI with Bootstrap
- Secure data handling

## Requirements

- PHP >= 8.0
- Composer
- MySQL or another supported database
- Node.js and NPM (for asset compilation)

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd task-management-system
```

2. Install PHP dependencies:
```bash
composer install
```

3. Copy the environment file and generate application key:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure your database settings in the `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. Run database migrations:
```bash
php artisan migrate
```

6. Install and compile frontend assets:
```bash
npm install
npm run build
```

7. Start the development server:
```bash
php artisan serve
```

The application will be accessible at `http://localhost:8000`.

## Usage

1. Register a new account or log in with existing credentials
2. Create new tasks by clicking the "Create New Task" button
3. Manage your tasks using the dashboard
4. Update task status as you progress
5. Filter tasks by status to focus on specific categories

## Project Structure

- `app/Models/Task.php` - Task model with relationships and scopes
- `app/Models/User.php` - User model with relationship to tasks
- `app/Http/Controllers/TaskController.php` - Handles all task-related operations
- `database/migrations/` - Database schema migrations
- `resources/views/tasks/` - Task-related views
- `routes/web.php` - Web application routes

## Security

- Input validation on all forms
- Authorization checks to ensure users can only access their own tasks
- CSRF protection for all forms
- Secure password hashing using bcrypt

## Testing

Run the test suite using:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-source and available under the [MIT License](LICENSE).