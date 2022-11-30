<?php
session_start();
function echo_header()
{
    $html = <<<"EOT"
        <header class=header-bar>
            <div class="middle-bar">
            </div>
            <div class="header-username">
            <img id="user-img" src="../img/user_logo.png" alt="User">
            <p id="username-display">
        EOT;
    echo $html;
    if (isset($_SESSION['username'])) {
        echo $_SESSION['username'];
    } else {
        echo "Guest";
    }
    $html = <<<"EOT"
            </p>
            </div>
            <div class="header-padding">
            </div>
        </header>
        EOT;
    echo $html;
}
