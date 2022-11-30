 <?php
  include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
  session_start();

  $err = "";
  $name = $_POST['name'];
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  if (empty($name) || empty($username) || empty($email) || empty($password)) {
    echo "err_empty";
    exit;
  } else if (strlen($name) > 255 || strlen($username) > 255 || strlen($email) > 255 || strlen($password) > 255) {
    echo "err_length";
    exit;
  } else if (!preg_match('/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/', $email)) {
    echo "err_regex_email";
    exit;
  } else if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    echo "err_regex_username";
    exit;
  } else {
    $stmt = $conn->prepare("SELECT user_id FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
      echo "err_username_taken";
      $conn->close();
      exit;
    } else {
      $stmt = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $result = $stmt->get_result();
      if ($result->num_rows == 1) {
        echo "err_email_used";
        $conn->close();
        exit;
      } else if ($password != $confirm_password) {
        echo "err_password_mismatch";
        exit;
      } else {
        $bool = 0;
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO user (email, password, username, isAdmin) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $email, $password_hash, $username, $bool);
        $stmt->execute();
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $username;
        $_SESSION["isAdmin"] = false;
        echo "success";
        $conn->close();
        exit;
      }
    }
  }
