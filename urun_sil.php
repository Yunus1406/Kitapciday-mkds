<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

// ID yoksa listeye döner
if (!isset($_GET["id"])) {
    header("Location: urunler.php");
    exit();
}

$urun_id = intval($_GET["id"]);

// 1) Ürünün beklemede siparişi var mı?
$kontrol = mysqli_query($conn, "
    SELECT COUNT(*) AS adet 
    FROM siparisler 
    WHERE urun_id = $urun_id AND durum = 'Beklemede'
");

$row = mysqli_fetch_assoc($kontrol);

if ($row["adet"] > 0) {
    // BEKLEMEDE sipariş var → ürün silinemez!
    header("Location: urunler.php?hata=beklemede_siparis_var");
    exit();
}

// 2) Ürün normal şekilde silinir
mysqli_query($conn, "DELETE FROM urunler WHERE urun_id = $urun_id");

header("Location: urunler.php?durum=silindi");
exit();

?>
