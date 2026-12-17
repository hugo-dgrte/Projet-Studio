CREATE TABLE specialty (
  id_specialty INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE skill (
  id_skill INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE software (
  id_software INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE student (
  id_student INT AUTO_INCREMENT PRIMARY KEY,
  last_name VARCHAR(50) NOT NULL,
  first_name VARCHAR(50) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(20),
  photo VARCHAR(255),
  job_title VARCHAR(100) NOT NULL,
  tagline VARCHAR(255) NOT NULL,
  level ENUM('B1', 'B2') NOT NULL,
  contract_type ENUM('internship', 'apprenticeship', 'both') NOT NULL,
  portfolio_url VARCHAR(255),
  id_specialty INT NOT NULL,
  FOREIGN KEY (id_specialty) REFERENCES specialty(id_specialty)
);

CREATE TABLE experience (
  id_experience INT AUTO_INCREMENT PRIMARY KEY,
  poste VARCHAR(100) NOT NULL,
  status VARCHAR(50) NOT NULL,
  company VARCHAR(100) NOT NULL,
  city VARCHAR(100),
  start_date DATE NOT NULL,
  end_date DATE NULL,
  description TEXT,
  id_student INT NOT NULL,
  FOREIGN KEY (id_student) REFERENCES student(id_student) ON DELETE CASCADE
);

CREATE TABLE education (
  id_education INT AUTO_INCREMENT PRIMARY KEY,
  degree_name VARCHAR(100) NOT NULL,
  school VARCHAR(100) NOT NULL,
  city VARCHAR(100),
  start_date DATE NOT NULL,
  end_date DATE NULL,
  id_student INT NOT NULL,
  FOREIGN KEY (id_student) REFERENCES student(id_student) ON DELETE CASCADE
);

CREATE TABLE student_skill (
  id_student INT NOT NULL,
  id_skill INT NOT NULL,
  PRIMARY KEY (id_student, id_skill),
  FOREIGN KEY (id_student) REFERENCES student(id_student) ON DELETE CASCADE,
  FOREIGN KEY (id_skill) REFERENCES skill(id_skill) ON DELETE CASCADE
);

CREATE TABLE student_software (
  id_student INT NOT NULL,
  id_software INT NOT NULL,
  PRIMARY KEY (id_student, id_software),
  FOREIGN KEY (id_student) REFERENCES student(id_student) ON DELETE CASCADE,
  FOREIGN KEY (id_software) REFERENCES software(id_software) ON DELETE CASCADE
);