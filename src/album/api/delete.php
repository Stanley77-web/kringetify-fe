<?php

include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$delete_status = TRUE;
$error_message = "";

$album_id = $_GET['album-id'];

$stmt = $conn->prepare("UPDATE song SET album_id = NULL WHERE album_id = ?");
$stmt->bind_param("i", $album_id);
$stmt->execute();

$stmt = $conn->prepare("DELETE FROM album WHERE album_id = ?");
$stmt->bind_param("i", $album_id);
$stmt->execute();

$response = array(
    "delete_status" => $delete_status,
    "error_message" => $error_message
);

echo json_encode($response);
?>