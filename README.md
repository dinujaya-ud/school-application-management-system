# SAMS — School Admissions Management System

SAMS is a PHP and MySQL web application for collecting school admission applications and reviewing them through role-based dashboards. Families can complete an online admission form; staff can review applications and update their status; a super admin can manage dashboard users.

> **Project scope:** This repository implements school admissions. It does not currently implement job listings, job search, or recruitment features. Dashboard data is loaded from MySQL when a dashboard page is requested; the project does not implement live push updates or automatic polling.

## Features

- Public landing page with links to the admission form and staff login.
- Admission form covering student, guardian, emergency-contact, previous-school, and supporting-document checklist details.
- Application submissions stored in MySQL with a default `pending` status.
- Login with PHP sessions, hashed password verification, and role-based routing.
- Separate `user`, `admin`, and `super admin` dashboards.
- Dashboard totals, status counts, recent applications, and application detail views.
- Admin and super-admin actions to approve or return pending applications.
- Super-admin interface for creating and deleting user accounts.

## Security features in the dashboard flow

- **Session-based dashboard access:** Dashboard pages call `session_start()` and check for a logged-in `user_id` before displaying the dashboard. A request without the expected session is redirected to `login.php`.
- **Role checks:** `user-dashboard.php`, `admin-dashboard.php`, and `super-dashboard.php` each check the session role and redirect when it does not match the dashboard's required role. Copying or pasting a dashboard URL alone does not create an authenticated session or satisfy the role check.
- **Password hashing:** Login verifies passwords with PHP's `password_verify()`. Accounts created through the super-admin user form are stored using `password_hash()` rather than storing the submitted password as plain text.
- **Prepared SQL statements and bound parameters:** The login username lookup, dashboard application status updates, and super-admin user insert/delete operations use prepared statements with bound parameters. This helps prevent SQL injection through those parameterized values.
- **Cache-control headers:** Dashboard responses send no-cache headers to discourage browsers from displaying a cached dashboard after navigation.

These protections describe the implemented login and dashboard flow. They do not mean the whole application has been security audited or that every database query and output is protected in the same way. `view.php` is intentionally a direct application detail page in this project and does not require a dashboard session.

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
| `login.php` | Login form, password verification, and role-based session routing |
| `user-dashboard.php` | Session- and user-role-checked dashboard and application list |
| `admin-dashboard.php` | Session- and admin-role-checked dashboard and application review actions |
| `super-dashboard.php` | Session- and super-admin-role-checked dashboard and user controls |
| `view.php` | Displays application details by record ID |
| `school_db.sql` | `school_db` schema and sample application rows |
| `sams_auth.sql` | `sams_auth` schema and sample user rows |
| `bootstrap.min.css` | Locally included Bootstrap CSS asset |
| `style.css` | Styles for the admission form |
| `logo.jpg` | Project logo used by the application form |
| `.gitignore` | Ignores the `.idea/` IDE directory |

## Run locally with XAMPP

1. Install and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Place the project in XAMPP's web root, for example `C:\xampp\htdocs\project2.0`.
3. Open phpMyAdmin and import `school_db.sql` and `sams_auth.sql` as separate database imports. The dumps create the `school_db` and `sams_auth` databases and include sample records.
4. Check the database connection settings in the PHP files. The current project expects MySQL on `localhost`, username `root`, and a blank password. Update the connection settings if your local MySQL credentials differ.
5. Open [http://localhost/project2.0/home.html](http://localhost/project2.0/home.html) in a browser.
6. Choose **Apply now** to submit a test application, or **Login** to access a dashboard.

The SQL export includes example user rows with password hashes, but the source does not document their plaintext passwords. For local testing, use an account whose password you know or replace the seed accounts with credentials you control. The super-admin dashboard can create accounts after signing in as a super admin.

## Application flow

```text
home.html → school.html → insert.php → school_db.school_applications
                                  ↓
login.php → session and role check → user/admin/super-admin dashboard
                                      ├─ review applications
                                      └─ super admin manages sams_auth.users

Dashboards → view.php?id=... → application details
```

## Database overview

### `school_db.school_applications`

Stores admission, student, guardian, emergency-contact, document-checklist, and office-use fields. New rows default to `pending`; dashboards can change the status to `approved` or `returned`.

### `sams_auth.users`

Stores a unique username, password hash, role (`user`, `admin`, or `super admin`), and account creation time. The super-admin account form hashes passwords with PHP's `password_hash()` function.

## Current limitations

- The application is a school-admissions system, not a job-search system.
- Dashboard figures are retrieved from the database on page load. There is no WebSocket, server-sent event, or polling implementation for live updates.
- The reports panels are interface placeholders; their forms do not persist reports or uploaded files.
- The admission form has a document checklist, but does not upload document files.
- Database credentials are written directly in PHP and use the default XAMPP root account. For deployment, configure a dedicated database user and keep credentials outside source code.
- The supplied SQL files contain sample records. Use a clean database or remove sample rows before real use.

## Before deploying

The current security measures provide useful safeguards for a local/demo application. Before using the system with real student or family data, review and strengthen input validation, output escaping, CSRF protection for state-changing forms, session cookie settings, database credentials, HTTPS, backups, and privacy practices. Keep PHP, MySQL/MariaDB, and any external assets up to date.

## License

No license file is included. Contact the project owner before redistributing or reusing the code.
