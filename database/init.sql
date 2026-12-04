CREATE DATABASE IF NOT EXISTS db;

USE db;

-- students table
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

-- courses table
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    description TEXT,
    instructor VARCHAR(100) NOT NULL
);

-- erollments table
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id)
        REFERENCES students(student_id),

    FOREIGN KEY (course_id)
        REFERENCES courses(course_id),

    UNIQUE (student_id, course_id)
);

-- dummy data
INSERT INTO students (student_name, email)
VALUES
('John Smith', 'john@example.com'),
('Sarah Johnson', 'sarah@example.com'),
('Michael Brown', 'michael@example.com');

INSERT INTO courses (course_name, description, instructor)
VALUES
(
    'CP104',
    'Learn programming fundamentals',
    'David Brown'
),
(
    'CP363',
    'Learn relational databases and SQL.',
    'David Brown'
),
(
    'CP400v',
    'Introduction to cloud architecture.',
    'Shimaa Abdelmeguid'
);
