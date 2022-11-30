<?php

    include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
    $test = "";

    if (! isset($_POST['song_id'])){
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'err_msg' => 'Missing song_id'
        ]);
        exit;
    }
    $query = "UPDATE song SET ";
    $hasParams = false;

    if (!empty($_POST['songTitle'])) {
        $query .= "Judul = '" . $_POST['songTitle'] . "' ";
        $hasParams = true;
    }
    if (!empty($_POST['songReleaseDate'])) {
        if ($hasParams){ $query .= ", "; }
        $query .= "Tanggal_terbit = '" . $_POST['songReleaseDate'] . "' ";
        $hasParams = true;
    }
    if (!empty($_POST['songGenre'])) {
        if ($hasParams){ $query .= ", "; }
        $query .= "Genre = '" . $_POST['songGenre'] . "' ";
        $hasParams = true;
    }
    // upload file section
    // audio
    if (isset($_FILES["audio"])){
        // check filetype
        $finfo2 = new finfo(FILEINFO_MIME_TYPE);
        $mime_type2 = $finfo2->file($_FILES["audio"]["tmp_name"]);
        $mime_types2 = ["audio/mpeg", "audio/mp4", "audio/ogg", "audio/vnd.wav"];
        if ( ! in_array($_FILES["audio"]["type"], $mime_types2)) {
            http_response_code(400);
            echo json_encode([
                'error' => true,
                'err_msg' => 'Unsupported audio type (only MP3, MP4, OGG & WAV files are supported).'
            ]);
            exit;
        };

        // delete existing file
        $query2 = "SELECT Audio_path FROM song WHERE song_id = " . $_POST['song_id'];
        $stmt2 = $conn->prepare($query2);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $song2 = $result2->fetch_all(MYSQLI_ASSOC)[0];
        if ($song2['Audio_path'] !== null) { 
            exec("rm './database/storage/songs/" . $song2['Audio_path'] . "'", $output, $exit_code); 
        }


        // set file to storage
        $currentDate = new DateTime();
        $file_name_salt = $currentDate->format('[Y-m-d]_[H-i-s]');
        $audio_target_dir = "/../../database/storage/songs/";
        $audio_pathfile = pathinfo($_FILES["audio"]["name"]);
        $audio_basename = preg_replace("/[^\w-]/", '_', $audio_pathfile['filename']);
        $audio_result_name = $file_name_salt . $audio_basename . "." . $audio_pathfile['extension'];
        $audio_target_file = __DIR__ . $audio_target_dir . $audio_result_name;
        if (move_uploaded_file($_FILES["audio"]["tmp_name"], $audio_target_file)) {
            if ($hasParams){ $query .= ", "; }
            $query .= "Audio_path = '" . $audio_result_name . "' ";
            $hasParams = true;
        } else {
            http_response_code(500);
            echo json_encode([
                'error' => true,
                'err_msg' => 'Failed to upload audio file.'
            ]);
            exit;
        }
    }

    // image
    if (isset($_FILES["image"])){
        // check filetype
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES["image"]["tmp_name"]);
        $mime_types = ["image/jpeg", "image/png", "image/gif"];
        if ( ! in_array($_FILES["image"]["type"], $mime_types)) {
            http_response_code(400);
            echo json_encode([
                'error' => true,
                'err_msg' => 'Unsupported image type (only JPEG, PNG & GIF files are supported).'
            ]);
            exit;
        };

        // delete existing file
        $query2 = "SELECT Image_path FROM song WHERE song_id = " . $_POST['song_id'];
        $stmt2 = $conn->prepare($query2);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $song2 = $result2->fetch_all(MYSQLI_ASSOC)[0];
        if ($song2['Image_path'] !== null) { 
            exec("rm './database/storage/images/" . $song2['Image_path'] . "'", $output, $exit_code); 
        }

        // set file to storage
        $currentDate = new DateTime();
        $file_name_salt = $currentDate->format('[Y-m-d]_[H-i-s]');
        $image_target_dir = "/../../database/storage/images/";
        $image_pathfile = pathinfo($_FILES["image"]["name"]);
        $image_basename = preg_replace("/[^\w-]/", '_', $image_pathfile['filename']);
        $image_result_name = $file_name_salt . $image_basename . "." . $image_pathfile['extension'];
        $image_target_file = __DIR__ . $image_target_dir . $image_result_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_target_file)) {
            if ($hasParams){ $query .= ", "; }
            $query .= "Image_path = '" . $image_result_name . "' ";
            $hasParams = true;
        } else {
            http_response_code(500);
            echo json_encode([
                'error' => true,
                'err_msg' => 'Failed to upload image file.'
            ]);
            exit;
        }
    }


    if (!$hasParams){
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'err_msg' => 'No parameters to update'
        ]);
        exit;
    }

    $query .= "WHERE song_id = " . $_POST['song_id'];
    try {
        $stmt = $conn->prepare($query);
        $stmt->execute();
        echo json_encode ([
            'success' => true,
            'error' => false,
            'err_msg' => '',
            'test' => $test
        ]);
    } catch (Exception $e){
        http_response_code(500);
        echo json_encode([
            'error' => true,
            'err_msg' => $e->getMessage(),
            'query' => $query
        ]);
        exit;
    }
?>