
CREATE DATABASE IF NOT EXISTS biodata_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;


USE biodata_db;



CREATE TABLE IF NOT EXISTS students (
    id                  INT(11) NOT NULL AUTO_INCREMENT,
    full_name           VARCHAR(100)    NOT NULL,
    age                 INT(3)          NOT NULL,
    gender              VARCHAR(20)     NOT NULL,
    birthday            DATE            NOT NULL,
    address             TEXT            NOT NULL,
    contact_number      VARCHAR(20)     NOT NULL,
    email               VARCHAR(100)    NOT NULL,
    nationality         VARCHAR(50)     NOT NULL,
    civil_status        VARCHAR(30)     NOT NULL,
    school              VARCHAR(100)    NOT NULL,
    course              VARCHAR(100)    NOT NULL,
    year_level          VARCHAR(30)     NOT NULL,
    student_id          VARCHAR(30)     NOT NULL,
    skills              TEXT            NULL,
    hobbies             TEXT            NULL,
    self_introduction   TEXT            NULL,
    photo               VARCHAR(255)    NULL,          
    created_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

