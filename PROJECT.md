# EduCore LMS

A commercial School Management System built with Laravel and Filament.

## Tech Stack

| Technology | Version |
|------------|---------|
| PHP | ^8.4 |
| Laravel | ^11.0 |
| Filament | ^3.3 |
| MySQL / MariaDB | ^10.0 |
| Livewire | ^3.8 |
| Node.js | (for build tools) |
| Vite | (frontend bundler) |

## Folder Structure

```
EduCore_LMS/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   │   └── User.php              # FilamentUser + Spatie HasRoles
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   └── Filament/
│   │       └── AdminPanelProvider.php  # Filament admin panel config
│   └── Filament/                 # Future Filament resources
│       ├── Resources/
│       ├── Pages/
│       └── Widgets/
├── bootstrap/
│   ├── app.php
│   └── providers.php             # Service provider registration
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   ├── filament.php              # Published Filament config
│   ├── permission.php            # Published Spatie Permission config
│   ├── activitylog.php           # Published Spatie Activitylog config
│   ├── dompdf.php                # Published DomPDF config
│   └── excel.php                 # Published Maatwebsite Excel config
├── database/
│   ├── factories/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── YYYY_MM_DD_create_permission_tables.php
│   │   ├── YYYY_MM_DD_create_activity_log_table.php
│   │   ├── YYYY_MM_DD_add_event_column_to_activity_log_table.php
│   │   └── YYYY_MM_DD_add_batch_uuid_column_to_activity_log_table.php
│   └── seeders/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env
├── artisan
├── composer.json
├── package.json
└── PROJECT.md
```

## Development Rules

1. **No business logic in controllers** — Use Actions, Services, or Form Requests.
2. **Filament first** — Use Filament resources for all admin CRUD; no custom admin views.
3. **Spatie Roles & Permissions** — All authorization via Spatie; no manual `Gate::define()` unless needed.
4. **Activity Log** — Log all significant model changes using Spatie Activitylog.
5. **Database** — Use MySQL/MariaDB; migrations must be reversible (use `down()`).
6. **No hardcoded values** — Use `.env`, config files, or database for configuration.
7. **Validation** — Use Form Requests for complex validation, or `$request->validate()` for simple cases.
8. **Testing** — Write tests for all new features (PHPUnit).
9. **Git** — Commit often with clear messages; use feature branches.

## Coding Standards

- **PSR-12** coding style (enforced by Laravel Pint)
- **PSR-4** autoloading
- **PHPStan** level 5+ static analysis
- **Type hints** on all methods and properties
- **Docblocks** for complex logic (optional for simple getters/setters)
- **English** for all code, comments, and commit messages
- **Namespace convention:** `App\{Feature}\{Class}`
- **Single responsibility** — one class, one concern

## Package List

| Package | Purpose | Version |
|---------|---------|---------|
| `filament/filament` | Admin panel framework | ^3.3 |
| `spatie/laravel-permission` | Roles & permissions | ^6.15 |
| `spatie/laravel-activitylog` | Activity logging | ^4.9 |
| `maatwebsite/excel` | Excel import/export | ^3.1 |
| `barryvdh/laravel-dompdf` | PDF generation | ^3.1 |
| `intervention/image` | Image manipulation | ^3.9 |
| `livewire/livewire` | Dynamic UI components | ^3.8 |
| `laravel/tinker` | REPL for Artisan | ^2.9 |
| `laravel/pint` | Code style fixer | ^1.13 (dev) |
| `laravel/sail` | Docker dev environment | ^1.26 (dev) |
| `phpunit/phpunit` | Testing framework | ^10.5 (dev) |

## Future Modules

The following modules will be built on top of this foundation:

1. **Academic Management**
   - Classes, Sections, Subjects
   - Academic years, Semesters
   - Timetables

2. **Student Management**
   - Student profiles, enrollment
   - Guardians / Parents
   - Attendance tracking

3. **Staff Management**
   - Teacher profiles
   - Staff roles & assignments
   - Payroll management

4. **Examination & Grading**
   - Exam creation & scheduling
   - Marks entry & grades
   - Report cards

5. **Finance & Billing**
   - Fee structures
   - Invoices & payments
   - Expense tracking

6. **Library Management**
   - Book catalog
   - Issue/Return tracking

7. **Communication**
   - Announcements
   - Notifications (Email/SMS)
   - Parent-teacher messaging

8. **Reports & Analytics**
   - Student performance
   - Financial reports
   - Attendance analytics

9. **Settings & Configuration**
   - School profile
   - System settings
   - Backup management

---

*Project initialized on: 2026-07-13*