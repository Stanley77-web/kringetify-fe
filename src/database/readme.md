1. Buat database baru di mariadb/mysql dengan nama "kringetify"
```sql
create database kringetify;
```
2. Connect ke db
```sql
connect kringetify;
```
3. Copas format db
```sql
CREATE TABLE user (
     user_id int PRIMARY KEY NOT NULL AUTO_INCREMENT,
     email varchar(255) NOT NULL,
     password varchar(255) NOT NULL,
     username varchar(255) NOT NULL,
     isAdmin bool NOT NULL
);
CREATE TABLE subscription (
    creator_id INT NOT NULL,
    subscriber_id INT NOT NULL,
    status ENUM("PENDING", "ACCEPTED", "REJECTED") NOT NULL,
    PRIMARY KEY (creator_id, subscriber_id),
    FOREIGN KEY (subscriber_id) REFERENCES user(user_id)
);
CREATE TABLE album (
     album_id int PRIMARY KEY NOT NULL AUTO_INCREMENT,
     Judul varchar(64) NOT NULL,
     Penyanyi varchar(128),
     Total_duration int NOT NULL,
     Image_path varchar(255),
     Tanggal_terbit date NOT NULL,
     Genre varchar(64)
);
CREATE TABLE song (
     song_id int PRIMARY KEY NOT NULL AUTO_INCREMENT,
     Judul varchar(64) NOT NULL,
     Penyanyi varchar(128),
     Tanggal_terbit date NOT NULL,
     Genre varchar(64),
     Duration int NOT NULL,
     Audio_path varchar(255) NOT NULL,
     Image_path varchar(255),
     album_id int,
     FOREIGN KEY (album_id) REFERENCES album (album_id)
);
CREATE TRIGGER total_duration_after_insert
    AFTER INSERT ON song
    FOR EACH ROW
    UPDATE album SET total_duration = count_total_duration(NEW.album_id)
    WHERE album_id = NEW.album_id;
CREATE TRIGGER total_duration_after_delete
    AFTER DELETE ON song
    FOR EACH ROW
    UPDATE album SET total_duration = count_total_duration(OLD.album_id)
    WHERE album_id = OLD.album_id;
CREATE TRIGGER total_duration_after_update
    AFTER UPDATE ON song
    FOR EACH ROW
    UPDATE album SET total_duration = count_total_duration(NEW.album_id)
    WHERE album_id = NEW.album_id;
DELIMITER //
    CREATE FUNCTION count_total_duration(id INT)
        RETURNS INT
        BEGIN
            DECLARE total_duration INT;
            SET total_duration = 0;

            SELECT SUM(duration) INTO total_duration
            FROM song
            WHERE album_id = id;
            RETURN total_duration;
        END //
DELIMITER ;
```
4. Isi username sama password di database.php sesuai dengan punya kalian. Mis: gw buat akun baru
```sql
CREATE USER 'kringetify-be'@'localhost' IDENTIFIED BY 'password';
GRANT SELECT, CREATE, UPDATE, INSERT, DELETE ON kringetify.* TO 'kringetify-be'@localhost;
SHOW GRANTS FOR 'kringetify-be'@localhost;
```
berarti w ngisi username: kringetify-be, password: password di file database.php



