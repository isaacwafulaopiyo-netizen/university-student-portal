# University Student Information Management Portal

A PHP/MySQL web application implementing the requirements in the supplied Integrated Semester Project PDF.

## Requirements
- PHP 8.0+ (8.1+ recommended)
- MySQL 5.7+ or MariaDB
- Apache (XAMPP, LAMP or equivalent)
- PHP PDO MySQL extension

## Installation using XAMPP on Linux
1. Extract the `university_student_portal` folder.
2. Copy it into your web server document root. For XAMPP this is commonly `/opt/lampp/htdocs/`.
3. Start Apache and MySQL from XAMPP.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `database.sql` (or paste its contents into the SQL tab).
6. Open `config.php` and set the database username and password to match your MySQL setup. The defaults are `root` and an empty password.
7. Visit `http://localhost/university_student_portal/`.
8. Register a student account.
9. To create the first administrator, open phpMyAdmin, select `university_portal`, open the SQL tab and run:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
   ```
   Replace the email with the account you registered.
10. Log out and log back in. The administrator will see the Student records link.

## Main files
- `index.php`: department homepage
- `register.php`: student registration
- `login.php`, `logout.php`: authentication and logout
- `dashboard.php`: role-aware student/admin dashboard
- `students.php`: search and list student records (admin)
- `student_form.php`: add and update student records (admin)
- `delete_student.php`: delete student records (admin)
- `config.php`: PDO database connection
- `functions.php`: sessions, escaping, CSRF and shared page layout
- `style.css`: responsive styling
- `database.sql`: database and table definitions
- `LAB_REPORT.md`: laboratory report following the 13-section format in the supplied PDF

## Security controls included
- Password hashing with `password_hash()` and verification with `password_verify()`
- PDO prepared statements
- Session ID regeneration after successful login
- Session-based authentication and administrator authorization
- CSRF tokens on POST forms
- Output escaping with `htmlspecialchars()`
- Server-side validation
- Confirmation before record deletion

## Notes and limitations
- The project starts with no sample student records.
- The first administrator is promoted manually using the SQL statement above.
- This is a teaching project. Before public deployment, use HTTPS, secure production database credentials, disable verbose PHP errors, configure secure cookie settings, implement backups, and review authorization and privacy requirements.
- The PDF does not specify a real university name, department profile, branding, student fields beyond the project description, or deployment host. Generic department wording and common student fields are therefore used and can be customized.
# university-student-portal
