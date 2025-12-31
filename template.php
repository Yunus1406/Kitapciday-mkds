<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

if (!isset($sayfa_baslik)) $sayfa_baslik = "Sayfa";
if (!isset($icerik))       $icerik = "";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= $sayfa_baslik ?></title>
    <link rel="stylesheet" href="css/style.css?v=9999">
</head>

<body class="dashboard-body">

    <!-- ⭐ SARI-SİYAH YENİ TEMA SIDEBAR ⭐ -->
    <div class="sidebar" style="
        background:#000;
        border-right:2px solid #FFD84D;
        box-shadow:0 0 25px #FFD84D55;
    ">
        <h2 class="sidebar-title" style="color:#FFD84D; text-shadow:0 0 12px #FFD84D;">
            KİTAPÇIDAYIM
        </h2>

        <ul class="menu">
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="satislar.php">📚 Satışlar</a></li>
            <li><a href="stoklar.php">📦 Stoklar</a></li>
            <li><a href="musteriler.php">👥 Müşteriler</a></li>
            <li><a href="urunler.php">📘 Ürünler</a></li>
            <li><a href="yayinevleri.php">🏢 Yayınevleri</a></li>

            <li><a href="logout.php" class="logout-btn"
                style="background:#ff3333; box-shadow:0 0 12px #ff333388;">
                🚪 Çıkış Yap
            </a></li>
        </ul>
    </div>

    <!-- ⭐ ANA İÇERİK ⭐ -->
    <div class="main-content">
        <h1 class="welcome" style="color:#FFD84D; text-shadow:0 0 12px #FFD84D;">
            <?= $sayfa_baslik ?>
        </h1>

        <?= $icerik ?>
    </div>

</body>
</html>
