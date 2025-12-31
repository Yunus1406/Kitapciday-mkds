<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

if (!isset($_GET['id']) || !isset($_GET['islem'])) {
    header("Location: urunler.php");
    exit();
}

$id    = (int) $_GET['id'];
$islem = $_GET['islem'];

// Ürünün mevcut stok değerini al
$sorgu = mysqli_query($conn, "SELECT stok FROM urunler WHERE urun_id = $id");
$urun  = mysqli_fetch_assoc($sorgu);

if (!$urun) {
    header("Location: urunler.php");
    exit();
}

$stok = (int)$urun['stok'];

if ($islem === 'arti10') {
    $stok += 10;
} elseif ($islem === 'eksi10') {
    $stok -= 10;
    if ($stok < 0) $stok = 0;
}

// Stoku güncelle
mysqli_query($conn, "UPDATE urunler SET stok = $stok WHERE urun_id = $id");

// Tekrar ürün listesine dön
header("Location: urunler.php");
exit();
