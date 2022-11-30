<?php
session_start();

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  header("location: /");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/login.css">
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Kringetify</title>
  <script src="auth/script/login.js" defer></script>
</head>

<body>
  <div class="login-page">
    <img class="logo" src="../img/kringetify_logo_black.png" alt="logo">
    <div class="line"></div>
    <div class="flexbox-container">
      <p>To continue, log in to Kringetify</p>
      <form id="login-form">
        <div class="flexbox-container">
          <label>Username</label>
          <input type="text" name="username" placeholder="Enter your username">
          <label>Password</label>
          <input type="password" name="password" placeholder="Enter your password">
          <input type="submit" name="login" id="login-button" value="LOG IN">
        </div>
      </form>
      <p id="login-status">
      </p>
      <div class="line"></div>
      <p>Don't have an account? <a href="/register"> Sign up for Kringetify </a></p>
    </div>
  </div>
</body>

</html>