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
    var user_id = "<?php print($_SESSION['user_id']); ?>";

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
        var url = new URLSearchParams(window.location.search);
        var username = url.get('username');
        var name = url.get('name');
        
        document.getElementById("artist-username").innerHTML = username;
        document.getElementById("artist-name").innerHTML = name;

        document.getElementsByClassName("two-pane-dashboard")[0].style.display = 'flex';

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "http://localhost:8081/api/get-user-songs/" + artist_id + "/" + user_id , true);
        xhr.onreadystatechange = function() {
            if (xhr.status == 200 && xhr.readyState == 4) {
                fillSongs(JSON.parse(xhr.responseText));
            } else if (xhr.status != 200) {
                // window.location.href = "http://localhost:3000/premium";
                var player = document.getElementById("song-player");
            }
        }
        xhr.send();
    }
    
    function changeSong(title, source){
        console.log("Changing song to: " + source);
        let audio_source = "http://localhost:8081/" + source;
        console.log(audio_source);
        document.getElementById("song-title").innerHTML = "Currently playing: " + title;
        document.getElementById("audio-player").src = audio_source ;
    }

    function fillSongs(response){
        var res = response.result;

        if (res.length == 0) {
            var player = document.getElementById("song-player");
            player.innerHTML = "No songs found";
            player.style.display = "block";
            return;
        }

        document.getElementById("song-list").style.display = "block";
        document.getElementById("song-player").style.display = "block";
        var table = document.getElementById("song-list-table");
        

        for (var i = 0; i < res.length; i++) {
            var row = table.insertRow(i + 1);
            var song_number = row.insertCell(0);
            var song_title = row.insertCell(1);
            song_number.innerHTML = i + 1;
            song_title.innerHTML = res[i].Judul;
            song_title.setAttribute("onclick", "changeSong('" + res[i].Judul + "', '" + res[i].Audio_path + "')");
        }
    }
</script>