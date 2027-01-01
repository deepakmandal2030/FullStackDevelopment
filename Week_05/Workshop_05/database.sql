-- Run once in phpMyAdmin (SQL tab). Adds your Week 2 courses without removing anything.
INSERT INTO courses (course_name, description, difficulty_level, duration_weeks, is_featured, is_beginner, course_image)
SELECT 'Web Development Basics', 'Structure pages with HTML and style them with CSS from scratch.', 'Beginner', 6, 1, 1, 'assets/images/network-flow.png' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'Web Development Basics');
INSERT INTO courses (course_name, description, difficulty_level, duration_weeks, is_featured, is_beginner, course_image)
SELECT 'Database Design Essentials', 'Entity-relationship diagrams, normalization and clear SQL queries.', 'Intermediate', 8, 1, 0, 'assets/images/study-plan.png' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'Database Design Essentials');
INSERT INTO courses (course_name, description, difficulty_level, duration_weeks, is_featured, is_beginner, course_image)
SELECT 'PHP for Beginners', 'Variables, arrays and functions: your first dynamic pages.', 'Beginner', 5, 1, 1, 'assets/images/network-flow.png' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'PHP for Beginners');
INSERT INTO courses (course_name, description, difficulty_level, duration_weeks, is_featured, is_beginner, course_image)
SELECT 'Responsive Layouts with Flexbox & Grid', 'Build layouts that adapt from phones to wide desktop screens.', 'Intermediate', 1, 1, 0, 'assets/images/study-plan.png' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'Responsive Layouts with Flexbox & Grid');
UPDATE courses SET course_image = 'assets/images/network-flow.png' WHERE course_name = 'PHP for Beginners' AND course_image IS NULL;

-- Week 5: accounts table (safe to run more than once).
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
