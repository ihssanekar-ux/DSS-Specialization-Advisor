CREATE DATABASE dss_speciality
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE dss_speciality;

-- 1. Students
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Specialities
CREATE TABLE specialities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NULL
) ENGINE=InnoDB;

-- 3. Criteria
CREATE TABLE criteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    criterion_type ENUM('max', 'min') NOT NULL,
    weight DECIMAL(5,2) NOT NULL CHECK (weight > 0 AND weight <= 1)
) ENGINE=InnoDB;

-- 4. Evaluations
CREATE TABLE evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    speciality_id INT NOT NULL,
    criterion_id INT NOT NULL,
    value DECIMAL(4,2) NOT NULL,
    CONSTRAINT chk_evaluation_value_range
        CHECK (value >= 1 AND value <= 10),
    CONSTRAINT uq_student_speciality_criterion
        UNIQUE (student_id, speciality_id, criterion_id),
    CONSTRAINT fk_eval_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_eval_speciality
        FOREIGN KEY (speciality_id) REFERENCES specialities(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_eval_criterion
        FOREIGN KEY (criterion_id) REFERENCES criteria(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insert 5 Students
INSERT INTO students (id, student_number, full_name, email) VALUES
(1, '20261001', 'Amina Benali', 'amina.benali@univ-guelma.dz'),
(2, '20261002', 'Yacine Mansouri', 'yacine.mansouri@univ-guelma.dz'),
(3, '20261003', 'Sara Boudiaf', 'sara.boudiaf@univ-guelma.dz'),
(4, '20261004', 'Riadh Khelifi', 'riadh.khelifi@univ-guelma.dz'),
(5, '20261005', 'Meriem Zidane', 'meriem.zidane@univ-guelma.dz');

-- Insert 4 Specialities
INSERT INTO specialities (id, name, description) VALUES
(1, 'Artificial Intelligence', 'Machine learning, deep learning, and intelligent systems.'),
(2, 'Cybersecurity', 'Network protection, cryptography, and threat analysis.'),
(3, 'Data Science', 'Statistical analysis, data mining, and predictive modeling.'),
(4, 'Information Systems and Software Engineering', 'Software architecture, databases, and information systems.');

-- Insert 6 Criteria
INSERT INTO criteria (id, name, criterion_type, weight) VALUES
(1, 'Programming', 'max', 0.20),
(2, 'Mathematics', 'max', 0.15),
(3, 'Alignment with student''s competencies', 'max', 0.20),
(4, 'Career opportunities', 'max', 0.20),
(5, 'Difficulty', 'min', 0.10),
(6, 'Personal interest', 'max', 0.15);

-- Student 1: Amina
INSERT INTO evaluations (student_id, speciality_id, criterion_id, value) VALUES
(1,1,1,9.00),(1,1,2,9.00),(1,1,3,8.50),(1,1,4,9.00),(1,1,5,8.00),(1,1,6,9.50),
(1,2,1,7.00),(1,2,2,6.00),(1,2,3,6.50),(1,2,4,8.50),(1,2,5,7.50),(1,2,6,6.00),
(1,3,1,8.00),(1,3,2,8.50),(1,3,3,8.00),(1,3,4,8.50),(1,3,5,7.00),(1,3,6,8.50),
(1,4,1,8.50),(1,4,2,5.50),(1,4,3,7.50),(1,4,4,8.00),(1,4,5,5.50),(1,4,6,7.00),

-- Student 2: Yacine
(2,1,1,7.00),(2,1,2,6.50),(2,1,3,6.00),(2,1,4,8.50),(2,1,5,8.50),(2,1,6,6.50),
(2,2,1,9.00),(2,2,2,7.50),(2,2,3,9.50),(2,2,4,9.50),(2,2,5,6.50),(2,2,6,9.50),
(2,3,1,6.50),(2,3,2,7.00),(2,3,3,6.00),(2,3,4,8.00),(2,3,5,7.50),(2,3,6,6.00),
(2,4,1,8.00),(2,4,2,5.50),(2,4,3,7.50),(2,4,4,8.00),(2,4,5,5.00),(2,4,6,7.00),

-- Student 3: Sara
(3,1,1,7.50),(3,1,2,8.00),(3,1,3,7.50),(3,1,4,8.50),(3,1,5,8.00),(3,1,6,7.50),
(3,2,1,6.00),(3,2,2,5.50),(3,2,3,5.50),(3,2,4,8.00),(3,2,5,7.50),(3,2,6,5.50),
(3,3,1,8.50),(3,3,2,9.50),(3,3,3,9.00),(3,3,4,9.00),(3,3,5,6.50),(3,3,6,9.50),
(3,4,1,7.50),(3,4,2,6.00),(3,4,3,7.00),(3,4,4,8.00),(3,4,5,5.50),(3,4,6,6.50),

-- Student 4: Riadh
(4,1,1,7.50),(4,1,2,7.00),(4,1,3,7.00),(4,1,4,8.50),(4,1,5,8.00),(4,1,6,7.00),
(4,2,1,9.00),(4,2,2,8.00),(4,2,3,9.50),(4,2,4,9.00),(4,2,5,7.00),(4,2,6,9.50),
(4,3,1,7.00),(4,3,2,8.50),(4,3,3,7.50),(4,3,4,8.00),(4,3,5,7.50),(4,3,6,7.00),
(4,4,1,8.50),(4,4,2,6.50),(4,4,3,8.00),(4,4,4,8.50),(4,4,5,6.00),(4,4,6,8.00),

-- Student 5: Meriem
(5,1,1,9.50),(5,1,2,9.00),(5,1,3,9.00),(5,1,4,9.00),(5,1,5,7.50),(5,1,6,9.50),
(5,2,1,6.50),(5,2,2,6.00),(5,2,3,6.50),(5,2,4,8.00),(5,2,5,8.00),(5,2,6,6.00),
(5,3,1,8.50),(5,3,2,9.50),(5,3,3,9.00),(5,3,4,9.00),(5,3,5,6.50),(5,3,6,9.00),
(5,4,1,8.00),(5,4,2,7.00),(5,4,3,8.00),(5,4,4,8.50),(5,4,5,5.50),(5,4,6,7.50);

