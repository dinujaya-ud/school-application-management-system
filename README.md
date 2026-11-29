# SAMS | School Admissions Management System

SAMS is a PHP and MySQL web application for handling school admission applications. Families can submit student and guardian information through an online form. School staff can review applications in role based dashboards, while super admins also manage system accounts.

> **Dashboard refresh:** Dashboard figures and application statuses are retrieved from MySQL when a dashboard page loads. Refreshing the page fetches the latest saved database state, so newly submitted or reviewed applications appear after refresh. The current project does not automatically update an already open page using polling, WebSockets, or server sent events.

## Screenshots

The screenshots below are cropped to remove the browser address bar and Windows taskbar.

### Landing page

![SAMS landing page](screenshots/landing-page.png)

### Login page

![SAMS login page](screenshots/login.png)

### Admission application form

Selecting **Apply now** opens the student admission form. It collects admission, student, guardian, emergency contact, and supporting document checklist information. Submissions are sent to `insert.php` and saved in MySQL.

![School admission application form](screenshots/application-form.png)

### User dashboard — view only

Users can browse the application list and open application details. They cannot approve or return applications, or create and delete accounts.

![User dashboard](screenshots/user-dashboard.png)

### Admin dashboard — application review

Admins can view application details and approve or return pending applications. They do not have the super admin's user management privileges and cannot create or delete user accounts.

![Admin dashboard](screenshots/admin-dashboard.png)

### Super admin dashboard

The super admin dashboard includes application totals, status counts, recent applications, and an overview.

![Super admin dashboard overview](screenshots/super-admin-dashboard.png)

Super admins can also review applications and manage system accounts.

![Super admin application review](screenshots/super-admin-applications.png)

![Super admin user management](screenshots/super-admin-users.png)

### Application details

Selecting **View** opens the selected application record as a details table.

![Application details page](screenshots/application-details.png)

## Role permissions

| Role | Application access | Approve or return | Create or delete users |
| --- | --- | --- | --- |
| **User** | View application list and details | No | No |
| **Admin** | View and review applications | Yes, for pending applications | No |
| **Super admin** | View and review applications | Yes, for pending applications | Yes |

This is role based access: dashboard pages check the authenticated PHP session and the role assigned to that session. Knowing or pasting a dashboard URL alone does not grant access to that dashboard.

## Features

- Public landing page with links to login and the admission form.
- Student admission form for admission details, personal information, guardian and emergency contacts, and a document checklist.
- Applications saved to `school_db.school_applications` with a default `pending` status.
- Login backed by `sams_auth.users`, PHP sessions, and role based dashboard routing.
- Dashboard totals, approved/pending/returned counts, recent applications, and application listings.
- Application detail page opened from **View**.
- Admin and super admin review actions to approve or return pending applications.
- Super admin tools to create and delete user accounts.
- Dashboard data reflects the latest database state after a page load or refresh.

## Security measures in the current code

- **Session and role checks:** `user-dashboard.php`, `admin-dashboard.php`, and `super-dashboard.php` start a PHP session and check for the expected logged-in user and role before rendering the dashboard.
- **Password hashing:** Login checks passwords with PHP's `password_verify()`. The super admin account creation form stores passwords with `password_hash()`.
- **Prepared statements and bound parameters:** The login username lookup, application status updates, and super admin account insert/delete actions use prepared statements with bound parameters to help prevent SQL injection through those values.
- **Cache control:** Dashboard pages send no-store/no-cache headers to discourage the browser from displaying a cached dashboard after navigation.

These are the protections implemented in the described flows, not a full security audit. `view.php` is intentionally directly reachable by application ID in this project and does not require a dashboard session.

## Technology

- PHP 8.x
- MySQL
- HTML, CSS, and JavaScript
- Bootstrap CSS (local `bootstrap.min.css`; `school.html` also references Bootstrap 5.3.3 from jsDelivr)
- XAMPP for local development

## Project files

| File | Purpose |
| --- | --- |
| `home.html` | Public landing page |
| `school.html` | Admission application form |
| `insert.php` | Receives form submissions and inserts application data |
| `login.php` | Login, password verification, and role based routing |
| `user-dashboard.php` | Read only application dashboard for the user role |
| `admin-dashboard.php` | Application dashboard and approve/return actions for admins |
| `super-dashboard.php` | Application review and account management for super admins |
| `view.php` | Displays a selected application record |
| `school_db.sql` | Schema and sample data for the `school_applications` table |
| `sams_auth.sql` | Schema and sample accounts for the `users` table |
| `bootstrap.min.css` | Local Bootstrap stylesheet |
| `style.css` | Admission form styles |
| `logo.jpg` | Logo displayed on the admission form |
| `screenshots/` | Cropped product screenshots used in this README |
| `.gitignore` | Excludes the `.idea/` directory from Git |

## Requirements

- XAMPP with Apache, MySQL, and PHP, or a compatible PHP/MySQL environment
- PHP extensions for `mysqli` and PDO MySQL
- A modern web browser
- Internet access for external assets referenced by the pages, including Google Fonts, Font Awesome, and the Bootstrap CDN reference in `school.html`

## Local setup with XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Place the project folder under the XAMPP web root, for example `C:\xampp\htdocs\project2.0`.
3. In phpMyAdmin, create two databases named `school_db` and `sams_auth`.
4. Select `school_db` and import `school_db.sql`. Then select `sams_auth` and import `sams_auth.sql`.
5. The PHP files currently connect to MySQL at `localhost` with username `root` and a blank password. Update the connection settings in the PHP files if your MySQL setup uses different credentials.
6. Visit [http://localhost/project2.0/home.html](http://localhost/project2.0/home.html).
7. Choose **Apply now** to submit an application, or **Login** to enter a dashboard.

### Demo login accounts

The included authentication SQL seed data is intended for local setup and includes these demo accounts:

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin@1234` |
| Super admin | `dinujaya` | `dinujaya` |
| User | `user` | `user@1234` |

Use these credentials for a local demonstration only. Change or remove them before making the application available to other users or deploying it.

## Application flow

```text
home.html
  ├── Login → login.php → session and role check → user/admin/super-admin dashboard
  └── Apply now → school.html → insert.php → school_db.school_applications

Application list → View → view.php?id=<application_id>
```

## Database overview

- **`school_db.school_applications`** stores admission, student, guardian, emergency contact, document checklist, and office use fields. New records default to `pending`; review actions can set the status to `approved` or `returned`.
- **`sams_auth.users`** stores unique usernames, password hashes, roles (`user`, `admin`, or `super admin`), and account creation timestamps.

## Current scope and limitations

- SAMS is a school admissions system; it is not a job search or recruitment platform.
- Dashboard data is refreshed on page load. The page does not update continuously while left open.
- The Reports panels are interface placeholders; their forms do not currently save reports or upload attachments.
- The admission form includes a document checklist but does not upload document files.
- Database connection values are embedded in the PHP source and use the default XAMPP root account. For deployment, use a least privilege database account and keep credentials out of source code.
- The SQL files include sample records. Use a clean database or remove demonstration data before real use.

## Before production use

Before handling real student or family information, review input validation, HTML output escaping, CSRF protection for state changing forms, session cookie settings, database privileges, HTTPS, backups, and privacy requirements. Keep PHP and MySQL updated and test each role with separate accounts.

## License

No license file is included. Contact the project owner before redistributing or reusing this code.
