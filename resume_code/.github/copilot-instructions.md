# Laravel Resume Builder - AI Coding Agent Instructions

## Project Overview
This is a **Laravel 12** web application for creating and sharing online resumes. Users authenticate via **Laravel Breeze**, edit their personal resume data, and share a public resume page via URL (`/resume/{id}`).

## Architecture & Data Model

### Core Models
- **User** (`app/Models/User.php`): Extended with resume fields (phone, address, birthday, age, skills, education_text, hobbies, photo)
- **Education** (`app/Models/Education.php`): One-to-many relationship with User (year_from, year_to, school, place)

### Key Routes (`routes/web.php`)
- `/` - Welcome page (public)
- `/dashboard` - Authenticated resume editor (uses `ResumeController@edit`)
- `/resume/update` - POST endpoint for saving resume data (auth required)
- `/resume/{id}` - **Public** resume view (no auth required)

### Controller Pattern
**ResumeController** handles three main flows:
- `edit()` - Shows authenticated user's resume form
- `update()` - Validates and saves resume changes
- `show($id)` - Displays any user's public resume

## Development Workflow

### Initial Setup
```powershell
composer setup  # Runs install, .env creation, key:generate, migrations, npm install & build
```

### Development Mode
```powershell
composer dev  # Runs 4 concurrent processes: server, queue, logs (Pail), and Vite
```

### Testing
```powershell
composer test  # Clears config and runs Pest tests
```

## Tech Stack & Conventions

### Frontend
- **Blade templates** in `resources/views/` (note: multiple view files exist - `edit-resume.blade.php`, `resume.blade.php`, and `resume/` directory)
- **Tailwind CSS 3** via Vite with `@tailwindcss/forms`
- **Alpine.js** for interactive components
- Custom CSS in `resources/css/style.css` (compiled to `public/css/`)

### Backend
- **PHP 8.2+** with Laravel 12
- **Pest** testing framework (not PHPUnit)
- **Laravel Breeze** for authentication scaffolding
- SQLite default (see `database/database.sqlite`)

### Database Patterns
- Migrations use conditional column checks: `if (!Schema::hasColumn('users', 'phone'))` to prevent duplicate column errors
- Migration naming: Custom migration `001_01_01_000000_add_resume_fields_to_user_table.php` runs before standard Laravel migrations

## Project-Specific Conventions

### Resume Data Storage
- Basic text fields stored directly on `users` table (skills, education_text, hobbies as text fields)
- Structured education entries use separate `educations` table with relationship
- Profile photo stored as filename string in `photo` column

### Authentication Flow
- Uses middleware `['auth']` group for protected routes
- Dashboard route doubles as the resume editor (`/dashboard` → `resume.edit` view)
- No separate admin panel; users only manage their own resume

### View Organization
Views exist in multiple locations - check both root-level blade files (`edit-resume.blade.php`, `resume.blade.php`) and organized directories (`views/resume/`, `views/public/`). Verify which views are actually used by controllers before editing.

## Key Files Reference
- `composer.json` - Custom scripts: `setup`, `dev`, `test`
- `routes/web.php` - Only 3 routes defined (welcome, dashboard group, public resume)
- `app/Http/Controllers/ResumeController.php` - Single controller handles all resume logic
- `database/migrations/001_01_01_000000_add_resume_fields_to_user_table.php` - Resume field additions
- `resources/views/layouts/` - Check here for master layouts (current file is `register.blade.php`)

## Common Tasks
- **Add resume field**: Update User model `$fillable`, create migration, add to form view, update validation in `ResumeController@update`
- **Modify public resume**: Edit `resume/public.blade.php` view (verify path via controller)
- **Add authentication requirement**: Add route to middleware group in `routes/web.php`
- **Run migrations**: `php artisan migrate` (SQLite DB auto-created on first run)
