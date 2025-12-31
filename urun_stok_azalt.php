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

$yeniStok = $urun["stok"] - 10;
if ($yeniStok < 0) $yeniStok = 0;

// 1) Stoku azalt
mysqli_query($conn, "UPDATE urunler SET stok = $yeniStok WHERE urun_id = $id");

// 2) Stok kritik altına düştüyse → otomatik sipariş dashboard.php tarafından yaratılacak
// Bu yüzden burada ekstra bir şey yapmamız gerekmez.

header("Location: urunler.php");
exit();
?>
