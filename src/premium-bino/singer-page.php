<?php
$artist_id = $_GET['id'];
session_start();

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  $logged_in = true;
} else {
  $logged_in = false;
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

<body onload="handleOnload();">
  <div class=home-page>
    <?php
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
    include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
    echo_header();
    echo_navbar();
    ?>
    <div class=dashboard>
        <h2 id="error-msg">You found an easter egg! have a cookie</h2>
        <div class="two-pane-dashboard">
            <div>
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
                        <!-- <?php
                        include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/premium_songs_list.php';
                        echo_song(1, "Test", "/database/storage/songs/iklan.mp3");
                        ?>           -->
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</body>

</html>

<script>
    var artist_id = "<?php print($artist_id); ?>";
    var logged_in = "<?php print($logged_in); ?>";

    function handleOnload() {
        if (logged_in == false){
            window.location.href = "http://localhost:3000/";
        }
        if (artist_id === '') {
            document.getElementById("error-msg").innerHTML = "Artist does not exist";
            document.getElementById("error-msg").style.display = "block";
            return;
        }
        // TODO: Authenticate user through soap service
        document.getElementsByClassName("two-pane-dashboard")[0].style.display = 'flex';
        fillSongs();
    }
    
    function changeSong(title, source){
        let audio_source = ".." + source;
        document.getElementById("song-title").innerHTML = "Currently playing: " + title;
        document.getElementById("audio-player").src = audio_source ;
    }

    function fillSongs(){
        var table = document.getElementById("song-list-table");
        // TODO: get songs from database
        var row = table.insertRow(1);
        var index = row.insertCell(0);
        var title = row.insertCell(1);
        row.setAttribute("id", "premium-songs");
        row.setAttribute("onclick", "changeSong('test', '/database/storage/songs/iklan.mp3');");
        index.innerHTML = "1";
        index.setAttribute("id", "song-number-col");
        title.innerHTML = "test";
        title.setAttribute("id", "song-title-col");
    }
</script>