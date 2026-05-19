<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "bmw_katalogas";

$cnn = mysqli_connect($host, $user, $pass, $db);
if(!$cnn){
    die("DB klaida: " . mysqli_connect_error());
}

mysqli_set_charset($cnn, "utf8mb4");
?>
