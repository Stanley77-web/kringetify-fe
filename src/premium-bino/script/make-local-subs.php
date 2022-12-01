<?php
    if (! isset($_POST['creator_id']) || ! isset($_POST['subscriber_id'])){
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'err_msg' => 'Missing subscriber_id or creator_id'
        ]);
        exit;
    }

    include_once  __DIR__ . '/../../database/database.php';
    $creator_id = $_POST['creator_id'];
    $subscriber_id = $_POST['subscriber_id'];

    try {
        $query = "INSERT INTO subscriptions (creator_id, subscription_id, status) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iis', $creator_id, $subscriber_id, "PENDING");
        $stmt->execute();

        echo json_encode([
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