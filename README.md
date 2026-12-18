# HireFlow – Employer & Employee Portal

A combined PHP 8+ / MySQL portal with separate employer and employee workspaces.

## 1. Requirements
- PHP 8+ with PDO MySQL and Fileinfo extensions
- MySQL 5.7+/MariaDB 10.3+
- Apache (XAMPP or LAMP)

## 2. Install on Linux (Apache/LAMP)
1. Copy this folder into your Apache document root, for example `/var/www/html/HireFlow_Employer_Employee_Portal/`.
2. Create the database `student` in phpMyAdmin or MySQL.
3. Import the included `database.sql` into the `student` database. The script creates/extends the required tables and does not drop existing application tables or records. Back up your database before importing.
4. Open `config.php` and set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` to a MySQL account that has privileges on `student`. The defaults are `localhost`, `student`, `root`, and an empty password; many Linux installations use different credentials. Never assume the defaults are correct.
5. Ensure Apache can write to the `uploads/` directory (the application creates it when needed).
6. Open `http://localhost/HireFlow_Employer_Employee_Portal/login.php`.

## 3. Install on XAMPP
1. Copy the folder into `htdocs`.
2. Start Apache and MySQL.
3. Create/select database `student` and import `database.sql`.
4. Set the actual MySQL username/password in `config.php` (common XAMPP default: `root` with an empty password, unless changed).
5. Visit `http://localhost/HireFlow_Employer_Employee_Portal/login.php`.

## 4. Demo accounts
- Employer: username `student`, password `student` (created automatically at employer login if absent).
- Employee: username `employee`, password `employee` (created automatically at employee login if absent).
- You can also create your own employee account from **Create employee account**.

Change demo passwords before using real data.

## 5. Main pages
- Employer login: `login.php`
- Employer workspace: `index.php`, `post-job.php`, `interviews.php`, `profile.php`, `notifications.php`
- Employee login: `employee-login.php`
- Employee registration: `employee-signup.php`
- Employee workspace: `employee/index.php`, `employee/jobs.php`, `employee/interviews.php`, `employee/profile.php`, `employee/notifications.php`

Both login pages link to the other login page. Both workspaces share the `student` database.

## 6. Troubleshooting
- `Access denied for user`: correct the DB credentials in `config.php`; this is a MySQL account/privilege issue, not a SQL syntax error.
- `Unknown database student`: create `student`, then import `database.sql`.
- Missing employer profile: sign out and sign in again; if the employer record is absent, the demo employer is recreated by the login page.
- Upload errors: ensure the web server can write to the project directory's `uploads/` folder.

## Security note
This is a local demo project. Before public deployment, add CSRF protection, email verification, password reset, rate limiting, HTTPS, stricter upload validation and remove/change demo credentials.
