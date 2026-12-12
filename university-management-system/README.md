# UniAdmin — University Management System

A responsive university administration dashboard built with **HTML, CSS, JavaScript, PHP, MySQL and Bootstrap 5**.

## Features
- Dashboard with live totals for students, teachers, courses and departments
- Student directory: create, edit, delete and search
- Teacher, department and course management
- Student course enrollments
- Fee records with paid, partial and unpaid status
- Attendance register (Present, Absent, Late)
- Responsive sidebar and Bootstrap modals
- PDO prepared statements, HTML output escaping and CSRF tokens on POST forms

## Requirements
- PHP 8.1+ with PDO MySQL enabled
- MySQL 5.7+ / MariaDB 10.4+
- Apache (XAMPP, WAMP, MAMP or LAMP)

## Run locally (XAMPP)
1. Download or clone this repository into `C:\xampp\htdocs\university-management-system`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/university.sql`, then click **Import**.
5. If your MySQL username/password differs from XAMPP defaults, update `config/database.php`.
6. Visit `http://localhost/university-management-system/`.

The default local database settings are `localhost`, database `university_management`, username `root`, and an empty password. Change these for your own environment.

## GitHub upload
```bash
git init
git add .
git commit -m "Initial University Management System"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/university-management-system.git
git push -u origin main
```

## Important notes
- This repository is a local-development/academic starter project. It does **not** include a production admin login yet; do not expose it publicly with real student data.
- Use a strong database password and HTTPS before deployment. Keep secrets out of GitHub.
- The SQL file inserts a small set of demo records. Remove the optional demo-data section at the bottom if you want a blank database.
- Bootstrap and Bootstrap Icons are loaded from jsDelivr, so an internet connection is needed for those assets.

## Project structure
```text
university-management-system/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/database.php
├── database/university.sql
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── attendance.php
├── courses.php
├── departments.php
├── enrollments.php
├── fees.php
├── index.php
├── manage.php
├── students.php
├── teachers.php
└── README.md
```
