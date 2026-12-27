-- MatchUp database (MySQL / MariaDB)
-- Import this file once in phpMyAdmin. It creates the database, tables and sample data.
-- WARNING: importing it again deletes the existing MatchUp tables and starts over.

CREATE DATABASE IF NOT EXISTS matchup CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE matchup;

DROP TABLE IF EXISTS hellos;
DROP TABLE IF EXISTS user_interests;
DROP TABLE IF EXISTS interests;
DROP TABLE IF EXISTS users;

-- One row for each account
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(60)  NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    birth_date    DATE         NOT NULL,
    looking_for   ENUM('friends', 'dating', 'both') NOT NULL DEFAULT 'friends',
    city          VARCHAR(50)  NULL,
    bio           VARCHAR(300) NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- The list of interests a user can choose from
CREATE TABLE interests (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(40) NOT NULL UNIQUE,
    category VARCHAR(40) NOT NULL
) ENGINE=InnoDB;

-- Links users to interests (many to many)
CREATE TABLE user_interests (
    user_id     INT UNSIGNED NOT NULL,
    interest_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, interest_id),
    FOREIGN KEY (user_id)     REFERENCES users(id)     ON DELETE CASCADE,
    FOREIGN KEY (interest_id) REFERENCES interests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Who said hi to whom. Two people are connected when both rows exist.
CREATE TABLE hellos (
    sender_id   INT UNSIGNED NOT NULL,
    receiver_id INT UNSIGNED NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (sender_id, receiver_id),
    FOREIGN KEY (sender_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO interests (id, name, category) VALUES
(1,'Football','Sports'),(2,'Swimming','Sports'),(3,'Running','Sports'),(4,'Gym','Sports'),
(5,'Drawing','Creative'),(6,'Photography','Creative'),(7,'Writing','Creative'),(8,'Music','Creative'),
(9,'Anime','On screen'),(10,'Movies','On screen'),(11,'Gaming','On screen'),(12,'Series','On screen'),
(13,'Cooking','At home'),(14,'Baking','At home'),(15,'Reading','At home'),(16,'Board games','At home'),
(17,'Travel','Out and about'),(18,'Camping','Out and about'),(19,'Languages','Out and about'),(20,'Volunteering','Out and about');

-- Sample members (invented people). The password of every sample account is: Match1234
INSERT INTO users (id, full_name, email, password_hash, birth_date, looking_for, city, bio) VALUES
(1,'Demo Student','demo@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2005-03-14','both','Alexandria','New in the city and looking for people to watch anime and cook with.'),
(2,'Salma Nabil','salma@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2005-07-02','friends','Alexandria','I have watched One Piece twice. Ask me about my koshary recipe.'),
(3,'Omar Khaled','omar@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2004-11-20','both','Cairo','Football on Thursdays, FIFA the rest of the week.'),
(4,'Nour Adel','nour@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2006-01-09','both','Alexandria','Reading by the sea. Always looking for the next book.'),
(5,'Youssef Tarek','youssef@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2003-05-30','dating','Giza','I run, I travel, I take too many photos.'),
(6,'Laila Hassan','laila@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2005-09-17','friends','Borg El Arab','Baking for the whole dorm, one tray at a time.'),
(7,'Karim Fathy','karim@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2004-02-11','friends','Cairo','Board game nights at my place. Bring snacks.'),
(8,'Hoda Samir','hoda@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2002-12-05','dating','Alexandria','I draw people on the tram. Learning Japanese slowly.'),
(9,'Ziad Mostafa','ziad@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2005-06-23','both','Tanta','Guitar, movies and camping when the weather is good.'),
(10,'Farida Amin','farida@example.com','$2y$10$OMUEw/uwAvEl0Sy2CLw6XOoOgrlShvE1fZZ1TO8jXHH2vNt2u2bYO','2004-08-08','friends','Mansoura','I volunteer on weekends and swim every morning.');

INSERT INTO user_interests (user_id, interest_id) VALUES
(1,9),(1,13),(1,15),(1,17),(1,11),
(2,9),(2,13),(2,15),(2,11),(2,12),
(3,1),(3,11),(3,4),(3,10),
(4,15),(4,7),(4,17),(4,13),
(5,3),(5,17),(5,6),(5,4),
(6,14),(6,13),(6,12),(6,16),
(7,16),(7,11),(7,9),(7,10),
(8,5),(8,19),(8,9),(8,15),(8,17),
(9,8),(9,10),(9,18),(9,17),
(10,20),(10,2),(10,19);

-- Nour and Demo are connected. Salma is waiting for Demo to say hi back.
INSERT INTO hellos (sender_id, receiver_id) VALUES (1,4),(4,1),(2,1),(3,7);
