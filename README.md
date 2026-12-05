# WorkFlow – Task Management Information System

A web application for managing projects and tasks within a team. A **project manager** creates projects, adds team members and assigns tasks. **Team members** see only their own tasks and update their status. A dashboard summarises progress for each role.

**Context:** Web Development / Software Engineering project, Semester 4 (2025–2026), Licence Business Computing (BI track), Esprit School of Business. Built with Scrum in 4 sprints.

**My role:** in a team of 4, I developed the application (code, views, database), wrote the report and designed the UML diagrams.

**Stack:** Laravel 12 (PHP 8.2) · MySQL · Blade · Bootstrap 5 · MVC

![Project manager dashboard](docs/screenshots/dashboard_pm.png)

---

## Features

| Area | Project manager | Team member |
|---|---|---|
| **Authentication** | Login / logout, profile and password change | Same |
| **Users** | Create, view, edit and delete users; assign roles | – |
| **Projects** | Create, view, edit and delete projects (active / completed / on hold) | – |
| **Tasks** | Create, assign, edit and delete tasks across all projects, with search | See only their own tasks, update their status (to do → in progress → done) |
| **Dashboard** | Totals for users, projects, tasks and completed tasks; task breakdown by status; recent projects and tasks | Their own task overview |

Access is enforced by a custom **role middleware** (`role:pm`), so members can't reach management pages even by typing the URL.

## Screenshots

| Login | Tasks (manager view) | My tasks (member view) |
|---|---|---|
| ![](docs/screenshots/login.png) | ![](docs/screenshots/tasks_pm.png) | ![](docs/screenshots/my_tasks_member.png) |

## Design (UML)

| Class diagram | Sequence diagram: update task status |
|---|---|
| ![](docs/uml/class_diagram.png) | ![](docs/uml/sequence_update_task_status.png) |

The full report, with the Scrum sprints, user stories, use case and sequence diagrams, is in [`docs/WorkFlow_Project_Report.pdf`](docs/WorkFlow_Project_Report.pdf).

## Data model

- `users`: name, email, password (hashed), role (`pm` / `member`)
- `projects`: name, description, status, created by a user
- `tasks`: title, description, status, belongs to a project, assigned to a user

## How to run

```bash
composer install
cp .env.example .env        # then set your MySQL database name, user and password
php artisan key:generate
php artisan migrate --seed  # creates the tables and a demo project manager
php artisan serve
```

Demo login after seeding: `pm@workflow.tn` / `password123`

## Project structure

```
app/Http/Controllers   Auth, Dashboard, Users, Projects, Tasks, Profile
app/Http/Middleware    RoleMiddleware (project manager vs member)
app/Models             User, Project, Task
database/migrations    users, projects, tasks tables
resources/views        Blade templates (Bootstrap 5)
routes/web.php         public, authenticated and manager-only routes
docs/                  report, screenshots, UML diagrams
```

## Team

Azza Jouini, Hanna Hmouda, Salsabil Ben ElHadj, Firas Ben Salem.
