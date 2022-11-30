<?php

$password = $_POST['password'];
if (empty($password)) {
  echo "err_empty";
  exit();
} else if (strlen($password) > 255) {
  echo "err_length";
  exit();
} else {
  echo "success";
  exit();
}
