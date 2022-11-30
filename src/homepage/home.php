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
  <title>Spotify - Home</title>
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
      <h1>Welcome, <?php if (isset($_SESSION['username'])) echo $_SESSION['username'];
                    else echo "Guest"; ?>!</h1>
      <h2>New Song List</h2>
      <table id="song-list">
        <tr id="title-row">
          <th name="title-index">#</th>
          <th>TITLE</th>
          <th>YEAR</th>
          <th>GENRE</th>
        </tr>
        <?php
        include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';
        include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/song_list.php';
        $result = $conn->query("
        SELECT *
        FROM (
          SELECT *
          FROM song
          ORDER BY song_id DESC LIMIT 10
        ) f
        ORDER BY judul
        ");
        $i = 1;
        while ($row = mysqli_fetch_array($result)) {
          $date = DateTime::createFromFormat("Y-m-d", $row['Tanggal_terbit']);
          $year = $date->format("Y");
          $imgpath = "../database/storage/images/";
          if ($row["Image_path"] != null){
            $imgpath .= $row["Image_path"];
          } else {
            $imgpath .= "coverless.jpg";
          }
          echo_sl($i, $imgpath, $row['Judul'], $row['Penyanyi'], $year, $row['Genre'], $row['song_id']);
          $i++;
        }
        ?>

      </table>
    </div>
</body>

</html>