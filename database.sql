
CREATE DATABASE IF NOT EXISTS wp2_portal
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE wp2_portal;

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
);

-- Enrollments Table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE,

    FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE,

    UNIQUE (student_id, course_id)
);

-- Sample Courses
INSERT INTO courses (title, description) VALUES
('برمجة الويب 1', 'تعلم أساسيات تصميم وتطوير صفحات الويب باستخدام HTML وCSS وJavaScript.'),
('برمجة الويب 2', 'تطوير تطبيقات الويب الديناميكية باستخدام PHP وقواعد البيانات.'),
('تطوير تطبيقات الويب المتقدم', 'بناء تطبيقات ويب متكاملة باستخدام Python وFlask.'),
('قواعد البيانات', 'تصميم قواعد البيانات العلائقية وإدارتها باستخدام SQL.'),
('هندسة البرمجيات', 'دراسة منهجيات تحليل وتصميم وتطوير الأنظمة البرمجية.'),
('الذكاء الاصطناعي', 'التعرف على مفاهيم الذكاء الاصطناعي وتعلم الآلة.'),
('شبكات الحاسوب', 'دراسة أساسيات الشبكات وبروتوكولات الاتصال.'),
('أمن المعلومات', 'تعلم مبادئ حماية البيانات والأنظمة المعلوماتية.'),
('أساسيات البرمجة', 'تعلم المفاهيم الأساسية للبرمجة وحل المشكلات.');
