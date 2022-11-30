<?php

include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$insert_status = TRUE;
$error_message = "";

if (empty($_POST['album-title']) || 
    empty($_POST['album-artist']) ||
    empty($_POST['album-release-date']) ||
    empty($_FILES['album-cover'])) {
    $insert_status = FALSE;
    $error_message = "Please fill in all the fields (at minimum, album title, artist, release date, and cover)";
}

if ($insert_status && isset($_FILES["album-cover"]) && $_FILES["album-cover"]["size"] > 5000000) {
    $insert_status = FALSE;
    $error_message = "Error: image file is too large (max 5 MB).";
}

if ($insert_status) {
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

    $valid = TRUE && $image_upload_status;

    $title = $_POST["album-title"];
    if (!empty($_POST["album-genre"])) {
        $genre = $_POST["album-genre"];
    }
    $artist = $_POST["album-artist"];
    $date = $_POST["album-release-date"];

    $stmt = $conn->prepare("SELECT * FROM album WHERE Judul = ? AND Penyanyi = ?");
    $stmt->bind_param("ss", $title, $artist);
    $stmt->execute();
    $result = $stmt->get_result();
 
    if ($result->num_rows > 0) {
        $valid = FALSE;
        $error_message = "Album already exists in the database.";
    }

    # execute query
    if ($valid) {
        $query = "INSERT INTO album (Judul, Penyanyi, Total_duration, Image_path, Tanggal_terbit";
        if ($genre) {
            $query .= ", Genre";
        }        
    
        $query .= ") VALUES ('$title', '$artist', 0, '$image_saved_name', '$date'";
        if ($genre) {
            $query .= ", '$genre'";
        }
        $query .= ")";
    
        $stmt = $conn->prepare($query);
        $stmt->execute();
    }

    $response = array(
        'insert_status' => $valid,
        'error_message' => $error_message
    );
    echo json_encode($response);

} else {
    $response = array(
        'insert_status' => false,
        'error_message' => $error_message
    );

    echo json_encode($response);
}
?>