
==================================================
              STUDENT COURSE PORTAL
                  WP2 PROJECT
          Syrian Virtual University (SVU)
==================================================

Course: Web Programming 2 (WP2)
Instructor: Dr. Basel Al-Khatib

PROJECT TEAM
--------------------------------------------------
MohamadSubhi_430022
RAHAF_440595
Faten_42229
zaher_425952
Ali_459023

PROJECT DESCRIPTION
--------------------------------------------------
A dynamic web application that allows students to
register, log in, browse available courses, enroll
in courses, and manage their course enrollments.

TECHNOLOGIES
--------------------------------------------------
- HTML5
- CSS3
- JavaScript
- Bootstrap 5.3
- PHP
- MySQL
- AJAX
- JSON
- PHP Sessions
- Cookies
- PDO

MAIN FEATURES
--------------------------------------------------
- Student registration and authentication.
- Secure password hashing.
- Student dashboard.
- Course browsing and searching.
- JSON-based course API.
- AJAX course enrollment and cancellation.
- Enrollment statistics.
- Light and dark mode.
- Cookie-based theme preferences.
- Responsive web design.
- CSRF protection.
- Prepared SQL statements.
- Login attempt limiting.

LOCAL INSTALLATION
--------------------------------------------------
1. Install XAMPP.
2. Copy the WP2 folder into the htdocs directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import the database.sql file once.
6. Check the database settings in db.php.
7. Open the following URL:

   http://localhost/WP2/

DATABASE CONFIGURATION (LOCAL)
--------------------------------------------------
Host: localhost
Port: 3306
Database: wp2_portal
Username: root
Password: (empty)

TEST ACCOUNT
--------------------------------------------------
Name: Test Student
Email: student@example.com
Password: Student@2027

Create this account using register.php if it does
not already exist after database installation.

ONLINE HOSTING
--------------------------------------------------
URL: To be added after deployment.

PROJECT STRUCTURE
--------------------------------------------------
WP2/
    index.php
    register.php
    login.php
    logout.php
    dashboard.php
    courses.php
    db.php
    database.sql
    README.txt

    api/
        courses.php

    ajax/
        enroll.php
        unenroll.php

    includes/
        header.php
        footer.php

    assets/
        style.css
        script.js

==================================================
                 END OF FILE
==================================================
