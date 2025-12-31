<?php
session_start();
include("baglan.php");

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

$urun_id     = $_POST["urun_id"];
$musteri_id  = $_POST["musteri_id"];
$adet        = $_POST["adet"];

// Ürünün stok bilgisini çek
$sorgu = mysqli_query($conn, "SELECT stok FROM urunler WHERE urun_id = $urun_id");
$urun = mysqli_fetch_assoc($sorgu);

if ($urun["stok"] < $adet) {
    echo "<script>alert('Yeterli stok yok!'); window.location='satis_ekle.php';</script>";
    exit();
}

// satış ekle
mysqli_query($conn, "
    INSERT INTO satislar (urun_id, musteri_id, adet, tarih)
    VALUES ($urun_id, $musteri_id, $adet, NOW())
");

// stok düş
mysqli_query($conn, "
    UPDATE urunler SET stok = stok - $adet WHERE urun_id = $urun_id
");

echo "<script>alert('Satış başarıyla kaydedildi!'); window.location='satislar.php';</script>";
?>
