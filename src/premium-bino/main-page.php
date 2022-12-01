<?php
$song_id = $_GET['id'];
session_start();

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  $logged_in = true;
} else {
  $logged_in = false;
}

if (isset($_SESSION['hasAdminPrivilleges']) && $_SESSION['hasAdminPrivilleges'] === true) {
  $is_admin = "true";
} else {
  $is_admin = "false";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/template/header.css">
  <link rel="stylesheet" href="../css/template/navbar.css">
  <link rel="stylesheet" href="../css/main-page-premium.css">
  <title>Spotify - Premium Artists</title>
  <script src="homepage/home.js" defer></script>
</head>

<body>
  <div class=home-page>
    <?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
    echo_header();
    echo_navbar();
    ?>
    <div class=dashboard>
      <h2>Premium Artists</h2>
      <table id="artist-list">
        <tr id="title-row">
          <th name="title-index">#</th>
          <th>Artist</th>
          <th>Status</th>
        </tr>
        <?php
          include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/premium_artist_list.php';
          echo_artist(1, 1, "Ariana Grande", "Grandeh");
        ?>
      </table>
    </div>
</body>

</html>