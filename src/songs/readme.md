## Errors
### move_uploaded_file(): Unable to move 
```bash
# pastiin lu di folder database
mkdir -p storage/images storage/songs
sudo chown -R www-data:www-data uploaded_files
sudo chmod -R 755 uploaded_files
```

### Error code 1 in uploading audio
``` bash
# edit php.ini, di gw ada di /etc/php/7.2/apache2/php.ini
sudo vim /etc/php/8.1/cli/php.ini

# edit bagian upload_max_filesize sama post_max_size ke tinggi
upload_max_filesize = 100M
post_max_size = 100M
```

## ROUTING
### API HITS
maksud dari "Default ___" itu kalau gk diisi parameternya, sistem bakal anggap seperti apa
#### (GET) /api/get-songs
parameter:
- song_amount (int): jumlah lagu yang mau diambil per page, default 12
- page (int): page berapa yang mau diambil, default 1
- song_name (string): kata kunci judul yang mau dicari, default null
- genre (string): genre apa yang mau difilter, default tidak difilter
- sorted_by (string): kolom apa yang mau diurutin, default 'song_id'
- is_desc (bool): Menentukan apakah diurutin scr descending, default 'asc'
contoh response:
```
http://localhost:3000/api/get-songs?song_amount=1&is_desc=true&page=1

{"songs":{"1":{"song_id":16,"Judul":"Song 2","Penyanyi":"Artist 2","Duration":179,"Image_path":null}},"page":"1","song_amount":1,"error":false,"err_msg":""}
```

#### (GET) /api/song-detail
parameter:
- *REQUIRED* song_id (int): id lagu yang mau diambil detailnya
contoh response:
```
http://localhost:3000/api/song-detail?song_id=15

{"song_detail":{"song_id":15,"Judul":"Song 1","Penyanyi":"Artist 1","Tanggal_terbit":"2022-10-04","Genre":"sesuatu","Duration":151,"Audio_path":"[2022-10-25]_[22-43-15]01__Bertemu_sama_Hana.mp3","Image_path":null,"album_id":null},"error":false,"err_msg":""}
```
```
http://localhost:3000/api/song-detail

{"error":true,"err_msg":"Song ID is not provided"}
```

#### (GET) /api/song-stats
##### Genres
parameter:
- *REQUIRED* stats (string): 'genres'

contoh response:
```
http://localhost:3000/api/song-stats?stats=genres

{"genre_list":[null,"sesuatu"],"genre_amt":2,"error":false,"err_msg":""}
```
##### Pages
parameter:
- *REQUIRED* stats (string): 'pages'
- song_amount (int): jumlah lagu yang mau diambil per page, default 12
- song_name (string): kata kunci judul yang mau dicari, default null
- genre (string): genre apa yang mau difilter, default tidak difilter

contoh response:
```
http://localhost:3000/api/song-stats?stats=pages&genre=sesuatu&song_amount=2

{"song_amt":1,"pages_amt":1,"error":false,"err_msg":""}
```
Catatan:
- song_amt (int): merupakan jumlah lagu yang ada di database dengan filter yang disediakan
- pages_amt (int): merupakan jumlah page yang bisa diserve dengan parameter diberikan
