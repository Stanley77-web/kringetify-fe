<?php

include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$uploadOk = 1;
$err_msg = "";

// check if the song title and release date is empty
if (empty($_POST['songTitle']) || empty($_POST['songReleaseDate'])) {
    $err_msg = "Please fill in all the fields (at minimum, song title and release date)";
    $uploadOk = 0;
}


// check if there is an audio file
if ($uploadOk == 1 && $_FILES["audio"] === null) {
    $err_msg = "Error: audio file not provided";
    $uploadOk = 0;
}

// Check if image file is a actual image or fake image
if (isset($_POST["submit"]) && $uploadOk == 1 && ($_FILES["image"]["error"] == 0)) {
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        $err_msg = "Error: File is not an image.";
        $uploadOk = 0;
    }
}


// Check file size
if (isset($_FILES["image"]) && $_FILES["image"]["size"] > 5000000 && $uploadOk == 1) {
    $err_msg = "Error: image file is too large (max 5 MB).";
    $uploadOk = 0;
}
if ($_FILES["audio"]["size"] > 50000000 && $uploadOk == 1) {
    $err_msg = "Error: audio file is too large (max 50 MB).";
    $uploadOk = 0;
}

// Allow certain file formats
if (isset($_FILES["image"]) && $uploadOk == 1 && ($_FILES["image"]["error"] == 0)) {
    $mime_types = ["image/gif", "image/png", "image/jpeg"];
    if (!in_array($_FILES["image"]["type"], $mime_types)) {
        $err_msg =  "Error: unsupported image type (only JPG, JPEG, PNG & GIF files are supported).";
        $uploadOk = 0;
    };
}
if ($uploadOk == 1) {
    $mime_types2 = ["audio/mpeg", "audio/mp4", "audio/ogg", "audio/vnd.wav"];
    if (!in_array($_FILES["audio"]["type"], $mime_types2)) {
        $err_msg =  "Error: unsupported audio type (only MP3, MP4, OGG & WAV files are supported) versus " . $_FILES["audio"]["type"];
        $uploadOk = 0;
    };
}

$title = $_POST["songTitle"];
$album_id = 0;
$date = $_POST["songReleaseDate"];
if (! empty($_POST["songAlbum"])) {
    $album_id = $_POST["songAlbum"];
}

// Check if album_id provided or not
if ($album_id != 0) {
    $stmt = $conn->prepare("SELECT song_id, album_id FROM song WHERE Judul = ? AND Tanggal_terbit = ?");
    $stmt->bind_param("ss", $title, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $album = $result->fetch_assoc();
    if ($album['album_id'] != NULL) {
        $err_msg = "Error: song already exists in the album";
        $uploadOk = 0;
    } else {
        $stmt = $conn->prepare("UPDATE song SET album_id = ? WHERE song_id = ?");
        $stmt->bind_param("ii", $album_id, $album['song_id']);
        $stmt->execute();
    }
}
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    // send resp
    $response = array(
        'upload_status' => false,
        'image_upload_status' => false,
        'audio_upload_status' => false,
        'err_msg' => $err_msg
    );

    echo json_encode($response);
    // if everything is ok, try to upload file
} else {
    $currentDate = new DateTime();
    $file_name_salt = $currentDate->format('[Y-m-d]_[H-i-s]');
    $image_target_dir = "/../../database/storage/images/";
    $audio_target_dir = "/../../database/storage/songs/";
    $audio_uploadOk = 0;
    $image_uploadOk = 0;

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $image_pathfile = pathinfo($_FILES["image"]["name"]);
        $image_basename = preg_replace("/[^\w-]/", '_', $image_pathfile['filename']);
        $image_result_name = $file_name_salt . $image_basename . "." . $image_pathfile['extension'];
        $image_target_file = __DIR__ . $image_target_dir . $image_result_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_target_file)) {
            $image_uploadOk = 1;
        }
    }

    $audio_pathfile = pathinfo($_FILES["audio"]["name"]);
    $audio_basename = preg_replace("/[^\w-]/", '_', $audio_pathfile['filename']);
    $audio_result_name = $file_name_salt . $audio_basename . "." . $audio_pathfile['extension'];
    $audio_target_file = __DIR__ . $audio_target_dir . $audio_result_name;
    if (move_uploaded_file($_FILES["audio"]["tmp_name"], $audio_target_file)) {
        // upload successful
        $audio_uploadOk = 1;

        // prepare values for database entry
        exec("ffmpeg -i './database/storage/songs/" . $audio_result_name . "' 2>&1 | grep Duration:", $output, $exit_code);
        $output[0] = preg_replace('/\s+/', '_', $output[0]);
        $duration = explode(":", $output[0]);
        $duration = (int) $duration[1] * 3600 + (int) $duration[2] * 60 + (int) $duration[3];

        $artist = 0;
        $genre = 0;
        $title = $_POST["songTitle"];
        if (!empty($_POST["songArtist"])) {
            $artist = $_POST["songArtist"];
        }
        $date = $_POST["songReleaseDate"];
        if (!empty($_POST["songGenre"])) {
            $genre = $_POST["songGenre"];
        }

        // push to db
        $query = "INSERT INTO song (Judul, Tanggal_terbit, Audio_path, Duration";
        if ($artist != 0) {
            $query = $query . ", Penyanyi";
        }
        if ($genre != 0) {
            $query = $query . ", Genre";
        }
        if ($image_uploadOk == 1) {
            $query = $query . ", Image_path";
        }
        if ($album_id != 0) {
            $query = $query . ", album_id";
        }
        $query .= ") VALUES ('" . $title . "', '" . $date . "', '" . $audio_result_name . "', " . $duration;
        if ($artist != 0) {
            $query = $query . ", '" . $artist . "'";
        }
        if ($genre != 0) {
            $query = $query . ", '" . $genre . "'";
        }
        if ($image_uploadOk == 1) {
            $query = $query . ", '" . $image_result_name . "'";
        }
        if ($album_id != 0) {
            $query = $query . ", " . $album_id;
        }
        $query .= ")";

        $stmt = $conn->prepare($query);
        $stmt->execute();
    }

    // send resp
    $response = array(
        'upload_status' => $audio_uploadOk,
        'image_upload_status' => $image_uploadOk === 1,
        'audio_upload_status' => $audio_uploadOk === 1,
        'err_msg' => $err_msg
    );
    echo json_encode($response);
}
