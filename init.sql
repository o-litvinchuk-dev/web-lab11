CREATE DATABASE IF NOT EXISTS hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel;

DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS rooms;

CREATE TABLE IF NOT EXISTS rooms (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  capacity INT NOT NULL,
  status VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  start DATETIME NOT NULL,
  end DATETIME NOT NULL,
  room_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  paid INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

INSERT INTO rooms (name, capacity, status) VALUES
('Room 1', 2, 'Ready'),
('Room 2', 2, 'Cleanup'),
('Room 3', 2, 'Dirty'),
('Room 4', 4, 'Ready'),
('Room 5', 1, 'Ready');

INSERT INTO reservations (name, start, end, room_id, status, paid) VALUES
('Mrs. García', '2017-01-04 14:00:00', '2017-01-12 11:00:00', 1, 'Arrived', 0),
('Mr. Jones', '2017-01-01 12:00:00', '2017-01-06 10:00:00', 2, 'CheckedOut', 100),
('Mr. Schwartz', '2017-01-06 14:00:00', '2017-01-12 10:00:00', 2, 'Confirmed', 50),
('Mr. Gray', '2017-01-03 14:00:00', '2017-01-11 11:00:00', 3, 'Expired', 0),
('Mrs. Nguyen', '2017-01-09 14:00:00', '2017-01-15 10:00:00', 4, 'New', 0);