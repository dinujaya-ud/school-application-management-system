# SAMS | School Admissions Management System

A web based school admissions portal built with PHP, MySQL, HTML, CSS, and JavaScript. SAMS lets families submit admission applications and gives school staff role based dashboards to review applications, follow their status, and manage system users.

> **Dashboard updates:** The dashboard reads application totals, statuses, recent submissions, and user records from MySQL when the page loads. Refreshing the dashboard retrieves the latest saved data, so changes appear on the next refresh. The current code does not continuously update an already open page using polling, WebSockets, or server sent events.

## Screenshots

Screenshots are cropped to show the application only, without browser address bars or Windows taskbars.

### Landing page

![SAMS landing page](screenshots/landing-page.png)

### Login

![SAMS login page](screenshots/login.png)

### Super admin dashboard

The dashboard shows total applications, approved, pending, and returned counts, recent submissions, and a status overview.

![Super admin dashboard overview](screenshots/super-admin-dashboard.png)

### Application review

Admins and super admins can inspect application rows and approve or return pending applications.

![Super admin application review](screenshots/super-admin-applications.png)

### User management

The super admin can add user accounts with a selected role and delete accounts from the users table.

![Super admin user management](screenshots/super-admin-users.png)

### User dashboard

Users can view application names, grades, statuses, cities, and open application details. The user dashboard has no controls to create accounts or change application statuses.

![User dashboard](screenshots/user-dashboard.png)

### Application details

Selecting **View** opens the selected admission record in a readable details table.

![Application details page](screenshots/application-details.png)

## Features

- Public landing page with links to the admission application form and staff login.
- Admission form for student details, admission information, parent or guardian contacts, emergency contact, and a supporting document checklist.
- New applications saved to MySQL with the default status `pending`.
- Login with PHP sessions and role based routing for `user`, `admin`, and `super admin`.
- Dashboard counts, recent applications, application listing, and application detail view.
- Admin and super admin application review actions: approve or return pending applications.
- Super admin user management: create and delete accounts.
- Dashboard data is refreshed from the database when the page is reloaded.

## Security in the current dashboard flow

- **Session checks:** `user-dashboard.php`, `admin-dashboard.php`, and `super-dashboard.php` start a PHP session and require a logged in `user_id`. Requests without the expected session are redirected to `login.php`.
- **Role checks:** Each dashboard checks the session role required for that page. A copied dashboard URL by itself does not grant access; the visitor must also have an authenticated session with the matching role.
- **Password verification and hashing:** Login checks submitted passwords with `password_verify()`. The super admin account creation form stores passwords with PHP `password_hash()`.
- **Prepared statements and bound parameters:** The login username lookup, application status updates, and super admin user insert/delete actions use prepared SQL statements and bound parameters to help prevent SQL injection through those values.
- **No cache headers:** Dashboard pages send no cache headers to discourage browsers from reusing old dashboard content after navigation.

These describe safeguards present in the code, not a complete security audit. The `view.php` detail page is intentionally available directly by application ID in this project and does not require the dashboard session.

## Technology

- PHP 8.x
- MySQL or MariaDB
- HTML, CSS, JavaScript
- Bootstrap CSS (local `bootstrap.min.css`; `school.html` also references Bootstrap 5.3.3 from jsDelivr)
- XAMPP for local development

## Project structure

| File | Responsibility |
| --- | --- |
| `home.html` | Public landing page |
| `school.html` | Admission application form |
| `insert.php` | Receives the form POST and inserts the application |
| `login.php` | Login, password verification, and role based routing |
| `user-dashboard.php` | Read only application dashboard for the `user` role |
| `admin-dashboard.php` | Admin application dashboard and review actions |
| `super-dashboard.php` | Super admin dashboard, review actions, and account management |
| `view.php` | Displays details for an application record |
| `school_db.sql` | Creates `school_db` and the `school_applications` table; includes sample rows |
| `sams_auth.sql` | Creates `sams_auth` and the `users` table; includes sample accounts with password hashes |
| `bootstrap.min.css` | Local Bootstrap CSS file |
| `style.css` | Admission form styles |
| `logo.jpg` | Logo asset used on the admission form |
| `.gitignore` | Excludes the `.idea/` directory from Git |

## Requirements

- XAMPP or another PHP and MySQL/MariaDB environment
- PHP with `mysqli` and PDO MySQL support enabled
- A modern web browser
- Internet access for external assets referenced by the pages, including Google Fonts, Font Awesome, and the Bootstrap CDN reference in `school.html`

## Local installation with XAMPP

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Place the project folder in the XAMPP web root, for example `C:\xampp\htdocs\project2.0`.
3. Open phpMyAdmin and import `school_db.sql` and `sams_auth.sql`. Each dump creates its named database and includes sample records.
4. Review the connection settings in the PHP files. The current project uses MySQL at `localhost` with username `root` and a blank password. Change the settings if your local MySQL installation uses different credentials.
5. Visit [http://localhost/project2.0/home.html](http://localhost/project2.0/home.html).
6. Choose **Apply now** to submit an application, or **Login** to open the appropriate dashboard.

The authentication SQL dump contains sample user names and password hashes, but the project does not document the corresponding plaintext passwords. Use credentials you already know or replace the seed accounts with accounts you control. A super admin can create additional accounts from the **Users** section after signing in.

## Application flow

```text
home.html
  ├── Login → login.php → session and role check → role dashboard
  │                                              ├── user: view applications
  │                                              ├── admin: review applications
  │                                              └── super admin: review + manage users
  └── Apply now → school.html → insert.php → school_db.school_applications

Application list → View → view.php?id=<application_id>
```

## Database overview

### `school_db`

The `school_applications` table stores the admission form fields, document checklist flags, creation timestamp, and `application_status`. New rows default to `pending`; review actions set the status to `approved` or `returned`.

### `sams_auth`

The `users` table stores unique usernames, password hashes, roles (`user`, `admin`, or `super admin`), and account creation timestamps.

## Known scope and limitations

- SAMS manages school admissions; it is not a job search or recruitment platform.
- Dashboard data is refreshed on page load or browser refresh. It does not live update continuously while the page remains open.
- The Reports sections are interface placeholders; their forms do not currently save reports or upload attachments.
- The admission form includes a supporting documents checklist, but does not upload document files.
- Database connection values are embedded in the PHP source and use the default XAMPP root account. Configure a least privilege database user and keep deployment secrets out of source code.
- The SQL dumps include sample data. Use a clean database or remove demonstration records before real use.

## Production readiness

Before handling real student or family information, review input validation, HTML output escaping, CSRF protection for state changing forms, session cookie settings, database privileges, HTTPS, backups, and privacy requirements. Keep PHP and MySQL/MariaDB updated and test the role checks with separate accounts for each dashboard role.

## License

No license file is included. Ask the project owner before redistributing or reusing this code.
