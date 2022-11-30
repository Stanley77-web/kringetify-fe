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
  <link rel="stylesheet" href="../css/register.css">
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign up - Kringetify</title>
  <script src="auth/script/register.js" defer></script>
</head>

<body>
  <div class="register-page">
    <img class="logo" src="../img/kringetify_logo_black.png" alt="logo">
    <div class="flexbox-container">
      <p id="register-title"> Sign up for free to start listening. </p>
      <form id="register-form">
        <div class="flexbox-container">
          <label>Name</label>
          <input type="text" onkeyup="nameCheck(this.value)" name="name" id="name" placeholder="Enter your name">
          <p id='name-status'></p>
          <label>Username</label>
          <input type="text" onkeyup="usernameCheck(this.value)" name="username" id="username" placeholder="Enter your username">
          <p id='username-status'></p>
          <label>Email</label>
          <input type="text" onkeyup="emailCheck(this.value)" name="email" id="email" placeholder="Enter your email">
          <p id='email-status'></p>
          <label>Password</label>
          <input type="password" onkeyup="passwordCheck(this.value)" name="password" id="password" placeholder="Enter your password">
          <p id='password-status'></p>
          <label>Confirm Password</label>
          <input type="password" onkeyup="confirmPasswordCheck(this.value)" name="confirm_password" id="confirm-password" placeholder="Enter your confirmation password">
          <p id='confirm-password-status'></p>
          <input type="submit" name="register" id="register-button" value="SIGN UP">
        </div>
      </form>


      <p id="login-redirect">Already have an account? <a href="../login"> Log in </a></p>
    </div>
  </div>
</body>

</html>