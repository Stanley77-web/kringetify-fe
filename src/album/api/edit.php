<?php

include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$edit_status = TRUE;
$error_message = "";

if (empty($_POST['album-title']) || empty($_POST['album-artist'])) {
    $edit_status = FALSE;
    $error_message = "Please fill in all the fields (album title and artist)";
}

if ($edit_status && isset($_FILES["album-cover"]) && $_FILES["album-cover"]["size"] > 5000000) {
    $edit_status = FALSE;
    $error_message = "Error: image file is too large (max 5 MB).";
}

if ($edit_status) {
    $currentDate = new DateTime();
    $file_name_salt = $currentDate->format('[Y-m-d]_[H-i-s]');
    $image_target_directory = "/../../database/storage/images/";
    $image_upload_status = FALSE;

    if (isset($_FILES["album-cover"]) && $_FILES["album-cover"]["error"] == 0) {
        $image_path = pathinfo($_FILES["album-cover"]["name"]);
        $image_basename = preg_replace("/[^\w-]/", '_', $image_path['filename']);
        $image_extension = $image_path['extension'];
        $image_saved_name =  $image_basename . $file_name_salt . "." . $image_extension;
        $image_target_file = __DIR__ . $image_target_directory . $image_saved_name;
        if (move_uploaded_file($_FILES["album-cover"]["tmp_name"], $image_target_file)) {
            $image_upload_status = TRUE;
        }
    }

    $album_id = $_POST["album-id"];
    $artist = $_POST["album-artist"];
    $title = $_POST["album-title"];
    $date = $_POST["album-release-date"];

    $query = "UPDATE album SET Judul = '$title', Penyanyi = '$artist', Tanggal_terbit = '$date'";

    if ($image_upload_status) {
        $query .= ", Image_path = '$image_saved_name'";
    }
    $query .= " WHERE album_id = '$album_id'";

    $stmt = $conn->prepare($query);
    $stmt->execute();

    $response = array(
        'edit_status' => $edit_status,
        'error_message' => $error_message
    );
    echo json_encode($response);
} else {
    $response = array(
        'edit_status' => false,
        'error_message' => $error_message
    );

    echo json_encode($response);
}

?>