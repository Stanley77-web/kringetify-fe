<?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
    $env_path = $_SERVER['DOCUMENT_ROOT'] . '/../.env';

    $xml          = '<?xml version="1.0" encoding="utf-8"?>';
    $xml         .= '<Envelope xmlns="http://schemas.xmlsoap.org/soap/envelope/">';
    $xml         .= '<Header>';
    $xml         .= '<apikey>';
    $xml         .= getenv('API_KEY');
    $xml         .= '</apikey>';
    $xml         .= '</Header>';
    $xml         .= '<Body>';
    $xml         .= '<allstatus xmlns="http://www.kringetify.com/ws/"/>';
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


    $xml = simplexml_load_string($result);

    print($xml->Body->allstatusResponse->return);

    if ($xml === false) {
        echo "Failed loading XML: ";
        foreach(libxml_get_errors() as $error) {
          echo "<br>", $error->message;
        }

        $response = array(
            "update_db"     => $xml,
            "message"       => "Failed to update database from soap service"
        );

      } else {
        $stmt = $conn->prepare("DELETE FROM subscription");
        $stmt->execute();

        $data = $xml->xpath("//S:Body/*")[0];
        $query = "INSERT INTO subscription (creator_id, subscriber_id, status) VALUES ";
        for ($i = 0; $i < count($data); $i++) {
            $creator_id = intval((String) $data->return[$i]->creatorId);
            $subscriber_id = intval((String) $data->return[$i]->subscriberId);
            $status = (String) $data->return[$i]->status;
            $query .= "($creator_id, $subscriber_id, '$status')";
            if ($i < count($data) - 1) {
                $query .= ", ";
            }
            
        }
        $stmt = $conn->prepare($query);
        $stmt->execute();
      }

    $response = array(
        "update_db"     => $xml,
        "message"       => "Succes to update database from soap service"
    );

    echo json_encode($response);
?>