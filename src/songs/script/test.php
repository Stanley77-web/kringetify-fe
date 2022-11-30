<?php
    include  __DIR__ . '/../../database/database.php';
    $query = "SELECT count(*) FROM song ORDER BY genre;";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    print_r($result);
    // $genres = $result->fetch_all(MYSQLI_ASSOC);
    // echo $genres[0]["count(*)"];
?>