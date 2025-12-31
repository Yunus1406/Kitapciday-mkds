<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

$baglanti = new mysqli("localhost", "root", "", "kiitapcidayimproje3");
$baglanti->set_charset("utf8");

if ($baglanti->connect_error) {
    die("Bağlantı hatası: " . $baglanti->connect_error);
}

if (isset($_POST['siparis_id'])) {
    $id = (int)$_POST['siparis_id'];

    $baglanti->query("
        UPDATE siparisler 
        SET durum = 'İptal'
        WHERE siparis_id = $id
    ");
}

header("Location: siparisler.php");
exit();
?>
