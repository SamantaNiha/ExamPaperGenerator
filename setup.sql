-- Create database
CREATE DATABASE IF NOT EXISTS examgen;
USE examgen;

-- Drop old tables if they exist (clean start)
DROP TABLE IF EXISTS exam_paper_questions;
DROP TABLE IF EXISTS exam_papers;
DROP TABLE IF EXISTS questions;
DROP TABLE IF EXISTS question_sections;
DROP TABLE IF EXISTS courses;

-- Staff accounts table
DROP TABLE IF EXISTS staff_accounts;
CREATE TABLE staff_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id CHAR(5) NOT NULL UNIQUE,     -- 5-digit ID
    name VARCHAR(100) NOT NULL,           -- Staff full name
    address VARCHAR(255) NOT NULL,        -- Staff address
    email VARCHAR(100) UNIQUE,            -- Optional: staff email
    password_hash VARCHAR(255) NOT NULL,  -- Hashed password
    role ENUM('lecturer','admin') DEFAULT 'lecturer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL
);

-- Sections per course
CREATE TABLE question_sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    label VARCHAR(10) NOT NULL,
    required_marks INT NOT NULL,
    position INT NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Question bank
CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    section_id INT NOT NULL,
    text TEXT NOT NULL,
    marks INT NOT NULL,
    active TINYINT(1) DEFAULT 1,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES question_sections(id) ON DELETE CASCADE
);

-- Generated papers
CREATE TABLE exam_papers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    generated_by VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
    FOREIGN KEY (staff_id) REFERENCES staff_accounts(staff_id) ON DELETE CASCADE 
);

-- Questions included in each generated paper
CREATE TABLE exam_paper_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paper_id INT NOT NULL,
    question_id INT NOT NULL,
    section_id INT NOT NULL,
    position INT NOT NULL,
    FOREIGN KEY (paper_id) REFERENCES exam_papers(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES question_sections(id) ON DELETE CASCADE
);

-- ======================
-- COURSE 1: HCI
-- ======================
INSERT INTO courses (code, name) VALUES
('BIC1233', 'Human-Computer Interaction');

INSERT INTO question_sections (course_id, label, required_marks, position) VALUES
((SELECT id FROM courses WHERE code='BIC1233'), 'Q1', 25, 1),
((SELECT id FROM courses WHERE code='BIC1233'), 'Q2', 25, 2),
((SELECT id FROM courses WHERE code='BIC1233'), 'Q3', 25, 3),
((SELECT id FROM courses WHERE code='BIC1233'), 'Q4', 25, 4);

INSERT INTO questions (course_id, section_id, text, marks, active) VALUES
-- Q1
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q1'), 'Define HCI and explain THREE (3) usability goals.', 10, 1),
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q1'), 'Discuss TWO (2) principles of good interface design.', 10, 1),
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q1'), 'List FIVE (5) usability heuristics by Nielsen.', 5, 1),

-- Q2
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q2'), 'Explain THREE (3) different user testing methods.', 12, 1),
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q2'), 'Describe THIRTEEN (13) accessibility guidelines for web design.', 13, 1),

-- Q3
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q3'), 'Explain FOUR (4) interaction styles with examples.', 10, 1),
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q3'), 'Identify SEVEN (7) cultural factors affecting interface design.', 7, 1),
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q3'), 'Discuss EIGHT (8) techniques for evaluating usability.', 8, 1),

-- Q4
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q4'), 'Describe TWO (2) challenges in mobile interaction design.', 10, 1),
((SELECT id FROM courses WHERE code='BIC1233'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC1233') AND label='Q4'), 'Explain FIFTEEN (15) guidelines for designing effective dashboards.', 15, 1);

-- ======================
-- COURSE 2: Web Programming
-- ======================
INSERT INTO courses (code, name) VALUES
('BIC3254', 'Web Programming');

INSERT INTO question_sections (course_id, label, required_marks, position) VALUES
((SELECT id FROM courses WHERE code='BIC3254'), 'Q1', 25, 1),
((SELECT id FROM courses WHERE code='BIC3254'), 'Q2', 25, 2),
((SELECT id FROM courses WHERE code='BIC3254'), 'Q3', 25, 3),
((SELECT id FROM courses WHERE code='BIC3254'), 'Q4', 25, 4);

INSERT INTO questions (course_id, section_id, text, marks, active) VALUES
-- Q1
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q1'), 'Define client-side scripting and explain TWO (2) examples.', 10, 1),
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q1'), 'Discuss the advantages of using frameworks in web development with TWO (2) examples.', 10, 1),
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q1'), 'List FIVE (5) features of HTML5.', 5, 1),

-- Q2
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q2'), 'Compare THREE (3) different HTTP request methods with examples.', 12, 1),
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q2'), 'Explain THIRTEEN (13) common security threats in web applications.', 13, 1),

-- Q3
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q3'), 'Explain FOUR (4) key differences between PHP and JavaScript.', 10, 1),
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q3'), 'Identify SEVEN (7) essential steps for deploying a web application.', 7, 1),
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q3'), 'Discuss EIGHT (8) best practices for writing clean and maintainable CSS.', 8, 1),

-- Q4
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q4'), 'Describe TWO (2) advantages of using AJAX in web applications.', 10, 1),
((SELECT id FROM courses WHERE code='BIC3254'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC3254') AND label='Q4'), 'Explain FIFTEEN (15) guidelines for designing responsive websites.', 15, 1);

-- ======================
-- COURSE 3: Macroeconomics
-- ======================
INSERT INTO courses (code, name) VALUES
('BBB1033', 'Macroeconomics');

INSERT INTO question_sections (course_id, label, required_marks, position) VALUES
((SELECT id FROM courses WHERE code='BBB1033'), 'Q1', 25, 1),
((SELECT id FROM courses WHERE code='BBB1033'), 'Q2', 25, 2),
((SELECT id FROM courses WHERE code='BBB1033'), 'Q3', 25, 3),
((SELECT id FROM courses WHERE code='BBB1033'), 'Q4', 25, 4);

INSERT INTO questions (course_id, section_id, text, marks, active) VALUES
-- Q1
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q1'), 'Define Gross Domestic Product (GDP) and explain THREE (3) ways to measure it.', 10, 1),
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q1'), 'Discuss TWO (2) factors that influence aggregate demand.', 10, 1),
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q1'), 'List FIVE (5) key components of national income.', 5, 1),

-- Q2
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q2'), 'Compare THREE (3) types of unemployment with examples.', 12, 1),
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q2'), 'Explain THIRTEEN (13) economic policies to manage inflation.', 13, 1),

-- Q3
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q3'), 'Explain FOUR (4) roles of central banks in macroeconomic stability.', 10, 1),
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q3'), 'Identify SEVEN (7) objectives of fiscal policy.', 7, 1),
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q3'), 'Discuss EIGHT (8) limitations of GDP as an economic indicator.', 8, 1),

-- Q4
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q4'), 'Describe TWO (2) effects of globalization on national economies.', 10, 1),
((SELECT id FROM courses WHERE code='BBB1033'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BBB1033') AND label='Q4'), 'Explain FIFTEEN (15) benefits and drawbacks of monetary union (e.g., Eurozone).', 15, 1);

-- ======================
-- COURSE 4: Cloud Computing Application System
-- ======================
INSERT INTO courses (code, name) VALUES
('BIC2353', 'Cloud Computing Application System');

INSERT INTO question_sections (course_id, label, required_marks, position) VALUES
((SELECT id FROM courses WHERE code='BIC2353'), 'Q1', 25, 1),
((SELECT id FROM courses WHERE code='BIC2353'), 'Q2', 25, 2),
((SELECT id FROM courses WHERE code='BIC2353'), 'Q3', 25, 3),
((SELECT id FROM courses WHERE code='BIC2353'), 'Q4', 25, 4);

INSERT INTO questions (course_id, section_id, text, marks, active) VALUES
-- Q1
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q1'), 'Define cloud computing and explain THREE (3) key service models.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q1'), 'Discuss TWO (2) advantages of virtualization in cloud systems.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q1'), 'List FIVE (5) challenges of cloud security.', 5, 1),

-- Q2
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q2'), 'Compare THREE (3) cloud deployment models: public, private, and hybrid.', 12, 1),
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q2'), 'Explain THIRTEEN (13) cloud computing use cases in business.', 13, 1),

-- Q3
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q3'), 'Explain FOUR (4) roles of orchestration in cloud management.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q3'), 'Identify SEVEN (7) key features of containerization technologies.', 7, 1),
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q3'), 'Discuss EIGHT (8) benefits of serverless computing.', 8, 1),

-- Q4
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q4'), 'Describe TWO (2) compliance challenges in cloud adoption.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2353'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2353') AND label='Q4'), 'Explain FIFTEEN (15) steps to ensure data privacy in cloud systems.', 15, 1);

-- ======================
-- COURSE 5: Operating Systems
-- ======================
INSERT INTO courses (code, name) VALUES
('BIC2134', 'Operating Systems');

INSERT INTO question_sections (course_id, label, required_marks, position) VALUES
((SELECT id FROM courses WHERE code='BIC2134'), 'Q1', 25, 1),
((SELECT id FROM courses WHERE code='BIC2134'), 'Q2', 25, 2),
((SELECT id FROM courses WHERE code='BIC2134'), 'Q3', 25, 3),
((SELECT id FROM courses WHERE code='BIC2134'), 'Q4', 25, 4);

INSERT INTO questions (course_id, section_id, text, marks, active) VALUES
-- Q1
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q1'), 'Define an operating system and explain THREE (3) main functions.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q1'), 'Discuss TWO (2) advantages of multiprocessing systems.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q1'), 'List FIVE (5) common system calls.', 5, 1),

-- Q2
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q2'), 'Compare THREE (3) CPU scheduling algorithms.', 12, 1),
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q2'), 'Explain THIRTEEN (13) issues in deadlock handling.', 13, 1),

-- Q3
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q3'), 'Explain FOUR (4) types of memory management techniques.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q3'), 'Identify SEVEN (7) features of virtual memory systems.', 7, 1),
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q3'), 'Discuss EIGHT (8) characteristics of file systems.', 8, 1),

-- Q4
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q4'), 'Describe TWO (2) challenges in process synchronization.', 10, 1),
((SELECT id FROM courses WHERE code='BIC2134'), (SELECT id FROM question_sections WHERE course_id=(SELECT id FROM courses WHERE code='BIC2134') AND label='Q4'), 'Explain FIFTEEN (15) design issues in distributed operating systems.', 15, 1);
