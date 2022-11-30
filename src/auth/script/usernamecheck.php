<?php
include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

$username = $_POST['username'];
if (empty($username)) {
  echo "err_empty";
  exit();
} else if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
  echo "err_regex";
  exit();
} else if (strlen($username) > 255) {
  echo "err_length";
  exit();
}

$stmt = $conn->prepare("SELECT user_id FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
  echo "err_username_taken";
  $conn->close();
  exit();
} else {
  echo "success";
  $conn->close();
  exit();
}
