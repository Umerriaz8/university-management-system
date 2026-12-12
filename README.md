# University Management System

A modern and responsive University Management System built using **PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap**. This project provides an admin dashboard to manage university operations, students, teachers, departments, courses, enrollments, fees, and attendance.

## Features

- **Dashboard:** Overview of university records and fee summaries.
- **Student Management:** Add, view, edit, delete, and search student records.
- **Department Management:** Manage university departments.
- **Teacher Management:** Maintain teacher information.
- **Course Management:** Manage courses and their details.
- **Enrollment Management:** Manage student course enrollments.
- **Fee Management:** Track student fee records.
- **Attendance Management:** Maintain student attendance.
- **Responsive Design:** Modern dashboard layout for different screen sizes.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Bootstrap

## Project Structure

```text
university-management-system/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
├── config/
│   └── database.php
│
├── database/
│   └── university.sql
│
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── index.php
├── students.php
├── departments.php
├── teachers.php
├── courses.php
├── enrollments.php
├── fees.php
├── attendance.php
└── README.md
```

## Installation

1. Install [XAMPP](https://www.apachefriends.org/).
2. Clone or download this repository.
3. Place the project folder inside XAMPP's `htdocs` directory.
4. Start **Apache** and **MySQL** from the XAMPP Control Panel.
5. Open phpMyAdmin: `http://localhost/phpmyadmin/`
6. Create a database or import the provided `database/university.sql` file.
7. Configure your database credentials in `config/database.php`.
8. Open the project in your browser:

```text
http://localhost/university-management-system/
```

## Database Configuration

Update the database connection settings in `config/database.php` according to your MySQL configuration.

## Important Note

This is an academic starter project. It does not currently include an admin login/authentication system and should be enhanced before production use.

## Author

**Umer Riaz**

Software Engineering Student

## License

This project is available for educational and learning purposes.
