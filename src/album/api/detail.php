<?php
    include_once  __DIR__ . '/../../database/database.php';
    
    session_start();

    $album_id = $_GET['album_id'];
    
    $stmt = $conn->prepare("SELECT Judul, Penyanyi, Tanggal_terbit, Image_path, Total_duration FROM album WHERE album_id = ?");
    $stmt->bind_param("i", $album_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $album = $result->fetch_assoc();

    $stmt = $conn->prepare("SELECT COUNT(*) FROM song WHERE album_id = ?");
    $stmt->bind_param("i", $album_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $song_count = $result->fetch_assoc()['COUNT(*)'];

    $admin = false;
    if (isset($_SESSION['hasAdminPrivilleges']) && isset($_SESSION["logged_in"])) {
        $admin = $_SESSION['hasAdminPrivilleges'] && $_SESSION["logged_in"];
    }
    $album["song_count"] = $song_count;
    
    $response = array(
        "fetch_status" => true,
        "album" => $album,
        "is_admin" => $admin
    );

    echo json_encode($response);
?>