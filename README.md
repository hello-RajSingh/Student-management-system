STUDENT MANAGEMENT SYSTEM — XAMPP SETUP
=========================================

## Live Demo

- **URL:** [https://student-portal.infy.click](https://student-portal.infy.click)
- **Hosting:** InfinityFree (PHP + MySQL)
- **Note:** Feel free to test adding, searching, and deleting dummy student records. Please avoid entering real personal details.


FEATURES
- Add a student (enrollment number, name, email, department, semester)
- Display student records from MySQL
- Search by student name or enrollment number
- Delete a record with confirmation
- JavaScript form validation
- PHP prepared statements for database operations
- Duplicate enrollment numbers are rejected by the database

REQUIREMENTS
- Windows with XAMPP installed
- Apache and MySQL running in XAMPP Control Panel
- A web browser

INSTALLATION
1. Extract the ZIP file.
2. Copy the entire "Student_Management_System" folder into:
   C:\xampp\htdocs\
   The resulting file path should be:
   C:\xampp\htdocs\Student_Management_System\index.php

3. Start Apache and MySQL from XAMPP Control Panel.
4. Open http://localhost/phpmyadmin
5. Select the SQL tab, open database.sql in a text editor, copy all its SQL,
   paste it into phpMyAdmin's SQL tab, and click Go.
   Alternatively, use Import and select database.sql.
6. Open this URL:
   http://localhost/Student_Management_System/

DATABASE CONNECTION
db.php uses the default XAMPP settings:
Host: localhost
Username: root
Password: (blank by default)
Database: student_management

If you configured a MySQL password, update db.php to match it.

QUICK TEST
1. Add a student with a unique enrollment number.
2. Confirm the new row appears in the directory.
3. Search by the student's name or enrollment number.
4. Try adding the same enrollment number again; it should be rejected.
5. Delete a test record and confirm it disappears.

FILES
index.php    Main page, insert form, search and list
db.php       MySQL connection
delete.php   Delete action
style.css    Layout and visual styling
script.js    Client-side validation and delete confirmation
database.sql Database and table creation

IMPORTANT
- This is a beginner educational mini-project, not a production-ready system.
- Use test data for your demonstration.
- Do not expose a public server with the default XAMPP root account.

## Screenshot
<img width="1913" height="963" alt="image" src="https://github.com/user-attachments/assets/f5926db9-aa23-494c-8f28-7a2d367a7786" />



