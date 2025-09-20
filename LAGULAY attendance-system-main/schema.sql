CREATE TABLE excuses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    letter VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    course_id INT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_late VARCHAR(50)
);

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255) ,
    type TINYINT(1),
    course VARCHAR(50)
);

CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_title VARCHAR(100),
    year_level INT
);