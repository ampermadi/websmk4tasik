CREATE DATABASE dbsekolah;
USE dbsekolah;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

INSERT INTO admin (username,password) VALUES ('admin','admin');

CREATE TABLE berita (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100),
  isi TEXT
);

CREATE TABLE statistik (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guru INT,
  siswa INT,
  jurusan INT
);

INSERT INTO statistik (guru,siswa,jurusan) VALUES (20,500,5);
