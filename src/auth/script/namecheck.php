<?php

$name = $_POST['name'];
if (empty($name)) {
  echo "err_empty";
  exit();
} else if (strlen($name) > 255) {
  echo "err_length";
  exit();
} else {
  echo "success";
  exit();
}
