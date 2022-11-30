<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/template/header.css">
    <link rel="stylesheet" href="../css/template/navbar.css">
    <link rel="stylesheet" href="../css/album/album-list.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Albums - Kringetify</title>
    <script src="album/scripts/album-list-page.js" defer></script>
</head>

<body class="main-pages">
    <div class="page-display">
        <?php
        include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/header.php';
        include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/navbar.php';
        echo_header();
        echo_navbar();
        ?>
        <div class="dashboard">
            <h2>Popular Albums</h2>
            <div class='col'>
                <div class='row'></div>
                <div class='row'></div>
            </div>
            <div class="pagination">
            </div>
        </div>
    </div>
</body>

</html>