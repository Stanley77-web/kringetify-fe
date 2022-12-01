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

<body onload="handleOnload()">
  <div class=home-page>
    <?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
    echo_header();
    echo_navbar();
    ?>
    <div class=dashboard>
      <h2>Premium Artists</h2>
      <h3 id="loading-msg">Loading..</h3>
      <table id="artist-list">
        <!-- <tr id="title-row">
          <th name="title-index">#</th>
          <th>Artist</th>
          <th>Status</th>
        </tr> -->
        </div>
      </table>
    </div>
</body>

</html>

<script>
  function handleOnload() {
    var xhr = new XMLHttpRequest();
      xhr.open("GET", "http://localhost:8081/api/get-singers", true);
      xhr.onreadystatechange = function() {
          if (xhr.status == 200 && xhr.readyState == 4) {
            handle200Response(JSON.parse(xhr.responseText));
          }
          else {
            console.log("Error: " + xhr.status);
          }
      }
      xhr.send();
  }

  function handle200Response(response) {
    result = response.result;
    document.getElementById("loading-msg").style.display = "none";
    var table = document.getElementById("artist-list");
    var tableheader = document.createElement("tr");
    var titleIndex = document.createElement("th");
    var titleArtist = document.createElement("th");
    var titleStatus = document.createElement("th");
    titleIndex.innerHTML = "#";
    titleArtist.innerHTML = "Artist";
    titleStatus.innerHTML = "Status";
    tableheader.appendChild(titleIndex);
    tableheader.appendChild(titleArtist);
    tableheader.appendChild(titleStatus);
    table.appendChild(tableheader);


    for (var i = 0; i < result.length; i++) {
      var row = table.insertRow(i + 1);
      var index = row.insertCell(0);
      var name = row.insertCell(1);
      var status = row.insertCell(2);
      var div = document.createElement("div");
      var parentDiv = document.createElement("div");
      parentDiv.className ="title-container list-container";
      row.setAttribute("name", "data-row");
      row.className="row-artist";
      row.setAttribute("onclick", "window.location.href = '/premium/singer?id=" + result[i].user_id + "'");
      index.innerHTML = i + 1;
      index.setAttribute("name", "title-index");
      index.name="title-index";
      name.class="title-container list-container";
      div.className="title-p artist-name-uname";
      div.innerHTML = result[i].username + "</br><span class='song-artist'>" + result[i].name + "</span>";
      name.appendChild(parentDiv.appendChild(div));
      status.innerHTML = "Subscribed";
    }
    document.getElementById("dashboard").style.display = "block";
  }

</script>