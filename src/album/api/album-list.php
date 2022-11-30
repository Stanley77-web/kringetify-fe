<?php
    include_once  __DIR__ . '/../../database/database.php';
    $page = $_GET['page'];
    $stat = $_GET['stat'];
    $offset = ($page - 1) * 12;

    $stmt = $conn->prepare("SELECT * FROM album ORDER BY Judul LIMIT 12 OFFSET ?");
    $stmt->bind_param("i", $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $album = $result->fetch_all(MYSQLI_ASSOC);

    if ($stat) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM album");
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_all(MYSQLI_ASSOC);
        $count = $count[0]['COUNT(*)'];

        echo json_encode(array('albums' => $album, 'count' => $count));
    } else {
        echo json_encode(array('albums' => $album));
    }
?>