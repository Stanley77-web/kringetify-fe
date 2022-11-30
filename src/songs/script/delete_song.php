<?php
    if (! isset($_GET['song_id'])){
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'err_msg' => 'Missing song_id'
        ]);
        exit;
    }

    include_once  __DIR__ . '/../../database/database.php';
    $song_id = $_GET['song_id'];

    try {
        // try deleting audio and image files
        $query = "SELECT Image_path, Audio_path FROM song WHERE song_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $song_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $song = $result->fetch_all(MYSQLI_ASSOC)[0];
        exec("rm './database/storage/songs/" . $song['Audio_path'], $output, $exit_code);
        if ($song['Image_path'] !== null){
            exec("rm './database/storage/images/" . $song['Image_path'], $output, $exit_code);
        }

        // removing entry from db        
        $query = "DELETE FROM song WHERE song_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $song_id);
        $stmt->execute();
        echo json_encode([
            'success' => true,
            'error' => false,
            'err_msg' => ''
        ]);
    } catch (Exception $e){
        http_response_code(500);
        echo json_encode([
            'error' => true,
            'err_msg' => $e->getMessage()
        ]);
        exit;
    }

?>