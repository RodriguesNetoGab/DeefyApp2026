CREATE DATABASE IF NOT EXISTS deefy
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE deefy;

DROP TABLE IF EXISTS track;
DROP TABLE IF EXISTS playlist;

CREATE TABLE playlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE track (
    id INT AUTO_INCREMENT PRIMARY KEY,
    playlist_id INT NOT NULL,
    titre VARCHAR(200) NOT NULL,
    artiste VARCHAR(150) NOT NULL DEFAULT '',
    duree VARCHAR(6) DEFAULT NULL,
    CONSTRAINT fk_track_playlist
        FOREIGN KEY (playlist_id) REFERENCES playlist(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Quelques données de démonstration.
INSERT INTO playlist (nom) VALUES ('Découvertes');
INSERT INTO track (playlist_id, titre, artiste, duree) VALUES
    (1, 'I’m with you', 'B.B. King', NULL),
    (1, 'I need your love', 'B.B. King', NULL),
    (1, 'Country girl', 'B.B. King', NULL);
