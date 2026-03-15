# SchoolDash - Laravel Backend API

A RESTful API backend built with Laravel 12 for the SchoolDash Academic Portal System.

---

## Requirements
- PHP 8.2+
- Composer
- MySQL (XAMPP)
- Node.js (optional)

---

## Setup Instructions
```bash
cd BACK_END_FinalLab

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate --seed

php artisan serve
```

---

## Environment Variables (`.env`)
```
APP_NAME=SchoolDash
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=acad_portal_db
DB_USERNAME=root
DB_PASSWORD=
```

---

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/login` | Login and get token |
| POST | `/api/logout` | Logout (requires token) |
| GET | `/api/dashboard/stats` | Get dashboard statistics |
| GET | `/api/dashboard/enrollment-trends` | Monthly enrollment data |
| GET | `/api/dashboard/course-distribution` | Students per course |
| GET | `/api/dashboard/attendance-patterns` | Attendance over school days |

---

## Default Admin Account
```
Email: admin@example.com
Password: password123
```

---

## Database Seeded Data
- **500** student records with demographic information
- **24** courses across different departments
- **215** school day records (academic calendar 2024-2025)

---

## Project Structure
```
app/
├── Models/
│   ├── Student.php
│   ├── Course.php
│   ├── SchoolDay.php
│   └── User.php
├── Http/
│   └── Controllers/
│       ├── AuthController.php
│       ├── CourseController.php
│       └── DashboardController.php
database/
├── migrations/
└── seeders/
    ├── DatabaseSeeder.php
    ├── StudentSeeder.php
    ├── CourseSeeder.php
    └── SchoolDaySeeder.php
routes/
└── api.php
```
