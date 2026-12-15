# INTEGRATED SEMESTER PROJECT LABORATORY REPORT

## Experiment Number and Title
**Integrated Semester Project: Development of a University Student Information Management Portal**

## Date of Experiment
**Tuesday, 15 December 2026**  
**Laboratory session: 8:00 AM – 11:00 AM**

## 1. Aim of the Experiment
To design and implement a web-based University Student Information Management Portal that enables a university department to manage student information, academic programmes and student enquiries.

## 2. Specific Learning Objectives
By the end of the project, the student should be able to:
1. Design a multi-page web application using HTML and PHP.
2. Apply CSS styling and responsive design.
3. Create and connect a MySQL database to a PHP application.
4. Implement student registration, login and logout.
5. Use sessions to control access to protected pages.
6. Perform student record creation, retrieval, updating and deletion.
7. Search student records and display results in HTML tables.
8. Apply basic security controls to a web application.
9. Deploy and test the application on a local web server.

## 3. Required Software and Equipment
- Computer with a modern web browser.
- Linux, Windows or macOS operating system.
- Apache web server (XAMPP, LAMP or equivalent).
- PHP 8.0 or later.
- MySQL or MariaDB.
- phpMyAdmin or MySQL command-line client.
- Text editor or IDE such as Visual Studio Code.

## 4. Background Theory
A Student Information Management Portal is a web-based information system used to store, retrieve and maintain student information. A web browser sends HTTP requests to the server. Apache receives the requests and executes PHP scripts. PHP validates submitted information and communicates with MySQL to store or retrieve records.

HTML provides the structure of the pages, while CSS controls layout, typography and responsive presentation. PHP sessions maintain authenticated user state between requests. MySQL stores account and student information in relational tables.

The application uses two principal database tables:
- `users`: stores account credentials, email, registration number and access role.
- `students`: stores student profile information and optionally links a profile to a user account.

Basic security controls include password hashing, prepared SQL statements, output escaping, session ID regeneration, role checks and CSRF tokens.

## 5. Experimental Procedure
1. Install and start Apache and MySQL.
2. Create a project folder named `university_student_portal` in the web server document root.
3. Create the database by importing `database.sql` into MySQL.
4. Configure the database connection in `config.php`.
5. Create the shared functions in `functions.php`.
6. Develop the department homepage in `index.php`.
7. Implement student registration in `register.php`.
8. Implement login and logout in `login.php` and `logout.php`.
9. Implement the role-aware dashboard in `dashboard.php`.
10. Implement student record listing and searching in `students.php`.
11. Implement record creation and updating in `student_form.php`.
12. Implement record deletion in `delete_student.php`.
13. Apply responsive styling using `style.css`.
14. Register an account and promote it to administrator using the SQL command in the README.
15. Test the application's required functions using the test plan in Section 10.

## 6. Source Code and Implementation
The complete source code is supplied in the project folder. The main implementation files are:

| File | Purpose |
|---|---|
| `index.php` | Department homepage and navigation |
| `register.php` | Student account registration |
| `login.php` | User authentication |
| `logout.php` | Session termination |
| `dashboard.php` | Student or administrator dashboard |
| `students.php` | Search and retrieve student records |
| `student_form.php` | Add and update student records |
| `delete_student.php` | Delete student records |
| `config.php` | MySQL connection using PDO |
| `functions.php` | Shared session, security and layout functions |
| `database.sql` | Database and table creation |
| `style.css` | Responsive interface styling |

### Database design
The `users` table stores authentication information. The `students` table stores student profile details. A student account can be linked to its profile through `students.user_id`.

### Security implementation
- Passwords are stored as hashes, not plain text.
- Prepared statements are used for database queries that include user input.
- Output is escaped before being rendered in HTML.
- Session IDs are regenerated after successful authentication.
- Protected pages require a valid session.
- Student record management requires the administrator role.
- POST forms use CSRF tokens.
- Server-side validation is performed before database writes.

## 7. Screenshots of Results
Insert genuine screenshots captured after running the application. The following screenshots should be included in the submitted report:
1. Department homepage.
2. Student registration page.
3. Successful registration or login page.
4. Student dashboard.
5. Administrator dashboard.
6. Student records table.
7. Search results.
8. Add or update student form.
9. Delete confirmation and resulting records table.
10. Responsive view on a narrow/mobile screen.

**Screenshot placeholders:** The screenshots are not fabricated or included in this package. Capture them from the running application and insert them here before submission.

## 8. Testing and Observations
Use the following test plan and record the actual result after running each test.

| Test | Procedure | Expected result |
|---|---|---|
| Homepage | Open the project URL | Department homepage and navigation display |
| Registration | Submit valid student details | Account and student profile are created |
| Duplicate registration | Reuse an email or registration number | Duplicate registration is rejected |
| Invalid email | Submit an invalid email | Validation error is displayed |
| Login | Submit valid credentials | User is authenticated and redirected to dashboard |
| Invalid login | Submit incorrect credentials | Generic login error is displayed |
| Session protection | Open dashboard while logged out | User is redirected to login |
| Search | Search by name, email, registration number or programme | Matching records are displayed |
| Add record | Administrator adds a student | New record appears in the records table |
| Update record | Administrator edits a student | Updated information is displayed |
| Delete record | Administrator confirms deletion | Record is removed |
| Authorization | Student opens administrator records page | Access is denied |
| Logout | Select logout | Session ends and login page is displayed |
| Responsive layout | Open on a narrow screen | Navigation and content adapt to screen width |

## 9. Challenges Encountered and Solutions
The following are anticipated implementation issues; replace or supplement them with challenges actually encountered during the laboratory session.

| Possible challenge | Solution |
|---|---|
| Database connection failure | Verify MySQL is running and check credentials in `config.php` |
| Page not found | Confirm the folder is inside the web server document root and use the correct URL |
| Duplicate student details | Apply unique constraints and server-side duplicate checks |
| Unauthorized access | Use session checks and role-based authorization |
| SQL injection risk | Use PDO prepared statements |
| Layout problems on mobile | Use CSS media queries and flexible layouts |

## 10. Conclusion
The project provides an implementation of a University Student Information Management Portal using HTML, CSS, PHP and MySQL. It includes a department homepage, student registration and authentication, role-aware dashboards, student record search and CRUD operations, session management and basic security controls. Final confirmation of each requirement should be based on the tests performed on the running application.

## 11. Review Questions
1. **What is the purpose of a student information management portal?**  
   It provides a central system for managing and retrieving student information.

2. **What is the role of HTML in this project?**  
   HTML defines the structure and content of the web pages.

3. **What is the role of CSS?**  
   CSS controls the presentation, layout and responsive appearance of the portal.

4. **Why is PHP used?**  
   PHP processes requests, validates data, manages sessions and communicates with MySQL.

5. **Why is MySQL used?**  
   MySQL stores account and student information in structured relational tables.

6. **What is session management?**  
   It maintains information about an authenticated user across multiple HTTP requests.

7. **What is CRUD?**  
   CRUD means Create, Read, Update and Delete.

8. **Why should passwords be hashed?**  
   Hashing prevents the application from storing users' original passwords in plain text.

9. **What is SQL injection?**  
   It is an attack in which malicious SQL input attempts to alter a database query. Prepared statements help prevent it.

10. **Why is responsive design important?**  
    It allows the portal to adapt to different screen sizes and devices.

## 12. Mapping to the PDF Functional Requirements
| PDF requirement | Implementation |
|---|---|
| Homepage with department information | `index.php` |
| Navigation menu | Shared navigation in `functions.php` |
| Student registration | `register.php` |
| Student login and logout | `login.php`, `logout.php` |
| Student dashboard | `dashboard.php` |
| Student records management | `students.php`, `student_form.php`, `delete_student.php` |
| Search and retrieve records | Search form and query in `students.php` |
| Update student information | `student_form.php` |
| Delete student records | `delete_student.php` |
| Display information using HTML tables | `students.php` |
| CSS styling and responsive design | `style.css` |
| Session management | `functions.php`, `login.php`, protected pages |
| PHP with MySQL | `config.php` and PHP page scripts |
| Basic security controls | Password hashing, prepared statements, CSRF, escaping and authorization |
| Deploy on a web server | Installation instructions in `README.md` |

## 13. Submission Checklist
- [ ] Import `database.sql`.
- [ ] Configure database credentials.
- [ ] Run the application on Apache.
- [ ] Register a student account.
- [ ] Promote an administrator account.
- [ ] Test all functional requirements.
- [ ] Capture genuine screenshots and insert them in Section 7.
- [ ] Replace anticipated challenges with actual observations.
- [ ] Confirm all pages work before submission.
