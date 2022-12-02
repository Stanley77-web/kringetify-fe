<?php

//  DIY Router
$parsed_url = parse_url($_SERVER['REQUEST_URI']);

//      -> GET REQUESTS
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($parsed_url['path'] === '/') {
        require __DIR__ . '/homepage/home.php';
    } else if ($parsed_url['path'] === '/register') {
        require __DIR__ . '/auth/register.php';
    } else if ($parsed_url['path'] === '/upload-song') {
        require __DIR__ . '/songs/upload-page.php';
    } else if (substr($parsed_url['path'], 0, 14) === '/manage-songs' || substr($parsed_url['path'], 0, 14) === '/manage-songs/') {
        require __DIR__ . '/songs/manage-songs-page.php';
    } else if ($parsed_url['path'] === '/song' || substr($parsed_url['path'], 0, 6) === '/song/') {
        require __DIR__ . '/songs/song-details-page.php';
    } else if ($parsed_url['path'] === '/premium') {
        require __DIR__ . '/premium-bino/main-page.php';
    } else if (substr($parsed_url['path'], 0, 16) === '/premium/artist' || substr($parsed_url['path'], 0, 16) === '/premium/artist') {
        require __DIR__ . '/premium-bino/singer-page.php';
    } else if ($parsed_url['path'] === '/song-premium') {
        require __DIR__ . '/premium-bino/song-premium-page.php';
    } else if ($parsed_url['path'] === '/api/song-detail') {
        require __DIR__ . '/songs/script/get_song_detail.php';
    } else if ($parsed_url['path'] === '/api/song-stats') {
        require __DIR__ . '/songs/script/get_songs_stats.php';
    } else if ($parsed_url['path'] === '/api/get-songs') {
        require __DIR__ . '/songs/script/get_songs.php';
    } else if ($parsed_url['path'] === '/login') {
        require __DIR__ . '/auth/login.php';
    } else if ($parsed_url['path'] === '/logout') {
        require __DIR__ . '/auth/logout.php';
    } else if ($parsed_url['path'] === '/user/list') {
        require __DIR__ . '/admin/user_list.php';
    } else if ($parsed_url['path'] === '/search') {
        require __DIR__ . '/songs/search.php';
    } else if ($parsed_url['path'] === '/insert-album') {
        require __DIR__ . '/album/insert-page.php';
    } else if ($parsed_url['path'] === '/detail-album') {
        require __DIR__ . '/album/detail-page.php';
    } else if ($parsed_url['path'] === '/api/detail-album') {
        require __DIR__ . '/album/api/detail.php';
    } else if ($parsed_url['path'] === '/albums') {
        require __DIR__ . '/album/album-list-page.php';
    } else if ($parsed_url['path'] === '/api/albums') {
        require __DIR__ . '/album/api/album-list.php';
    } else if ($parsed_url['path'] === '/api/get-subscriptions') {
        require __DIR__ . '/premium-bino/script/subscription.php';
    } else if ($parsed_url['path'] === '/api/adj-db') {
        require __DIR__ . '/premium-bino/script/adjustment-db.php';
    }
}

//      -> POST REQUESTS
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($parsed_url['path'] === '/api/upload') {
        require __DIR__ . '/songs/script/upload.php';
    } else if ($parsed_url['path'] === '/api/insert-album') {
        require __DIR__ . '/album/api/insert.php';
    } else if ($parsed_url['path'] === '/api/edit-album') {
        require __DIR__ . '/album/api/edit.php';
    } else if ($parsed_url['path'] === '/api/delete-album') {
        require __DIR__ . '/album/api/delete.php';
    } else if ($parsed_url['path'] === '/api/update-song') {
        require __DIR__ . '/songs/script/update_song.php';
    } else if ($parsed_url['path'] === '/api/update-subs') {
        require __DIR__ . '/premium-bino/script/update-subs.php';
    } else if ($parsed_url['path'] === '/api/req-subs') {
        require __DIR__ . '/premium-bino/script/make-subs.php';
    }
}
//      --> DELETE REQUESTS
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if ($parsed_url['path'] === '/api/delete-song') {
        require __DIR__ . '/songs/script/delete_song.php';
    } else if ($parsed_url['path'] === '/api/delete-album') {
        require __DIR__ . '/album/api/delete.php';
    } else if ($parsed_url['path'] === '/api/delete-from-album') {
        require __DIR__ . '/album/api/delete-song.php';
    }
}
