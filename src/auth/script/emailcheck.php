<?php
include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$email = $_POST['email'];
if (empty($email)) {
  echo "err_empty";
  exit();
} else if (!preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/', $email)) {
  echo "err_regex";
  exit();
} else if (strlen($email) > 255) {
  echo "err_length";
  exit();
}

$stmt = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
  echo "err_email_used";
  $conn->close();
  exit();
} else {
  echo "success";
  $conn->close();
  exit();
}
