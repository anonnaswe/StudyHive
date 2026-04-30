CREATE DATABASE IF NOT EXISTS studyhive_db;
USE studyhive_db;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS resources;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','teacher','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  course VARCHAR(100) NOT NULL,
  description TEXT,
  file_name VARCHAR(255),
  video_link VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resource_id INT NOT NULL,
  user_id INT NOT NULL,
  comment TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users(name,email,password,role) VALUES
('Admin User','admin@studyhive.com','$2y$10$CwTycUXWue0Thq9StjUM0uJ8LJgyuNsmF9m73BVdq2QJxuILB6Tvi','admin'),
('Teacher Demo','teacher@studyhive.com','$2y$10$CwTycUXWue0Thq9StjUM0uJ8LJgyuNsmF9m73BVdq2QJxuILB6Tvi','teacher'),
('Student Demo','student@studyhive.com','$2y$10$CwTycUXWue0Thq9StjUM0uJ8LJgyuNsmF9m73BVdq2QJxuILB6Tvi','student');

INSERT INTO resources(user_id,title,course,description,file_name,video_link) VALUES
(2,'PHP MVC Notes','Web Engineering','Basic notes about MVC architecture in Core PHP.','','https://www.youtube.com/'),
(2,'Database ERD Guide','Database System','Guide for understanding ER diagram and table relationships.','','');
