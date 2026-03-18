CREATE DATABASE IF NOT EXISTS POLL;
USE POLL;
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    q1_path VARCHAR(100),
    q1_other VARCHAR(255),
    q2_info TEXT,
    q3_impression VARCHAR(100),
    q4_find VARCHAR(100),
    q5_useful TEXT,
    q6_features TEXT,
    q6_other VARCHAR(255),
    q7_recommend INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
