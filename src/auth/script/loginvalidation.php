 <?php
  include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
  session_start();

  $username = $_POST['username'];
  $password = $_POST['password'];
  if ($username == '' || $password == '') {
    echo "err_empty";
  } else {
    $stmt = $conn->prepare("SELECT user_id, isAdmin, password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
      $user = $result->fetch_assoc();
      if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $username;
        $_SESSION['hasAdminPrivilleges'] = $user['isAdmin'] == 1;
        $_SESSION["logged_in"] = true;
        echo "success";
      } else {
        echo "err_login";
      }
    } else {
      echo "err_login";
    }
  }
  $conn->close();
