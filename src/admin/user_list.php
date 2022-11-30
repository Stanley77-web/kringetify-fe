<?php
session_start();
if ($_SESSION["hasAdminPrivilleges"] != true) {
  header("location: /");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/home.css">
  <link rel="stylesheet" href="../css/template/header.css">
  <link rel="stylesheet" href="../css/template/navbar.css">
  <title>User Lists - Kringetify</title>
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
      <h2>User List</h2>
      <table id="song-list">
        <tr>
          <th name="title-index">#</th>
          <th>USERNAME</th>
          <th>EMAIL</th>
        </tr>
        <?php
        include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
        include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/user_list.php';
        $result = $conn->query("SELECT username, email FROM user ORDER BY user_id");
        $i = 1;
        while ($row = mysqli_fetch_array($result)) {
          echo_ul($i, $row['username'], $row['email']);
          $i++;
        }
        ?>
      </table>
    </div>
</body>

</html>