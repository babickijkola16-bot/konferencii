-- Портал «Конференции.РФ». MySQL 5.7+ / MariaDB 10.3+
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS conferencii CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE conferencii;

DROP TABLE IF EXISTS reviews, applications, rooms, room_types, payment_methods, statuses, users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  phone CHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE room_types (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE rooms (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type_id TINYINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL UNIQUE,
  capacity SMALLINT UNSIGNED NOT NULL,
  image VARCHAR(100) NOT NULL,
  FOREIGN KEY (type_id) REFERENCES room_types(id)
) ENGINE=InnoDB;

CREATE TABLE payment_methods (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE statuses (
  id TINYINT UNSIGNED PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE applications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  room_id INT UNSIGNED NOT NULL,
  payment_id TINYINT UNSIGNED NOT NULL,
  status_id TINYINT UNSIGNED NOT NULL DEFAULT 1,
  start_at DATETIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (room_id) REFERENCES rooms(id),
  FOREIGN KEY (payment_id) REFERENCES payment_methods(id),
  FOREIGN KEY (status_id) REFERENCES statuses(id)
) ENGINE=InnoDB;

-- application_id уникален: на одну заявку один отзыв
CREATE TABLE reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  application_id INT UNSIGNED NOT NULL UNIQUE,
  rating TINYINT UNSIGNED NOT NULL,
  comment VARCHAR(1000) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO room_types (id, name) VALUES (1,'Аудитория'), (2,'Коворкинг'), (3,'Кинозал');
INSERT INTO rooms (type_id, name, capacity, image) VALUES
 (1,'Аудитория «Лекторий»',40,'aud-1.webp'),
 (1,'Аудитория «Амфитеатр»',80,'aud-2.webp'),
 (2,'Коворкинг «Лофт»',30,'cow-1.webp'),
 (2,'Коворкинг «Пространство»',50,'cow-2.webp'),
 (3,'Кинозал «Большой»',150,'cin-1.webp'),
 (3,'Кинозал «Камерный»',45,'cin-2.webp'),
 (1,'Аудитория «Семинарская»',25,'aud-3.webp'),
 (2,'Коворкинг «Атриум»',35,'cow-3.webp'),
 (3,'Кинозал «Медиазал»',30,'cin-3.webp');
INSERT INTO payment_methods (id, name) VALUES (1,'При очном посещении'), (2,'Переводом по СБП');
INSERT INTO statuses (id, name) VALUES (1,'Новая'), (2,'Мероприятие назначено'), (3,'Завершено');

-- Администратор: логин Conf2027, пароль Demo77 (в базе хранится только хеш)
INSERT INTO users (login, password_hash, full_name, phone, email, role)
VALUES ('Conf2027', '$2y$10$X3hmwlx8sX61SyenDqfVE.40iJWdnmPUxR8N1cqLRlkZTf1d4J69u', 'Администратор', '8(000)000-00-00', 'admin@conferencii.rf', 'admin');
