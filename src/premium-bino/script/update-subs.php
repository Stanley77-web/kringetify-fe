<?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

    $update_status = TRUE;
    $message = "";

    if (empty($_POST['creator-id']) || 
        empty($_POST['subscriber-id']) ||
        empty($_POST['status'])) {
        $update_status = FALSE;
        $message = "Failed. expected input in creator-id, subscriber-id, status";
    }
    
    $creator_id = $_POST['creator-id'];
    $subscriber_id = $_POST['subscriber-id'];

    if ($status === 'PENDING') {
        $update_status = FALSE;
        $message = "Failed. status cannot be pending";
    }

    $stmt = $conn->prepare("SELECT * FROM subscription WHERE creator_id = ? AND subscriber_id = ?");
    $stmt->bind_param("ii", $creator_id, $subscriber_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $update_status = FALSE;
        $message = "subscription not exists";
    }
    $status = $result->fetch_assoc()['status'];

    if ($update_status && $status !== 'PENDING') {
        $update_status = FALSE;
        $message = "Failed. subscription is already " . strtolower($status);
    }

    $status = $_POST['status'];

    if ($update_status) {
        $stmt = $conn->prepare("UPDATE subscription SET status = ? WHERE creator_id = ? AND subscriber_id = ?");
        $stmt->bind_param("sii", $status, $creator_id, $subscriber_id);
        $stmt->execute();
        $message = "subscription updated";
    }
    $response = array(
        "update_status" => $update_status,
        "message" => $message
    );
    echo json_encode($response);
?>