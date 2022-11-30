<?php
session_start();

session_destroy();
session_start();
$_SESSION["date"] = date("Y-m-d");
$_SESSION["quota"] = 3;
$_SESSION["songs"] = array();

header("location: /login");
exit;
