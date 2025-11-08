# Task Management Application

A simple and elegant Laravel web application for managing tasks with drag-and-drop reordering and project organization.

## Features

- ✅ Create, edit, and delete tasks
- ✅ Drag-and-drop task reordering (priority updates automatically)
- ✅ Project management with task filtering
- ✅ Clean and modern UI built with Tailwind CSS
- ✅ Responsive design

## Requirements

- PHP >= 8.0
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx) or PHP built-in server

## Installation & Setup

### 1. Clone or Navigate to the Project Directory

```bash
cd C:\xampp\htdocs\laravel
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env` (if not already done):

```bash
copy .env.example .env
```

Or on Linux/Mac:
```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Edit the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

For XAMPP, typical settings are:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Create Database

Create a new MySQL database using phpMyAdmin or command line:

```sql
CREATE DATABASE laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Run Migrations

Run the database migrations to create the necessary tables:

```bash
php artisan migrate
```

This will create:
- `projects` table (for project management)
- `tasks` table (for task management with priority and project relationships)

### 8. Start the Development Server

#### Option A: Using PHP Built-in Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

#### Option B: Using XAMPP

1. Ensure XAMPP Apache and MySQL services are running
2. Access the application at `http://localhost/laravel/public`

**Note:** If you're using XAMPP, you may need to configure the document root or use a virtual host.

### 9. Access the Application

Open your web browser and navigate to:
- `http://localhost:8000` (if using `php artisan serve`)
- `http://localhost/laravel/public` (if using XAMPP)

## Usage

### Creating Projects

1. Enter a project name in the "Create New Project" section
2. Click "Create Project"
3. Projects will appear in the dropdown filter

### Creating Tasks

1. Enter a task name in the "Create New Task" section
2. Optionally select a project from the dropdown
3. Click "Create Task"
4. Tasks are automatically assigned a priority based on creation order

### Managing Tasks

- **Edit Task**: Click the "Edit" button on any task to modify its name or project
- **Delete Task**: Click the "Delete" button to remove a task (priority will be automatically reordered)
- **Reorder Tasks**: Click and drag tasks up or down to reorder them. Priority numbers update automatically
- **Filter by Project**: Use the project dropdown at the top to filter tasks by project

### Task Priority

- Priority is automatically assigned when tasks are created (#1, #2, #3, etc.)
- When you drag and drop tasks to reorder them, priorities update automatically
- Priority #1 is the highest priority (shown at the top)
- When a task is deleted, remaining tasks are automatically reordered

## Project Structure

```
laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── TaskController.php      # Task CRUD operations
│   │       └── ProjectController.php  # Project management
│   └── Models/
│       ├── Task.php                    # Task model
│       └── Project.php                 # Project model
├── database/
│   └── migrations/
│       ├── *_create_projects_table.php
│       └── *_create_tasks_table.php
├── resources/
│   └── views/
│       └── tasks/
│           └── index.blade.php        # Main task management view
└── routes/
    └── web.php                         # Application routes
```

## Technologies Used

- **Laravel 9** - PHP framework
- **MySQL** - Database
- **Tailwind CSS** - Styling
- **SortableJS** - Drag-and-drop functionality
- **Blade** - Templating engine

## Troubleshooting

### Database Connection Issues

- Verify MySQL service is running
- Check database credentials in `.env`
- Ensure the database exists

### Permission Issues

- Make sure `storage` and `bootstrap/cache` directories are writable:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

### Route Not Found

- Clear route cache:
  ```bash
  php artisan route:clear
  php artisan cache:clear
  ```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
