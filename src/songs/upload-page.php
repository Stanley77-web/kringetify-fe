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
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/upload-page.css">
  <link rel="stylesheet" href="../css/template/header.css">
    <link rel="stylesheet" href="../css/template/navbar.css">
    <link rel="stylesheet" href="../css/template/dashboard.css">
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Song - Kringetify</title>
</head>

<body>
    <div class="page">
        <?php
            require __DIR__ . '/../html_template/header.php';
            require __DIR__ . '/../html_template/navbar.php';
            echo_header();
            echo_navbar();
            ?>
        <div class="dashboard">
            <div class="flexbox-container">
                <h2 id="upload">
                    Upload A Song
                </h2>
                <form id="addSongForm" >
                    <div class="flexbox-container">
                        Insert song title:
                        <input type="text" name="songTitle" id="songTitle" placeholder="Enter song title">
                        Insert song artist:
                        <input type="text" name="songArtist" id="songArtist" placeholder="Enter song artist">
                        Insert song genre:
                        <input type="text" name="songGenre" id="songGenre" placeholder="Enter song genre">
                        Insert song release date:
                        <input type="date" name="songReleaseDate" id="songReleaseDate" placeholder="Enter song release date">            
                        Select song cover:
                        <input type="file" name="image" id="image">
                        Select audio file:
                        <input type="file" name="audio" id="audio">
                        <input type="submit" value="Upload" name="submit">
                    </div>
                </form>
                <div class="flexbox-container song-upload-success">
                    <div id="upload-status">
                        <p id="upload-status-text">Placeholder</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script type="text/javascript">

    function clearInput() {
        document.getElementById("songTitle").value = "";
        document.getElementById("songArtist").value = "";
        document.getElementById("songGenre").value = "";
        document.getElementById("songReleaseDate").value = "";
        document.getElementById("image").value = "";
        document.getElementById("audio").value = "";
    }

    function handleResponse(response) {
        if (response.upload_status && songAlbum !== null) {
            alert("Successfully uploaded song to album");
            window.location.href = "/detail-album?album_id=" + songAlbum;
        } 

        if (response.upload_status) {
            document.getElementById("upload-status-text").style.color = "#3DFF00";
            document.getElementById("upload-status-text").innerHTML = "Upload successful!";
            clearInput();
        } else {
            document.getElementById("upload-status-text").style.color = "#FF0B0B";
            document.getElementById("upload-status-text").innerHTML = response.err_msg;
        }
        document.getElementsByClassName("song-upload-success")[0].style.display = 'block';
        setTimeout(function() {
            document.getElementsByClassName("song-upload-success")[0].style.display = 'none';
        }, 7000);
        document.getElementById("addSongForm").submit.disabled = false;
    }

    window.onload = function() {
        songAlbum = new URLSearchParams(window.location.search).get("album_id");

        if (songAlbum !== null) {
            document.getElementById("upload").innerHTML = "Upload A Song To Album";
        }
    }
    // on form submit, send xhr request to /api/upload
    document.getElementById("addSongForm").onsubmit = function(e) {
        // set button to disabled
        document.getElementById("addSongForm").submit.disabled = true;
        e.preventDefault();
        var formData = new FormData();
        formData.append("songTitle", document.getElementById("songTitle").value);
        formData.append("songArtist", document.getElementById("songArtist").value);
        formData.append("songGenre", document.getElementById("songGenre").value);
        formData.append("songReleaseDate", document.getElementById("songReleaseDate").value);
        formData.append("songAlbum", songAlbum);
        formData.append("image", document.getElementById("image").files[0]);
        formData.append("audio", document.getElementById("audio").files[0]);
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "/api/upload", true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                if(JSON.parse(xhr.responseText)['upload_status'] != false) {
                    clearInput();
                }
                handleResponse(JSON.parse(xhr.responseText));
            }
        }
        xhr.send(formData);
    };

</script>

</html>