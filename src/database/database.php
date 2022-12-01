<?php
// define('DB_SERVER', 'localhost');     // dont change
// define('DB_USERNAME', 'kringetify-be');
// define('DB_PASSWORD', 'password');
// define('DB_DATABASE', 'kringetify');  // Dont change
$env_path = $_SERVER['DOCUMENT_ROOT'] . '/../.env';


try {
  if (!is_readable($env_path)) {
    throw new \RuntimeException(sprintf('%s file is not readable', $env_path));
  }

  $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {

  if (strpos(trim($line), '#') === 0) {
      continue;
  }

  list($name, $value) = explode('=', $line, 2);
  $name = trim($name);
  $value = trim($value);

  if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
      putenv(sprintf('%s=%s', $name, $value));
      $_ENV[$name] = $value;
      $_SERVER[$name] = $value;
    }
  }

  $conn = mysqli_connect(getenv('DB_SERVER').":".getenv('DB_PORT'), getenv('DB_USERNAME'), "", getenv('DB_DATABASE'));
  if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }
} catch (Exception $e) {
  echo $e->getMessage();
}
