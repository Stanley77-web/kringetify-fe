<?php

include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$delete_song_status = TRUE;
$error_message = "";

$title = $_GET['song-title'];
$artist = $_GET['song-artist'];
$artists = explode(", ", $artist);
$count = count($artists);

while ($count) {
    $count--;
    $stmt = $conn->prepare("UPDATE song SET album_id = NULL WHERE Judul = ? AND Penyanyi = ?");
    $stmt->bind_param("ss", $title, $artists[$count]);
    $stmt->execute();
}

$response = array(
    "delete_song_status" => $delete_song_status,
    "error_message" => $error_message
);

echo json_encode($response);
?>