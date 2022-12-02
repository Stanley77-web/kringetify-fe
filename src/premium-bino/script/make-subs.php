<?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
    $env_path = $_SERVER['DOCUMENT_ROOT'] . '/../.env';

    $make_subs = TRUE;
    $message = "";

    if (empty($_POST['creator-id']) || 
        empty($_POST['subscriber-id'])) {
        $make_subs = FALSE;
        $message = "expected input in creator-id, subscriber-id";
    }
    
    $creator_id = $_POST['creator-id'];
    $subscriber_id = $_POST['subscriber-id'];


    $stmt = $conn->prepare("SELECT * FROM subscription WHERE creator_id = ? AND subscriber_id = ?");
    $stmt->bind_param("ii", $creator_id, $subscriber_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $make_subs = FALSE;
        $message = "already make a request subscription";
    }

    if ($make_subs) {
        $stmt = $conn->prepare("INSERT INTO subscription (creator_id, subscriber_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $creator_id, $subscriber_id);
        $stmt->execute();
        $message = "make a request subscription";

        $xml          = '<?xml version="1.0" encoding="utf-8"?>';
        $xml         .= '<Envelope xmlns="http://schemas.xmlsoap.org/soap/envelope/">';
        $xml         .= '<Header>';
        $xml         .= '<apikey>';
        $xml         .= getenv('API_KEY');
        $xml         .= '</apikey>';
        $xml         .= '</Header>';
        $xml         .= '<Body>';
        $xml         .= '<create xmlns="http://www.kringetify.com/ws/">';
        $xml         .= '<creatorId xmlns="">';
        $xml         .= $creator_id;
        $xml         .= '</creatorId>';
        $xml         .= '<subscriberId xmlns="">';
        $xml         .= $subscriber_id;
        $xml         .= '</subscriberId>';
        $xml         .= '</create>';
        $xml         .= '</Body>';
        $xml         .= '</Envelope>';

        $opts = array('http' =>
            array(
                'method'  => 'POST',
                'header'  => 'Content-Type: text/xml',
                'content' => $xml
            )
        );

        $context  = stream_context_create($opts);

        $result = file_get_contents('http://127.0.0.1:8080/ws/subscription?wsdl', false, $context);

    }

    $response = array(
        "update_status" => $make_subs,
        "message"       => $message
    );

    echo json_encode($response);
?>