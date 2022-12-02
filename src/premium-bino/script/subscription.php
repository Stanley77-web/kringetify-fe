<?php
    if (! isset($_GET['user_id'])){
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'err_msg' => 'Missing subscriber_id'
        ]);
        exit;
    }

    include_once  __DIR__ . '/../../database/database.php';
    $user_id = $_GET['user_id'];
    $status = 0;

    if (!empty($_GET['status'])){
        $status = $_GET['status'];
    }

    try {
        $query = "SELECT creator_id, status FROM subscription WHERE subscriber_id = ?";
        if ($status != 0){
            $query .= " AND status = ?";
        }
        $stmt = $conn->prepare($query);
        if ($status != 0){
            $stmt->bind_param("is", $user_id, $status);
        } else {
            $stmt->bind_param("i", $user_id);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $subscriptions = $result->fetch_all(MYSQLI_ASSOC);
        if (count($subscriptions) == 0){
            echo json_encode([
                'error' => true,
                'err_msg' => 'No subscriptions found'
            ]);
            exit;
        }

        echo json_encode([
            'subscription' => $subscriptions,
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