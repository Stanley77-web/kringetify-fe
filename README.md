# Kringetify

## Description
"Kringetify", aplikasi musik berbasis web dengan tech stack DBMS (PostgreSQL/MariaDB/MySQL) dan PHP murni beserta HTML, CSS, dan Javascript vanilla.

## Requirements
- Ffmpeg (atleast 4.0.x)
- PHP (atleast 8.x)
- Mysql (Atleast 8.0.x)
- Linux machine (or atleast WSL)

## Installations

### Installing requirements
```bash
sudo apt install ca-certificates apt-transport-https software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.1 mysql-server ffmpeg -y
sudo systemctl start mysql
```
atau bila menggunakan WSL, 
```bash 
sudo service mysql start
```
Kemudian kita bisa pull repository ini ke suatu folder

### Setup DB
Pastikan mysql sudah terinstall, lalu masuk ke dalam mysql
```bash
sudo mysql
```
lakukan setup database
``` sql
create  database kringetify;

connect kringetify;

CREATE  TABLE user (
user_id  int  PRIMARY  KEY  NOT  NULL AUTO_INCREMENT,
email varchar(255) NOT  NULL,
password  varchar(255) NOT  NULL,
username varchar(255) NOT  NULL,
isAdmin bool NOT  NULL
);
CREATE  TABLE album (
album_id int  PRIMARY  KEY  NOT  NULL AUTO_INCREMENT,
Judul varchar(64) NOT  NULL,
Penyanyi varchar(128),
Total_duration int  NOT  NULL,
Image_path varchar(255),
Tanggal_terbit date  NOT  NULL,
Genre varchar(64)
);
CREATE  TABLE song (
song_id int  PRIMARY  KEY  NOT  NULL AUTO_INCREMENT,
Judul varchar(64) NOT  NULL,
Penyanyi varchar(128),
Tanggal_terbit date  NOT  NULL,
Genre varchar(64),
Duration int  NOT  NULL,
Audio_path varchar(255) NOT  NULL,
Image_path varchar(255),
album_id int,
FOREIGN KEY (album_id) REFERENCES album (album_id)
);
```
Kemudian buat akun baru dan isi kredensial user tersebut di /src/database/database.php 
Lebih lengkapnya di [readme db](./src/database/readme.md)

## Serving Webserver
Bila terminal di directory readme ini, maka jalankan `cd src`:
```bash
user@mchn:/WBD/wengdev-kringe$ cd src
user@mchn:/WBD/wengdev-kringe/src$
```
Kemudian, serve index.php pada suatu port di localhost (kami menggunakan port 3000) menggunakan `php -S localhost:{port}`:
```bash
user@mchn:/WBD/wengdev-kringe/src$ php -S localhost:3000
[Fri Oct 28 13:37:22 2022] PHP 8.1.10 Development Server (http://localhost:3000) started
```

## Screenshots
- Halaman Penyanyi

- Halaman Lagu dari Penyanyi
    
## Pembagian Tugas



