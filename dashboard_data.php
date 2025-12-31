<?php
session_start();

// Kullanıcı girişi kontrol
if (!isset($_SESSION["kullanici"])) {
    echo json_encode(["error" => "auth"]);
    exit();
}

// DB bağlantı
$conn = mysqli_connect("localhost", "root", "", "kiitapcidayimproje3");
mysqli_set_charset($conn, "utf8");

if (mysqli_connect_errno()) {
    echo json_encode(["error" => "db"]);
    exit();
}

/* --------------------------------------
   📦 Bekleyen sipariş
-------------------------------------- */
$bekleyen = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS s FROM siparisler WHERE durum='Beklemede'"
))["s"];

/* --------------------------------------
   ⚠ Kritik stok
-------------------------------------- */
$kritik = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS s FROM urunler WHERE stok < kritik_stok"
))["s"];

/* --------------------------------------
   📈 Bugünkü satış
-------------------------------------- */
$bugun = date("Y-m-d");
$bugunSatis = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(adet) AS toplam FROM satislar WHERE DATE(tarih)='$bugun'"
))["toplam"] ?? 0;

/* --------------------------------------
   📘 Ürün sayısı
-------------------------------------- */
$urunSayisi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS s FROM urunler"
))["s"];

/* --------------------------------------
   📊 Aylık satış
-------------------------------------- */
$aySorgu = mysqli_query($conn,"
    SELECT DATE_FORMAT(tarih,'%Y-%m') AS ay, SUM(adet) AS toplam
    FROM satislar GROUP BY 1 ORDER BY 1 ASC
");

$aylar = [];
$adetler = [];

while ($r = mysqli_fetch_assoc($aySorgu)) {
    $aylar[] = $r["ay"];
    $adetler[] = $r["toplam"];
}

/* --------------------------------------
   📆 Günlük satış (7 gün)
-------------------------------------- */
$gunSorgu = mysqli_query($conn,"
    SELECT DATE(tarih) AS gun, SUM(adet) AS toplam
    FROM satislar GROUP BY 1 ORDER BY 1 DESC LIMIT 7
");

$gunler = [];
$gunlukAdet = [];

while ($r = mysqli_fetch_assoc($gunSorgu)) {
    $gunler[] = $r["gun"];
    $gunlukAdet[] = $r["toplam"];
}

$gunler = array_reverse($gunler);
$gunlukAdet = array_reverse($gunlukAdet);

/* --------------------------------------
   🔥 En çok satan ürünler
-------------------------------------- */
$ecSorgu = mysqli_query($conn,"
    SELECT u.ad, SUM(s.adet) AS toplam
    FROM satislar s
    LEFT JOIN urunler u ON u.urun_id=s.urun_id
    GROUP BY s.urun_id ORDER BY toplam DESC LIMIT 5
");

$urunIsim = [];
$urunSatis = [];

while ($r = mysqli_fetch_assoc($ecSorgu)) {
    $urunIsim[] = $r["ad"];
    $urunSatis[] = $r["toplam"];
}

/* --------------------------------------
   🧍 En çok alış yapan müşteriler
-------------------------------------- */
$musSorgu = mysqli_query($conn,"
    SELECT m.ad_soyad, m.musteri_id, SUM(s.adet) AS toplam
    FROM satislar s
    LEFT JOIN musteriler m ON m.musteri_id=s.musteri_id
    GROUP BY s.musteri_id ORDER BY toplam DESC LIMIT 5
");

$musteriEtiket = [];
$musteriToplam = [];

while ($r = mysqli_fetch_assoc($musSorgu)) {
    $musteriEtiket[] = $r["ad_soyad"] . " (ID: ".$r["musteri_id"].")";
    $musteriToplam[] = $r["toplam"];
}

/* --------------------------------------
   📦 JSON çıkış
-------------------------------------- */
echo json_encode([
    "bekleyen" => $bekleyen,
    "kritik" => $kritik,
    "bugunSatis" => $bugunSatis,
    "urunSayisi" => $urunSayisi,

    "aylar" => $aylar,
    "aylikDeger" => $adetler,

    "gunler" => $gunler,
    "gunlukDeger" => $gunlukAdet,

    "urunIsim" => $urunIsim,
    "urunSatis" => $urunSatis,

    "musteriEtiket" => $musteriEtiket,
    "musteriToplam" => $musteriToplam
], JSON_UNESCAPED_UNICODE);
?>
