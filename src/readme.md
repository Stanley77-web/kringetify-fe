## Serve local
```bash
# pastiin di folder src/
php -S localhost:3000
```

## Current Paths:
- localhost:3000/
Currently opens login page
- localhost:3000/register
Currently opens register page
- localhost:3000/upload
Currently opens song upload page
- localhost:3000/api/upload-song
(POST) upload a song and cover
- localhost:3000/insert-album
Currently opens insert album page
- localhost:3000/api/insert-album
(POST) insert an album
- localhost:3000/detail-album?album_id='your_album_id'
Currently opens detail album page with id 'your_album_id'
- localhost:3000/api/albums
(GET) get all albums with a limit of 12, param('page': int)
- localhost:3000/api/get-songs
(GET) get all songs with a limit of 12, params('offset': int)
Sudah bang
- localhost:3000/song?id={song_id}
Opens the song page with id 'song_id'
- localhost:3000/api/update-subs (POST) update status subs: pass subscriber-id, creator-id, status 
- localhost:3000/api/req-subs (POST) insert subs: pass subscriber-id, creator-id

## .ENV file
nothing as of yet

## Tampilan Halaman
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