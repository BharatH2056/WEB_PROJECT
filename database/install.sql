-- Import once into an empty database. All currency values are INR.
SET NAMES utf8mb4;
SET default_storage_engine=InnoDB;
CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL,
 email VARCHAR(180) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('student','admin') NOT NULL DEFAULT 'student',
 created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE students(
 uid INT PRIMARY KEY, reg VARCHAR(30) UNIQUE, semester INT, enrolled DATE,
 FOREIGN KEY(uid) REFERENCES users(id)
);
CREATE TABLE student_profiles(
 uid INT PRIMARY KEY, phone VARCHAR(10) NOT NULL, address VARCHAR(240), city VARCHAR(80),
 state VARCHAR(80), pin CHAR(6), guardian VARCHAR(120), guardian_phone VARCHAR(10),
 FOREIGN KEY(uid) REFERENCES students(uid)
);
CREATE TABLE courses(
 id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(12) UNIQUE NOT NULL, title VARCHAR(120) NOT NULL,
 fee DECIMAL(12,2) NOT NULL CHECK(fee>=0), active BOOLEAN DEFAULT 1
);
INSERT INTO courses(code,title,fee) VALUES
 ('CSE','Computer Science and Engineering',120000),('AIML','Artificial Intelligence and Machine Learning',130000),
 ('ISE','Information Science and Engineering',110000),('ECE','Electronics and Communication Engineering',100000),
 ('ME','Mechanical Engineering',90000),('CV','Civil Engineering',85000);
CREATE TABLE admissions(
 id INT AUTO_INCREMENT PRIMARY KEY, uid INT NOT NULL, course INT NOT NULL,
 ref VARCHAR(40) UNIQUE NOT NULL, snapshot TEXT NOT NULL,
 status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending' NOT NULL,
 reviewer INT, remarks VARCHAR(500), reviewed DATETIME, created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(status,created),FOREIGN KEY(uid) REFERENCES students(uid), FOREIGN KEY(course) REFERENCES courses(id),
 FOREIGN KEY(reviewer) REFERENCES users(id)
);
CREATE TABLE fee_accounts(
 uid INT PRIMARY KEY, admission INT NOT NULL UNIQUE, total DECIMAL(12,2) NOT NULL CHECK(total>=0),
 FOREIGN KEY(uid) REFERENCES students(uid), FOREIGN KEY(admission) REFERENCES admissions(id)
);
CREATE TABLE fee_payments(
 id INT AUTO_INCREMENT PRIMARY KEY, uid INT NOT NULL, ref VARCHAR(40) NOT NULL UNIQUE,
 tx VARCHAR(40) NOT NULL UNIQUE, token CHAR(32) NOT NULL, amount DECIMAL(12,2) NOT NULL CHECK(amount>0),
 method VARCHAR(24) NOT NULL, balance DECIMAL(12,2) NOT NULL CHECK(balance>=0),
 created TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE(uid,token), FOREIGN KEY(uid) REFERENCES fee_accounts(uid)
);
CREATE TABLE leave_applications(
 id INT AUTO_INCREMENT PRIMARY KEY, uid INT NOT NULL, ref VARCHAR(40) UNIQUE NOT NULL,
 kind VARCHAR(30) NOT NULL, starts DATE NOT NULL, ends DATE NOT NULL, reason VARCHAR(500) NOT NULL,
 status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending', reviewer INT,
 remarks VARCHAR(500), reviewed DATETIME, created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CHECK(ends>=starts),INDEX(uid,starts,ends),INDEX(status,created),
 FOREIGN KEY(uid) REFERENCES students(uid),FOREIGN KEY(reviewer) REFERENCES users(id)
);
CREATE TABLE notifications(
 id INT AUTO_INCREMENT PRIMARY KEY,uid INT NOT NULL, message VARCHAR(255) NOT NULL,
 seen BOOLEAN DEFAULT 0,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(uid) REFERENCES users(id)
);
CREATE TABLE activity_logs(
 id INT AUTO_INCREMENT PRIMARY KEY,uid INT NOT NULL,event VARCHAR(180) NOT NULL,
 created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(uid) REFERENCES users(id)
);
CREATE TABLE attempts(fingerprint CHAR(64),created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(fingerprint,created));
CREATE VIEW balances AS SELECT a.uid,a.total,COALESCE(p.paid,0) paid,a.total-COALESCE(p.paid,0) due
 FROM fee_accounts a LEFT JOIN (SELECT uid,SUM(amount) paid FROM fee_payments GROUP BY uid)p ON a.uid=p.uid;
