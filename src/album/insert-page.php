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
    <link rel="stylesheet" href="../css/template/header.css">
    <link rel="stylesheet" href="../css/template/navbar.css">
    <link rel="stylesheet" href="../css/template/dashboard.css">
    <link rel="stylesheet" href="../css/album/insert-page.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Album - Kringetify</title>
    <script src="album/scripts/insert-page.js" defer></script>
</head>

<body class="main-pages">
    <div class="page-display">
        <?php
        require __DIR__ . '/../html_template/header.php';
        require __DIR__ . '/../html_template/navbar.php';
        echo_header();
        echo_navbar();
        ?>
        <div class="dashboard">
            <div class="flexbox-container">
                <h2>
                    Insert An Album
                </h2>
                <form id="insert-album-form">
                    <div class="flexbox-container">
                        Insert ablum title:
                        <input type="text" name="album-title" id="album-title" placeholder="Enter album title">
                        Insert ablum artist:
                        <input type="text" name="album-artist" id="album-artist" placeholder="Enter album artist">
                        Insert ablum genre:
                        <input type="text" name="album-genre" id="album-genre" placeholder="Enter album genre">
                        Insert ablum release date:
                        <input type="date" name="album-release-date" id="album-release-date" placeholder="Enter album release date">
                        Select album cover:
                        <label class="custom-file-upload">
                            <input type="file" name="album-cover" accept="image/*" id="album-cover">
                            <p id="file-upload-text">Upload An Image</p>
                        </label>
                        <input type="submit" value="Insert" name="submit">
                    </div>
                </form>
                <div class="flexbox-container insert-album-status">
                    <div id="insert-status">
                        <p id="insert-status-text">Placeholder</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>