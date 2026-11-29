# SAMS — School Admissions Management System

SAMS is a PHP and MySQL web application for collecting school admission applications and reviewing them through role-based dashboards. Families can complete an online admission form; staff can review applications and update their status; a super admin can manage dashboard users.

> **Project scope:** This repository implements school admissions. It does not currently implement job listings, job search, or recruitment features. “Real time” in the current code means dashboard data is read from MySQL when a dashboard page loads; it does not use live push updates or automatic polling.

## What it does

- Public landing page with a link to the application form and staff login.
- Admission form for student, guardian, emergency-contact, previous-school, and supporting-document checklist details.
- Saves form submissions to the `school_applications` table with an initial `pending` status.
- Login backed by the `users` table, PHP sessions, and `password_verify()`.
- Role dashboards for `user`, `admin`, and `super admin`.
- Application totals and status counts, recent submissions, and application detail pages.
- Admin and super-admin actions to approve or return pending applications.
- Super-admin account creation and deletion.

## Technology

- PHP 8.x (the included SQL export was generated with PHP 8.2)
- MySQL or MariaDB
- HTML, CSS, and JavaScript
- Bootstrap styling (local `bootstrap.min.css` and a Bootstrap 5.3.3 CDN reference in the application form)
- XAMPP is the intended local development environment

## Project files

| File | Purpose |
| --- | --- |
| `home.html` | Public SAMS landing page |
| `school.html` | School admission application form |
| `insert.php` | Accepts the form POST and inserts an application |
| `login.php` | Login page and role-based session routing |
| `user-dashboard.php` | User dashboard and application list |
| `admin-dashboard.php` | Admin dashboard, review actions, and reports placeholder |
| `super-dashboard.php` | Super-admin user controls and application dashboard |
| `view.php` | Displays one application record |
| `school_db.sql` | `school_db` schema and sample application rows |
| `sams_auth.sql` | `sams_auth` schema and sample user rows |
| `bootstrap.min.css` | Locally included Bootstrap CSS asset |
| `style.css` | Styles for the admission form |
| `logo.jpg` | Project logo used by the application form |
| `.gitignore` | Ignores the `.idea/` IDE directory |

## Run locally with XAMPP

1. Install and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the project into XAMPP's web root, for example `C:\xampp\htdocs\project2.0`.
3. Open phpMyAdmin and import `school_db.sql` and `sams_auth.sql` as separate database imports. The dumps create the `school_db` and `sams_auth` databases respectively and include sample records.
4. Check the database connection settings in the PHP files. The current project expects MySQL on `localhost`, username `root`, and a blank password. Update the connection settings in the PHP files if your local MySQL credentials differ.
5. Open [http://localhost/project2.0/home.html](http://localhost/project2.0/home.html) in a browser.
6. Use **Apply now** to submit a test application, or **Login** to access a dashboard.

The SQL export includes example application data and password hashes for example accounts. The source does not document the corresponding plaintext passwords, so no default login credentials are advertised here. For local testing, create a user through the super-admin dashboard after signing in with a known account, or replace the seed credentials with accounts and password hashes you control.

## Application flow

```text
home.html → school.html → insert.php → school_db.school_applications
                                  ↓
login.php → role dashboard → view.php
             ├─ user
             ├─ admin
             └─ super admin → sams_auth.users management
```

## Database overview

### `school_db.school_applications`

Stores admission, student, guardian, emergency-contact, document-checklist, and office-use fields. New rows default to `pending`; dashboards can change the status to `approved` or `returned`.

### `sams_auth.users`

Stores a unique username, password hash, role (`user`, `admin`, or `super admin`), and account creation time. Passwords created in the super-admin interface are hashed with PHP's `password_hash()`.

## Current limitations

- The application is an admission-management project, not a job-search system.
- Dashboard figures are generated from database queries on page load. There is no WebSocket, server-sent event, or polling implementation for live updates.
- The reports panels are presentation placeholders; their forms do not persist reports or uploaded files.
- The admission form has a document checklist, but does not upload document files.
- Database credentials are written directly in PHP and use the default XAMPP root account. Configure a dedicated database user and move credentials out of source before deployment.
- The login page links back to `home.html`; dashboard logout links to `login.php`, whose non-POST path clears the session.
- The supplied SQL files contain sample records. Use a clean database or remove sample rows before real use.

## Before deploying

This project is suitable as a local/demo starting point. Before using it with real student or family data, review access control for every page and action, add CSRF protection and input validation, escape database values in all HTML output, secure session handling, configure least-privilege database credentials, enable HTTPS, and establish a backup and privacy policy. `view.php` currently fetches a record using a query-string ID without checking the signed-in user's role or session.

## License

No license file is included. Contact the project owner before redistributing or reusing the code.
