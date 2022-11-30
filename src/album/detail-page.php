<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/template/header.css">
    <link rel="stylesheet" href="../css/template/navbar.css">
    <link rel="stylesheet" href="../css/album/detail-page.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Song Album - Kringetify</title>
    <script src="album/scripts/detail-page.js" defer></script>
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
            <div class="album-container">
                <label class="cover-container">
                    <input type="file" disabled="true" name="cover-edit" accept="image/*" id="cover-edit">
                    <img id="cover" src="" alt="album cover" >
                </label>
                <div class="detail-container">
                    Album
                    <div id="title"></div>
                    <div class="album-information-container">
                        <label class="album-information" id="artist"></label> ●
                        <label class="album-information" id="year-release-date"></label> 
                        <input type="date" name="edit-release-date" id="edit-release-date"> ●
                        <label class="album-information" id="song-count"></label>
                        <label class="album-information" id="duration"></label>
                    </div>
                    <div class="admin-button-container" id="edit-button">
                        <button id="edit" class="admin-button" type="button"></button>
                        <button id="save" type="button">Save</button>
                        <button id="cancel" type="button">Cancel</button>
                    </div>
                </div>
                <button id="delete" class="admin-button" type="button"></button>
            </div>
                <div class="songlist-container-box">
                    <div class="admin-button-container">
                        <button id="insert-song" class="admin-button" type="button">Insert Song</button>
                    </div>
                            <?php
                                include_once ($_SERVER['DOCUMENT_ROOT']) . '/html_template/song_album.php';
                                include_once ($_SERVER['DOCUMENT_ROOT']) . '/database/database.php';

                                $album_id = $_GET['album_id'];

                                function secondToTime($second) {
                                    $time = "";
                                    if ($second/3600 > 1) {
                                        $time .= strval(intval($second/3600)) . " hour ";
                                        $second = $second%3600;
                                    }
                                    if ($second/60 > 1) {
                                        $time .= strval(intval($second/60)) . " minutes ";
                                        $second = $second%60;
                                    }
                                    $time .= strval($second) . " seconds";
                                    return $time;
                                }
                            
                                $stmt = $conn->prepare("SELECT song_id, Judul, Penyanyi, Duration FROM song WHERE album_id = ? ORDER BY Judul");
                                $stmt->bind_param("i", $album_id);
                                $stmt->execute();
                                $result = $stmt->get_result();
                        
                                $songs = $result->fetch_all(MYSQLI_ASSOC);
                                $counter = 0;

                                if ($result->num_rows == 0) {
                                    $html = <<<"EOT"
                                        <p id='no-song'>No song available</p>
                                    EOT;
                                    echo $html;
                                } else {
                                    $html = <<<"EOT"
                                            <table id='song-list-detail'>
                                            <tr>
                                                <th id='tabel-number'>#</th>
                                                <th id='table-title'>TITLE</th>
                                                <th>DURATION</th>
                                                <th id='delete-song'></th>
                                            </tr>                                            
                                    EOT;
                                    echo $html;
                                    for ($i = 0; $i < count($songs); $i++) {
                                        $counter++;
                                        $title = $songs[$i]['Judul'];
                                        $penyanyi = $songs[$i]['Penyanyi'];
                                        $duration = secondToTime($songs[$i]['Duration']);
                                        $song_id = $songs[$i]['song_id'];
                                        while ($i <= count($songs) && $title === $songs[$i+1]['Judul']) {
                                            $i++;
                                            if (!empty($songs[$i]['Penyanyi'])) {
                                                $penyanyi .= ", " . $songs[$i]['Penyanyi'];
                                            }
                                        }
                                        echo_sa($counter, $title, $penyanyi, $duration, $song_id);
                                    }   
                                    echo "</table>";
                                }
                            ?>
                        </tr>
                    </table>
                </div>
                <div>
                    <label id="release-date"></label>
                </div>
            </div>
        </div>
    </div>
</body>

</html>