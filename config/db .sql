-- Jasaan DMS Database Structure
CREATE DATABASE IF NOT EXISTS jasaan_dms;
USE jasaan_dms;

-- USERS
CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','applicant','meo','menro','rhu','mpdo','mto','mayor') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- APPLICATIONS
CREATE TABLE applications (
  app_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  project_name VARCHAR(255) NOT NULL,
  project_location VARCHAR(255) NOT NULL,
  project_type VARCHAR(100) NOT NULL,
  status ENUM('submitted','under_review','approved','rejected','done') DEFAULT 'submitted',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  current_office VARCHAR(50) DEFAULT 'meo',
  payment_date DATETIME NULL,
  or_number VARCHAR(100) NULL,
  amount_paid DECIMAL(10,2) NULL,
  stage ENUM('initial','payment','final_approval','done') DEFAULT 'initial',
  applicant_name VARCHAR(255) NOT NULL,
  applicant_address VARCHAR(255) NOT NULL,
  applicant_sex ENUM('Male','Female') NOT NULL,
  decided_by VARCHAR(255) NULL,
  decided_at DATETIME NULL,
  current_dept VARCHAR(100) NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- REQUIREMENTS
CREATE TABLE requirements (
  requirement_id INT AUTO_INCREMENT PRIMARY KEY,
  dept ENUM('meo','menro','rhu','mpdo') NOT NULL,
  requirement_name VARCHAR(255) NOT NULL
);

-- APPLICATION FILES
CREATE TABLE application_files (
  file_id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT NOT NULL,
  requirement_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (app_id) REFERENCES applications(app_id),
  FOREIGN KEY (requirement_id) REFERENCES requirements(requirement_id)
);

-- REMARKS HISTORY (Chat System)
CREATE TABLE remarks_history (
  remark_id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT NOT NULL,
  file_id INT NOT NULL,
  department VARCHAR(50) NOT NULL,
  sender_type ENUM('dept','applicant') NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (app_id) REFERENCES applications(app_id),
  FOREIGN KEY (file_id) REFERENCES application_files(file_id)
);

-- PAYMENTS
CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT NOT NULL,
  user_id INT NOT NULL,
  or_number VARCHAR(50) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  received_by VARCHAR(100) NULL,
  submitted_by VARCHAR(100) NULL,
  remarks TEXT NULL,
  reviewed_by VARCHAR(255) NULL,
  reviewed_at DATETIME NULL,
  status ENUM('waiting_mto','approved','rejected') DEFAULT 'waiting_mto',
  amount_paid DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (app_id) REFERENCES applications(app_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- PAYMENT REMARKS
CREATE TABLE payment_remarks (
  remark_id INT AUTO_INCREMENT PRIMARY KEY,
  payment_id INT NOT NULL,
  user_id INT NOT NULL,
  remarks TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (payment_id) REFERENCES payments(payment_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- APPLICATION TRACKING (For step-by-step progress)
CREATE TABLE application_tracking (
  track_id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT NOT NULL,
  dept VARCHAR(50) NOT NULL,
  action VARCHAR(100) NOT NULL,
  remarks TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (app_id) REFERENCES applications(app_id)
);

-- MAYOR DECISIONS (Final step)
CREATE TABLE mayor_decisions (
  decision_id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT NOT NULL,
  decision ENUM('approved','rejected') NOT NULL,
  decided_by VARCHAR(255) NOT NULL,
  decided_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  remarks TEXT NULL,
  FOREIGN KEY (app_id) REFERENCES applications(app_id)
);
