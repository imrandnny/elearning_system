-- E-Learning System Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS elearning_db;
USE elearning_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    id_number VARCHAR(50) UNIQUE NOT NULL,
    address TEXT,
    date_of_birth DATE,
    user_id VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    date_s DATE NOT NULL,
    date_e DATE NOT NULL,
    period VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    subject VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Chapters table
CREATE TABLE chapters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    title VARCHAR(255) NOT NULL,
    synopsis TEXT,
    video_url VARCHAR(500),
    content TEXT,
    chapter_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, full_name, email) VALUES 
('admin', '$2y$10$YourNewHashHere', 'System Administrator', 'admin@elearning.com');

-- Insert sample course
INSERT INTO courses (title, description, subject) VALUES 
('Introduction to Web Development', 'Learn the fundamentals of web development including HTML, CSS, and JavaScript', 'Computer Science');

-- Insert sample chapters
INSERT INTO chapters (course_id, title, synopsis, video_url, content, chapter_order) VALUES 
(1, 'HTML Basics', 'Learn the fundamentals of HTML markup language including tags, elements, and document structure.', 'https://www.youtube.com/embed/UB1O30fR-EE', '<h2>HTML Basics</h2><p>HTML (HyperText Markup Language) is the standard markup language for creating web pages.</p><h3>Key Concepts:</h3><ul><li>HTML Elements</li><li>HTML Tags</li><li>Document Structure</li><li>Semantic HTML</li></ul>', 1),
(1, 'CSS Fundamentals', 'Master CSS styling including selectors, properties, and layout techniques.', 'https://www.youtube.com/embed/1PnVor36_40', '<h2>CSS Fundamentals</h2><p>CSS (Cascading Style Sheets) is used to style and layout web pages.</p><h3>Key Concepts:</h3><ul><li>CSS Selectors</li><li>Box Model</li><li>Flexbox</li><li>Grid Layout</li></ul>', 2),
(1, 'JavaScript Introduction', 'Introduction to JavaScript programming language for web interactivity.', 'https://www.youtube.com/embed/W6NZfCO5SIk', '<h2>JavaScript Introduction</h2><p>JavaScript is a programming language that adds interactivity to web pages.</p><h3>Key Concepts:</h3><ul><li>Variables and Data Types</li><li>Functions</li><li>DOM Manipulation</li><li>Event Handling</li></ul>', 3); 