<?php
    include_once  __DIR__ . '/../../database/database.php';
    $query = "";
    if (! empty($_GET['stats'])){
        if ($_GET['stats'] === 'genres'){
            try {
                $query = "SELECT DISTINCT genre FROM song ORDER BY genre;";
                $stmt = $conn->prepare($query);
                $stmt->execute();
                $resp = array();
                $result = $stmt->get_result();
                $genres = $result->fetch_all(MYSQLI_ASSOC);
                foreach($genres as $genre){
                    $resp[] = $genre['genre'];
                }
                echo json_encode(array("genre_list" => $resp, "genre_amt" => count($genres), "error" => false, "err_msg" => ""));
            } catch (Exception $e){
                echo json_encode(array("error" => true, "err_msg" => $e->getMessage()));
            }
        }  else if ($_GET['stats'] === 'pages') {
            try {
                $query = "SELECT COUNT(*) FROM song ";
                $where_params = array();
                if (! empty($_GET['song_name'])){
                    $where_params[] = "Judul LIKE '%" . $_GET['song_name'] . "%'";
                }
                if (! empty($_GET['genre'])){
                    $where_params[] = "genre = '" . $_GET['genre'] . "'";
                }
                if (! empty($_GET['song_amount'])){
                    $song_amount = $_GET['song_amount'];
                } else {
                    $song_amount = 12;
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

                $stmt = $conn->prepare($query);
                $stmt->execute();
                $result = $stmt->get_result();
                $song_amt = $result->fetch_all(MYSQLI_ASSOC)[0]["COUNT(*)"];
                if ($song_amt % $song_amount == 0){
                    $page_amt = $song_amt / $song_amount;
                } else {
                    $page_amt = floor($song_amt / $song_amount) + 1;
                }
                echo json_encode(array("song_amt" => $song_amt, "pages_amt" => $page_amt,"error" => false, "err_msg" => ""));

            } catch (Exception $e){
                echo json_encode(array("error" => true, "err_msg" => $e->getMessage()));
            }
        }
    }


?>