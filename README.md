# VSES – Video Showcase & Evaluation System

IMS566 group project. Students upload their group assignment videos. Lecturers and outside organisations evaluate the videos.

Built with **CakePHP 5.4** (PHP 8.3), **Bootstrap 5.3** and **MySQL/MariaDB**. Bootstrap is stored in `webroot/lib`, so the app still works offline during the presentation.

---

## Module: Login, User & Admin

| Feature | Where |
|---|---|
| **Login with auto role detection.** There is one login form with email and password only. The system reads `users.role` and sends the user to `/admin`, `/lecturer`, `/student` or `/organisation`. | `UsersController::login()` |
| Logout, my profile, edit profile, change password | `UsersController` |
| **Register company.** Organisations can register themselves. The account stays *pending* until an admin approves it. | `UsersController::register()` |
| Admin manages **users**: CRUD, search, filter by role and status, activate/deactivate, unlock, **PDF export** | `Admin/UsersController` |
| Admin manages **lecturers**: CRUD, search, filter by department, classes taught | `Admin/LecturersController` |
| Admin manages **classes (kelas)**: CRUD, search and filter, assign lecturer, add or remove students, **class list PDF** | `Admin/ClassroomsController` |
| Admin **approves or rejects organisations** | `Admin/OrganisationsController` |
| **Activity log**: every login, failed login, logout, create, update, delete, approve and export. Search, filter by action and date, **PDF export** | `Admin/ActivityLogsController` + `ActivityLogComponent` |
| Role dashboards (admin stats; lecturer's classes; student's class; organisation profile) | `*/DashboardController` |

### Security
- Passwords are hashed with bcrypt. They must be at least 8 characters and contain a letter and a number.
- 5 wrong passwords in a row **lock the account for 15 minutes**. The admin can unlock it early.
- Pending and inactive accounts cannot log in. If the admin deactivates a user who is logged in, that user is logged out on their next click, because only the user id is kept in the session.
- Each role can only open its own area. A student who opens `/admin/...` is sent back to their dashboard, and the attempt is logged as `denied`.
- CSRF protection is on for every form. Delete, approve and similar actions only accept POST.
- Users cannot change their own role, status, staff/student number or class. The admin cannot delete or deactivate their own account.

---

## Setup (XAMPP)

1. Copy the project folder to `C:\xampp\htdocs\vses`.
2. In that folder run: `composer install` (answer **Y** if it asks to set folder permissions).
3. Start Apache and MySQL. In phpMyAdmin go to **Import** and choose `config/schema/vses_db.sql`. This creates the database `vses_db` with sample data.
4. Check `config/app_local.php`. The default is user `root`, empty password, database `vses_db`.
5. Open **http://localhost/vses/** in Google Chrome.

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@vses.test | Admin@123 |
| Lecturer | aisyah@vses.test | Lecturer@123 |
| Lecturer | farid@vses.test | Lecturer@123 |
| Student | amir@vses.test | Student@123 |
| Student | nurul@vses.test | Student@123 |
| Organisation (approved) | hr@techmaju.test | Org@12345 |
| Organisation (pending) | contact@kreatif.test | Org@12345 |

Change these passwords before you put the site online.

---

## ERD (this module)

```mermaid
erDiagram
    users ||--o| lecturers : "has (role=lecturer)"
    users ||--o| students : "has (role=student)"
    users ||--o| organisations : "has (role=organisation)"
    lecturers ||--o{ classrooms : teaches
    classrooms ||--o{ students : contains
    users ||--o{ activity_logs : performs

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password
        enum role "admin|lecturer|student|organisation"
        enum status "active|pending|inactive"
        varchar phone
        tinyint failed_attempts
        datetime locked_until
        datetime last_login
    }
    lecturers {
        int id PK
        int user_id FK
        varchar staff_no UK
        varchar department
        varchar position
    }
    students {
        int id PK
        int user_id FK
        varchar student_no UK
        varchar programme
        int classroom_id FK
    }
    organisations {
        int id PK
        int user_id FK
        varchar company_name
        varchar registration_no UK
        varchar industry
        text address
        varchar website
        datetime approved_at
    }
    classrooms {
        int id PK
        varchar code
        varchar course_code
        varchar course_name
        varchar semester
        int lecturer_id FK
        text description
    }
    activity_logs {
        int id PK
        int user_id FK
        varchar user_name
        varchar action
        varchar module
        varchar description
        varchar ip_address
        varchar user_agent
        datetime created
    }
```

Login data lives in `users`. Role-specific details live in their own tables (1-to-1), so the tables stay normalised and there are no empty lecturer columns on student rows.

---

## For teammates: connecting your module

**Your tables.** Link them to the tables above. For example:
- `videos.student_id → students.id` (or `classroom_id → classrooms.id` for a group video)
- `evaluations.lecturer_id → lecturers.id` **or** `evaluations.organisation_id → organisations.id`
- Or simply `evaluations.evaluator_id → users.id` and read the evaluator type from `users.role`.

**Your pages.** Put each page under the role that uses it, and it is protected automatically:

```
src/Controller/Student/VideosController.php            -> /student/videos
src/Controller/Lecturer/EvaluationsController.php      -> /lecturer/evaluations
src/Controller/Organisation/VideosController.php       -> /organisation/videos
```
```php
namespace App\Controller\Student;
class VideosController extends AppController { ... }   // only students can open it
```
For a controller that several roles share, extend `App\Controller\AppController` and set
`protected array $allowedRoles = ['lecturer', 'organisation'];`.

**The logged-in user.** In a controller, call `$this->currentUser()` (a `User` entity: `->id`, `->name`, `->role`). In a template, use `$currentUser`.

**Logging activity.** Add one line wherever something happens:
```php
$this->ActivityLog->record('create', 'Uploaded video "' . $video->title . '"', 'Videos');
```

**PDF export.**
```php
use App\Service\PdfExporter;
return (new PdfExporter())->download($this, 'Lecturer/Evaluations/pdf', compact('evaluations'), 'evaluations.pdf');
```

**Menu links.** Add your link to the right role in `templates/element/navbar.php`. Example lines are commented there.

**Forms.** `$this->Form->control(...)` already outputs Bootstrap 5 markup and red error messages. Use the `'help' => '...'` option to add grey help text.

---

## Main files of this module

```
config/schema/vses_db.sql            database + sample data
config/routes.php                    /login /logout /register /profile + role prefixes
src/Application.php                  authentication setup
src/Controller/AppController.php     login, status and role check on every page
src/Controller/UsersController.php   login, logout, register, profile, password
src/Controller/Component/ActivityLogComponent.php
src/Controller/Admin/*               admin area
src/Controller/{Lecturer,Student,Organisation}/*   role areas (dashboards)
src/Model/Table/*, src/Model/Entity/*
src/Service/PdfExporter.php          dompdf wrapper
src/View/Helper/FormHelper.php       Bootstrap form markup
templates/layout/{default,auth,pdf}.php
templates/element/navbar.php
webroot/css/app.css, webroot/js/app.js
```
