<?php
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
  <link rel="stylesheet" href="../css/template/dashboard.css">
  <link rel="stylesheet" href="../css/premium-singer.css">
  <title>Kringetify - Artist</title>
</head>

<body onload="handleOnLoad();">
  <div class=home-page>
    <?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
    echo_header();
    echo_navbar();
    ?>
    <div class=dashboard>
        <div class="two-pane-dashboard">
            <div>
                <h2 id="error-msg">You found an easter egg! have a cookie</h2>
                <div id="dashboard">
                    <div class="detail-text">
                        <h2 id="artist-username">Artist username</h2>
                        <h3 id="artist-name">Artist name</h3>
                    </div>
                </div>
                <div id="song-player">
                    <h2 id="song-title">Currently playing:</h2>
                    <audio controls id="audio-player" onplay="console.log('???');">
                        <source src="">
                        Your browser does not support playing the audio.
                    </audio>
                </div>
            </div>
            <div>
                <div id="song-list">
                    <table id="song-list-table">
                        <tr id="title-row">
                            <th id="song-number-col">#</th>
                            <th id="song-title-col">Title</th>
                        </tr>
                        <?php
                        include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/premium_songs_list.php';
                        echo_song(1, "Test", "/database/storage/songs/iklan.mp3");
                        ?>          
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</body>

</html>

<script>
    function handleOnLoad() {
        document.getElementById("dashboard").style.display = 'block';
        // document.getElementById("error-msg").style.display = 'none';
    }
    
    function changeSong(title, source){
        let audio_source = ".." + source;
        document.getElementById("song-title").innerHTML = "Currently playing: " + title;
        document.getElementById("audio-player").src = audio_source ;


    }
</script>