<h1 align="center">
Tugas Besar 1 IF3110
  <br>
</h1>

<h4 align="center">Milestone 1 - Monolithic PHP & Vanilla Web Application</h4>

<p align="center">
  <a href="#description">Description</a> •
  <a href="#credits">Credits</a> •
  <a href="#footnote">Footnote</a> 
</p>

## Description
"Binotify", aplikasi musik berbasis web dengan tech stack DBMS (PostgreSQL/MariaDB/MySQL) dan PHP murni beserta HTML, CSS, dan Javascript vanilla.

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
- Halaman Home
    ![image](https://media.discordapp.net/attachments/973185624070848542/1035459789653823488/unknown.png?width=1370&height=663)
- Halaman Search
     ![image](https://media.discordapp.net/attachments/973185624070848542/1035459914795061259/unknown.png?width=1414&height=662)
- Halaman Detail Album
     ![image](https://media.discordapp.net/attachments/973185624070848542/1035460714594312242/unknown.png?width=1405&height=662)
- Halaman List ALbum
     ![image](https://media.discordapp.net/attachments/973185624070848542/1035461122100310037/unknown.png?width=1421&height=662)
- Halaman Tambah Album
    ![image](https://media.discordapp.net/attachments/973185624070848542/1035461285980143646/unknown.png?width=1424&height=662)
- Halaman Upload Lagu
    ![image](https://media.discordapp.net/attachments/973185624070848542/1035461403592634378/unknown.png?width=1430&height=662)
- Halaman Artist Premium
    ![image](https://media.discordapp.net/attachments/893484082275708980/1048139883903987743/image.png?width=1323&height=701) 
- Halaman Detail Artist Premium    
    ![image](https://media.discordapp.net/attachments/893484082275708980/1048141954967412787/image.png?width=1440&height=637)
## Credits
<table>
    <tr>
      <td><b>Nama</b></td>
      <td><b>NIM</b></td>
      <td><b>Bagian Pekerjaan</b></td>
    <tr>
      <td><b>Farrel Farandieka Fibriyanto</b></td>
      <td><b>13520054</b></td>
      <td><b>API (Search song, get song details, get song stats, upload song, delete song, update song), page song upload, page song details, Fixing other pages, Basic Premium Artist Main page and Artist Page, updated DB, subscriptions API</b></td>
    </tr>
        <tr>
      <td><b>Jeremy Rionaldo Pasaribu</b></td>
      <td><b>13520082</b></td>
      <td><b>Login (FE/BE), Register(FE/BE), Search Song(FE), Home(FE/BE), Fixing UI/CSS, Fixing and Connecting Artist Main Page and Artist Page</b></td>
    </tr>
        <tr>
      <td><b>Timothy Stanley Setiawan</b></td>
      <td><b>13520028</b></td>
      <td><b>Album (FE/BE), List Album (FE/BE), Fixing UI/CSS, Fixing and Connecting Artist Main Page and Artist Page</b></td>
    </tr>
</table>

## Footnote



