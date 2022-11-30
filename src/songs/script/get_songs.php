<?php
    include_once  __DIR__ . '/../../database/database.php';

    $query = "SELECT * FROM song ";
    if (! empty($_GET['song_amount'])){
        $song_amount = $_GET['song_amount'];
    } else {
        $song_amount = 12;
    }
    if (! empty($_GET['page'])){
        $page = $_GET['page'];
    } else {
        $page = 1;
    }
    $where_params = array();
    if (! empty($_GET['song_name'])){
        $where_params[] = "Judul LIKE '%" . $_GET['song_name'] . "%'";
    }
    if (! empty($_GET['genre'])){
        if ($_GET['genre'] == 'null'){
            $where_params[] = "Genre is null";
        } else {
            $where_params[] = "Genre = '" . $_GET['genre'] . "'";
        }
    }
    $ordered_by = "song_id";
    if (! empty($_GET['sorted_by'])){
        $ordered_by = $_GET['sorted_by'];
    }
    if (! empty($_GET['is_desc']) && $_GET['is_desc'] == "true"){
        $ordered_by .= " DESC";
    }

    //build query
    if (count($where_params) > 0){
        $query .= "WHERE ";
        $has_one_param = false;
        foreach ($where_params as $param){
            if($has_one_param){
                $query .= "AND ";
            }
            $query .= $param . " ";
            $has_one_param = true;
        }
    }
    try {
        $query .= "ORDER BY " . $ordered_by . " ";
        $query .= "LIMIT " . $song_amount . " OFFSET " . ($page - 1) * $song_amount;
    
        // echo json_encode(array("query" => $query));
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $resp = array();
        $counter = 0;
        $result = $stmt->get_result();
        $songs = $result->fetch_all(MYSQLI_ASSOC);
        foreach ($songs as $song){
            $counter += 1;
            $resp[$counter] = $song;
        }
        echo json_encode(array("songs" => $resp, "page" => $page, "song_amount" => count($songs), "error" => false, "err_msg" => ""));
    } catch (Exception $e){
        echo json_encode(array("error" => true, "err_msg" => $e->getMessage()));
    }
?>