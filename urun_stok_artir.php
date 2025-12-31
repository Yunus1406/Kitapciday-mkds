<?php
session_start();
if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

if (!isset($_GET["id"])) {
    header("Location: urunler.php");
    exit();
}

$id = (int)$_GET["id"];

// Ürünü çek
$urun = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM urunler WHERE urun_id = $id"));
if (!$urun) {
    header("Location: urunler.php");
    exit();
}

// 1) Stoku artır
mysqli_query($conn, "UPDATE urunler SET stok = stok + 10 WHERE urun_id = $id");

// 2) Kritik seviyeyi geçerse bekleyen siparişleri iptal et
if ($urun["stok"] + 10 >= $urun["kritik_stok"]) {
    mysqli_query($conn, "
        DELETE FROM siparisler 
        WHERE urun_id = $id AND durum = 'Beklemede'
    ");
}

header("Location: urunler.php");
exit();
?>
