<?php
header("Content-Type: application/json");
$conn = mysqli_connect("localhost","root","","kiitapcidayimproje3");
mysqli_set_charset($conn,"utf8");

// ----------------------------------------------------
// 🔥 AYLIK SATIŞ (okunabilir format: 2025 – 11. Ay)
// ----------------------------------------------------
$ay = mysqli_query($conn,"
    SELECT DATE_FORMAT(tarih,'%Y-%m') AS ay, 
           DATE_FORMAT(tarih,'%Y – %m. Ay') AS ay_label,
           SUM(adet) AS toplam
    FROM satislar 
    GROUP BY 1,2 
    ORDER BY 1 ASC
");

$aylar=[]; 
$aylarLabel=[];
$adetler=[];

while($r=mysqli_fetch_assoc($ay)){ 
    $aylar[]      = $r["ay"];          // Gerçek değer
    $aylarLabel[] = $r["ay_label"];    // Gösterilen format
    $adetler[]    = $r["toplam"]; 
}


// ----------------------------------------------------
// 🔥 GÜNLÜK SATIŞ (format: 23 Kasım 2025)
// ----------------------------------------------------
$gun = mysqli_query($conn,"
    SELECT DATE(tarih) AS gun,
           DATE_FORMAT(tarih,'%d %M %Y') AS gun_label,
           SUM(adet) AS toplam
    FROM satislar 
    GROUP BY 1,2
    ORDER BY 1 DESC 
    LIMIT 7
");

$gunler=[]; 
$gunlerLabel=[];
$gunluk=[];

while($r=mysqli_fetch_assoc($gun)){ 
    $gunler[]      = $r["gun"];
    $gunlerLabel[] = $r["gun_label"];
    $gunluk[]      = $r["toplam"]; 
}

$gunler       = array_reverse($gunler);
$gunlerLabel  = array_reverse($gunlerLabel);
$gunluk       = array_reverse($gunluk);


// ----------------------------------------------------
// 🔥 EN ÇOK SATAN ÜRÜNLER
// ----------------------------------------------------
$urun = mysqli_query($conn,"
    SELECT u.ad, SUM(s.adet) AS toplam
    FROM satislar s
    LEFT JOIN urunler u ON u.urun_id=s.urun_id
    GROUP BY s.urun_id 
    ORDER BY toplam DESC 
    LIMIT 5
");

$urunAd=[]; 
$urunSat=[];

while($r=mysqli_fetch_assoc($urun)){ 
    $urunAd[]  = $r["ad"]; 
    $urunSat[] = $r["toplam"]; 
}


// ----------------------------------------------------
// 🔥 HAFTALIK SATIŞ (format: 2025 – 46. Hafta)
// ----------------------------------------------------
$hafta = mysqli_query($conn,"
    SELECT YEARWEEK(tarih,1) AS hafta,
           CONCAT(YEAR(tarih),' – ',WEEK(tarih,1),'. Hafta') AS hafta_label,
           SUM(adet) AS toplam
    FROM satislar 
    GROUP BY hafta_label, hafta
    ORDER BY hafta DESC 
    LIMIT 6
");

$haftalar=[]; 
$haftalarLabel=[];
$haftalik=[];

while($r=mysqli_fetch_assoc($hafta)){ 
    $haftalar[]      = $r["hafta"];
    $haftalarLabel[] = $r["hafta_label"];
    $haftalik[]      = $r["toplam"]; 
}

$haftalar      = array_reverse($haftalar);
$haftalarLabel = array_reverse($haftalarLabel);
$haftalik      = array_reverse($haftalik);


// ----------------------------------------------------
// 🔥 EN ÇOK ÜRÜN ALAN MÜŞTERİLER
// ----------------------------------------------------
$musteri = mysqli_query($conn,"
    SELECT m.ad_soyad, SUM(s.adet) AS toplam
    FROM satislar s
    LEFT JOIN musteriler m ON m.musteri_id=s.musteri_id
    GROUP BY s.musteri_id 
    ORDER BY toplam DESC 
    LIMIT 5
");

$mAd=[]; 
$mToplam=[];

while($r=mysqli_fetch_assoc($musteri)){ 
    $mAd[]     = $r["ad_soyad"]; 
    $mToplam[] = $r["toplam"]; 
}


// ----------------------------------------------------
// 🔥 JSON ÇIKTI — Chart.js ile birebir uyumlu
// ----------------------------------------------------
echo json_encode([

    // **AYLIK**
    "aylar"         => $aylar,
    "aylarLabel"    => $aylarLabel,
    "adetler"       => $adetler,

    // **GÜNLÜK**
    "gunler"        => $gunler,
    "gunlerLabel"   => $gunlerLabel,
    "gunlukAdet"    => $gunluk,

    // **ÜRÜNLER**
    "urunIsimleri"  => $urunAd,
    "urunSatislari" => $urunSat,

    // **HAFTALIK**
    "haftalar"      => $haftalar,
    "haftalarLabel" => $haftalarLabel,
    "haftalikAdet"  => $haftalik,

    // **MÜŞTERİLER**
    "musteriEtiket" => $mAd,
    "musteriToplam" => $mToplam

]);
?>
