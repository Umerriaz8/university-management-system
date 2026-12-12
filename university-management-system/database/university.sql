CREATE DATABASE IF NOT EXISTS university_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_management;

CREATE TABLE departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(120) NOT NULL,
  hod_name VARCHAR(120) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  gender VARCHAR(20) NULL,
  department_id INT NULL,
  admission_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_students_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NULL,
  phone VARCHAR(30) NULL,
  designation VARCHAR(100) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(150) NOT NULL,
  course_code VARCHAR(30) NOT NULL UNIQUE,
  credit_hours TINYINT UNSIGNED NOT NULL DEFAULT 3,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  course_id INT NOT NULL,
  semester VARCHAR(50) NOT NULL,
  enrollment_date DATE NOT NULL,
  UNIQUE KEY uq_student_course_semester (student_id, course_id, semester),
  CONSTRAINT fk_enroll_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_enroll_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE fees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  total_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  paid_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  due_date DATE NULL,
  payment_status ENUM('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fees_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  course_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Present','Absent','Late') NOT NULL DEFAULT 'Present',
  UNIQUE KEY uq_attendance (student_id, course_id, attendance_date),
  CONSTRAINT fk_attendance_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_attendance_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Optional demo data (remove this section if you want an empty database)
INSERT INTO departments (department_name, hod_name) VALUES
('Software Engineering','Dr. Ahmed Khan'),
('Computer Science','Dr. Sara Malik'),
('Information Technology','Dr. Usman Ali');

INSERT INTO students (full_name,email,phone,gender,department_id,admission_date) VALUES
('Umer Riaz','umer@example.com','03001234567','Male',1,'2024-09-01'),
('Ayesha Noor','ayesha@example.com','03007654321','Female',2,'2024-09-01'),
('Hamza Shah','hamza@example.com','03111234567','Male',3,'2025-01-15');

INSERT INTO teachers (full_name,email,phone,designation) VALUES
('Dr. Ahmed Khan','ahmed@example.com','03001112222','Associate Professor'),
('Ms. Sara Malik','sara.teacher@example.com','03003334444','Lecturer');

INSERT INTO courses (course_name,course_code,credit_hours) VALUES
('Database Systems','SE-301',3),
('Web Engineering','SE-302',3),
('Data Structures','CS-201',4);

INSERT INTO enrollments (student_id,course_id,semester,enrollment_date) VALUES
(1,1,'4th Semester','2026-09-01'),
(2,3,'3rd Semester','2026-09-01');

INSERT INTO fees (student_id,total_fee,paid_fee,due_date,payment_status) VALUES
(1,50000,30000,'2026-12-30','Partial'),
(2,50000,50000,'2026-12-30','Paid'),
(3,50000,0,'2026-12-30','Unpaid');

INSERT INTO attendance (student_id,course_id,attendance_date,status) VALUES
(1,1,CURRENT_DATE(),'Present'),
(2,3,CURRENT_DATE(),'Absent');
