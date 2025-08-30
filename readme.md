CREATE TABLE questions_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    question1 VARCHAR(255),
    question2 VARCHAR(255),
    question3 VARCHAR(255),
    question4 VARCHAR(255),
    question5 VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);