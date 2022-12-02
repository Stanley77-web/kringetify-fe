<?php
function echo_navbar()
{
    if ($_SESSION['logged_in'] == false) {
        $html = <<<"EOT"
        <nav class=navbar>
            <div class="navbar-logo">
                <img class="logo-img" src="../img/kringetify_logo_white.png" alt="Logo">
            </div>
            <div class="navbar-links">
            <ul>
                <li><a href="../">Home</a></li>
                <li><a href="../search">Search</a></li>
                <li><a href="../albums">Albums</a></li>
                <li><a href="../login">Login</a></li>
            </ul>
            </div>
        </nav>
        EOT;
    } else if ($_SESSION['hasAdminPrivilleges'] === true) {
        $html = <<<"EOT"
        <nav class=navbar>
            <div class="navbar-logo">
                <img class="logo-img" src="../img/kringetify_logo_white.png" alt="Logo">
            </div>
            <div class="navbar-links">
            <ul>
                <li><a href="../">Home</a></li>
                <li><a href="../search">Search</a></li>
                <li><a href="../albums">Albums</a></li>
                <li><a href="../upload-song">Upload Song</a></li>
                <li><a href="../insert-album">Insert Album</a></li>
                <li><a href="../user/list">User List</a></li>
                <li><a href="../logout">Logout</a></li>
            </ul>
            </div>
        </nav>
        EOT;
    } else {
        $html = <<<"EOT"
        <nav class=navbar>
            <div class="navbar-logo">
                <img class="logo-img" src="../img/kringetify_logo_white.png" alt="Logo">
            </div>
            <div class="navbar-links">
            <ul>
                <li><a href="../">Home</a></li>
                <li><a href="../search">Search</a></li>
                <li><a href="../albums">Albums</a></li>
                <li><a href="../premium">Premium Artist</a></li>
                <li><a href="../song-premium">Premium Song</a></li>
                <li><a href="../logout">Logout</a></li>
            </ul>
            </div>
        </nav>
        EOT;
    }
    echo $html;
}
