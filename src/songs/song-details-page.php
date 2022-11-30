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
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/song-details-page.css">
    <link rel="stylesheet" href="../css/template/header.css">
    <link rel="stylesheet" href="../css/template/navbar.css">
    <link rel="stylesheet" href="../css/template/dashboard.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Song - Kringetify</title>
</head>


<body onload="handleOnLoad();">
    <div class="page">
        <?php
        require __DIR__ . '/../html_template/header.php';
        require __DIR__ . '/../html_template/navbar.php';
        echo_header();
        echo_navbar();
        ?>
        <div class=dashboard>
            <h2 id="error-msg">You found an easter egg! have a cookie</h2>
            <div id="dashboard">
                <div class="flexbox-container detail-header">
                    <img src="" alt="Cover not found" id="cover-image">
                    <div class="detail-text">
                        <h2 id="title"></h2>
                        <h3 id="album"  onclick="directAlbum()">
                        </h3>
                        <h4 id="subtitle"></h4>
                        
                    </div>
                </div>

                <div class="flexbox-container">
                    <audio controls id="audio-player" onplay="handleAudioPlayed();">
                        <source src="">
                        Your browser does not support playing the audio.
                    </audio>
                </div>

                <?php 
                    $html = <<<"EOT"
                            <div id="admin-page" >
                                <div class="flexbox-container">
                                    <div class="flexbox-container edit-song-details" onclick="toggleEditElement();">
                                        <!-- <h2>Edit Song Details</h2> -->
                                        <button id="edit-song-details-button" >Edit Song Details</button>
                                    </div>
                                    <div id="admin-form">
                                        <form id="updateSongForm" onsubmit="submit()">
                                            <div class="flexbox-container">
                                                Insert song title:
                                                <input type="text" name="songTitle" id="songTitle" placeholder="Enter song title">
                                                Insert song genre:
                                                <input type="text" name="songGenre" id="songGenre" placeholder="Enter song genre">
                                                Insert song release date:
                                                <input type="date" name="songReleaseDate" id="songReleaseDate" placeholder="Enter song release date">            
                                                Select song cover:
                                                <input type="file" name="image" id="image">
                                                Select audio file:
                                                <input type="file" name="audio" id="audio">
                                                <div class="flexbox-container" id="edit-song-buttons">
                                                    <input type="submit" value="Update" name="submit">
                                                    <input type="button" value="DELETE SONG" name="delete" onclick="handleDeleteBtn();" id="delete-btn">
                                                </div>
                                            </div>
                                        </form>
                                        <div class="flexbox-container song-update-success">
                                            <div id="update-status">
                                                <p id="update-status-text">Placeholder</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            EOT;
                    
                    if ($is_admin === "true") {
                        echo $html;
                    }
                ?>

            </div>

        </div>
</body>

</html>

<script>
    var song_id = "<?php print($song_id); ?>";

    function handleResponseError(response) {
        document.getElementById("error-msg").innerHTML = response.err_msg;
        document.title = "Error - Kringetify";
        document.getElementById("error-msg").style.display = 'block';
        document.getElementById("error-msg").style.padding = '30px';
        document.getElementById("dashboard").style.display = 'none';
    }

    function handleResponse(response) {
        // handle json response from xhr
        document.getElementById("title").innerHTML = response.song_detail.Judul;
        if (response.song_detail.album_name === null) {
            document.getElementById("album").innerHTML = "Unknown Album";
        } else {
            var hidden_input = "<input type='hidden' id='song-id' value=" + response.song_detail.album_id + ">"
            var album_html = document.getElementById("album")
            album_html.innerHTML = hidden_input + response.song_detail.album_name;
            album_html.style.cursor = "pointer";
        }
        document.title = response.song_detail.Judul + " - Kringetify";

        let subtitleFilled = false;
        let subtitle = "";
        if (response.song_detail.Penyanyi != null) {
            subtitle += response.song_detail.Penyanyi;
            subtitleFilled = true;
        }
        if (response.song_detail.Genre != null) {
            if (subtitleFilled) {
                subtitle += "  ●  "
            }
            subtitle += response.song_detail.Genre;
            subtitleFilled = true;
        }
        if (response.song_detail.Tanggal_terbit != null) {
            if (subtitleFilled) {
                subtitle += "  ●  "
            }
            subtitle += response.song_detail.Tanggal_terbit;
            subtitleFilled = true;
        }
        subtitle += "  ●  " + (response.song_detail.Duration - (response.song_detail.Duration % 60)) / 60 + " menit " + response.song_detail.Duration % 60 + " detik";
        document.getElementById("subtitle").innerHTML = subtitle;

        if (ableToPlay()){
            document.getElementById("audio-player").src = "../database/storage/songs/" + response.song_detail.Audio_path;
        } else {
            document.getElementById("audio-player").src = "../database/storage/songs/iklan.mp3" ;
        }
        if (response.song_detail.Image_path != null) {
            document.getElementById("cover-image").src = "../database/storage/images/" + response.song_detail.Image_path;
        } else {
            document.getElementById("cover-image").src = "../database/storage/images/coverless.jpg";
        }

        document.getElementById("dashboard").style.display = 'block';
    }

    function handleOnLoad() {
        // do async get request to /api/song-detail with song_id as parameter
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "/api/song-detail?song_id=" + song_id, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                handleResponse(JSON.parse(xhr.responseText));
            } else if (xhr.status == 400) {
                handleResponseError(JSON.parse(xhr.responseText));
            }
        }
        xhr.send();
    }

    function ableToPlay(){
        let logged_in = "<?php print($logged_in); ?>";
        if (logged_in){
            return true;
        }
        let cookies = document.cookie;
        if (cookies.includes("song_id_1=" + song_id) || cookies.includes("song_id_2=" + song_id) || cookies.includes("song_id_3=" + song_id)) {
            return true;
        }
        let cookies_set = 0;
        if (cookies.includes("song_id_1=")) {
            cookies_set++;
        }
        if (cookies.includes("song_id_2=")) {
            cookies_set++;
        }
        if (cookies.includes("song_id_3=")) {
            cookies_set++;
        }
        if (cookies_set < 3) {
            return true;
        }
        return false;
    }

    function printCookies(){
        console.log(document.cookie);
    }
    
    function clearPlayableCookies(){
        document.cookie = "song_id_1=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        document.cookie = "song_id_2=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        document.cookie = "song_id_3=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    }

    function setCookie(cName, cValue) {
        let date = new Date();
        date.setTime(date.getTime() + (1 * 24 * 60 * 60 * 1000));
        const expires = "expires=" + date.toUTCString();
        document.cookie = cName + "=" + cValue + "; " + expires + "; path=/";
    }

    function handleAudioPlayed(){
        let cookies = document.cookie;
        let logged_in = "<?php print($logged_in); ?>";
        if (!logged_in){
            if (cookies.includes("song_id_1=" + song_id) || cookies.includes("song_id_2=" + song_id) || cookies.includes("song_id_3=" + song_id)) {
                return;
            }
            if (!cookies.includes("song_id_1=")) {
                setCookie("song_id_1", song_id);
            } else if (!cookies.includes("song_id_2=")) {
                setCookie("song_id_2", song_id);
            } else if (!cookies.includes("song_id_3=")) {
                setCookie("song_id_3", song_id);
            }
        }
    }

    function clearInput() {
        document.getElementById("songTitle").value = "";
        document.getElementById("songGenre").value = "";
        document.getElementById("songReleaseDate").value = "";
        document.getElementById("image").value = "";
        document.getElementById("audio").value = "";
    }

    function handleFormResponse(response) {
        if (response.success) {
            document.getElementById("update-status-text").style.color = "#3DFF00";
            document.getElementById("update-status-text").innerHTML = "Update successful!";
            clearInput();
            handleOnLoad();
        } else {
            document.getElementById("update-status-text").style.color = "#FF0B0B";
            document.getElementById("update-status-text").innerHTML = response.err_msg;
        }
        document.getElementsByClassName("song-update-success")[0].style.display = 'block';
        setTimeout(function() {
            document.getElementsByClassName("song-update-success")[0].style.display = 'none';
        }, 7000);
        document.getElementById("updateSongForm").submit.disabled = false;
        console.log(response);
    }

    // on form submit, send xhr POST request to /api/update-song
    function submit () {
        // set button to disabled
        document.getElementById("updateSongForm").submit.disabled = true;
        e.preventDefault();
        var formData = new FormData();
        formData.append("song_id", song_id);
        formData.append("songTitle", document.getElementById("songTitle").value);
        formData.append("songGenre", document.getElementById("songGenre").value);
        formData.append("songReleaseDate", document.getElementById("songReleaseDate").value);
        formData.append("image", document.getElementById("image").files[0]);
        formData.append("audio", document.getElementById("audio").files[0]);
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "/api/update-song", true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                clearInput();
                handleFormResponse(JSON.parse(xhr.responseText));
            }
            console.log(xhr.responseText);
        }
        xhr.send(formData);
    }

    // document.getElementById("updateSongForm").onsubmit = function(e) {

    // };

    let showEditElement = false;
    function toggleEditElement(){
        if (showEditElement){
            showEditElement = false;
        } else {
            showEditElement = true;
            document.getElementById("delete-btn").style.fontWeight = "normal";
            confirmDelete = false;
        }
        handleShowEditEl();
    }

    function handleShowEditEl(){
        if (showEditElement){
            document.getElementById("admin-form").style.display = 'block';
        } else {
            document.getElementById("admin-form").style.display = 'none';
        }
    }

    let confirmDelete = false;
    function handleDeleteBtn(){
        if (!confirmDelete){
            confirmDelete = true;
            alert("Are you sure? Press the delete button again to delete this song.");
            document.getElementById("delete-btn").style.fontWeight = "bold";
        } else {
            var xhr = new XMLHttpRequest();
            xhr.open("DELETE", "/api/delete-song?song_id=" + song_id, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    alert("Song deleted successfully!");
                    handleOnLoad();
                }
            }
            xhr.send();
        }
    }

    function directAlbum(){
        console.log("directing to album");
        var album_id = document.getElementById("song-id").value
        console.log(album_id);
        window.location.href = "/detail-album?album_id=" + album_id;
    }
</script>