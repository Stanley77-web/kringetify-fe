<?php
    include_once  __DIR__ . '/../../database/database.php';
    if (! empty($_GET["song_id"])){
        $query = "SELECT * FROM song";
        $query .= " WHERE song_id = " . $_GET["song_id"];
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        $song = $result->fetch_all(MYSQLI_ASSOC);
        if (count($song) > 0){
            if ($song[0]["album_id"] != NULL) {
                $query = "SELECT album_id, Judul FROM album";
                $query .= " WHERE album_id = " . $song[0]["album_id"];
                $stmt = $conn->prepare($query);
                $stmt->execute();
                $result = $stmt->get_result();
                $album = $result->fetch_all(MYSQLI_ASSOC);
                $song[0]["album_id"] = $album[0]["album_id"];
                $song[0]["album_name"] = $album[0]["Judul"];
            } else {
                $song[0]["album_id"] = NULL;
                $song[0]["album_name"] = NULL;
            }
            echo json_encode(array("song_detail" => $song[0], "error" => false, "err_msg" => ""));
        } else {
            http_response_code(400);
            echo json_encode(array("error" => true, "err_msg" => "Song ID not found"));
        }
    }else {
        http_response_code(400);
        echo json_encode(array("error" => true, "err_msg" => "Song ID is not provided"));
    }
?>