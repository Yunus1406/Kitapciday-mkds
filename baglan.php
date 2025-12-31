<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "kiitapcidayimproje3";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("MySQL Bağlantı Hatası: " . mysqli_connect_error());
}

// Türkçe karakter sorunu olmasın
mysqli_set_charset($conn, "utf8");
?>
