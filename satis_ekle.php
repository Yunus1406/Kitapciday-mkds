<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

/* ÜRÜNLER */
$urunler = mysqli_query($conn, "SELECT urun_id, ad, stok FROM urunler ORDER BY ad ASC");

/* MÜŞTERİLER */
$musteriler = mysqli_query($conn, "SELECT musteri_id, ad_soyad, puan FROM musteriler ORDER BY ad_soyad ASC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Yeni Satış Ekle</title>
<link rel="stylesheet" href="css/style.css?v=9999">

<style>
/* ---------------- YENİ SATIŞ FORM TASARIMI ---------------- */

.sale-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.sale-card {
    width: 600px;
    background: rgba(10, 10, 10, 0.85);
    padding: 30px;
    border-radius: 14px;
    border: 2px solid #FFD84D;
    box-shadow: 0 0 25px #FFD84D55;
}

.sale-title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    color: #FFD84D;
    margin-bottom: 25px;
    text-shadow: 0 0 12px #FFD84D;
}

.sale-form label {
    color: #FFD84D;
    font-weight: 600;
    margin-top: 12px;
    display: block;
}

.sale-form select,
.sale-form input {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border-radius: 8px;
    border: 1px solid #FFD84D55;
    background: #1a1a1a;
    color: #fff;
    font-size: 15px;
    box-shadow: 0 0 12px #000;
}

.sale-form select:focus,
.sale-form input:focus {
    border-color: #FFD84D;
    box-shadow: 0 0 15px #FFD84Daa;
    outline: none;
}

.sale-submit {
    width: 100%;
    padding: 14px;
    background: #FFC300;
    color: #000;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 20px;
    box-shadow: 0 0 15px #FFD84Daa;
    transition: 0.2s;
}

.sale-submit:hover {
    background: #d8a800;
    box-shadow: 0 0 25px #FFD84Dcc;
}
</style>

</head>

<body class="dashboard-body">

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1 class="welcome">🛒 Yeni Satış Ekle</h1>

    <div class="sale-wrapper">
        <div class="sale-card">

            <h2 class="sale-title">📦 Satış Bilgileri</h2>

            <form method="POST" action="satis_kaydet.php" class="sale-form">

                <!-- Ürün -->
                <label>📘 Ürün Seç</label>
                <select name="urun_id" required>
                    <option value="">-- Seçiniz --</option>
                    <?php while ($u = mysqli_fetch_assoc($urunler)) { ?>
                        <option value="<?= $u["urun_id"] ?>">
                            <?= $u["ad"] ?> — (Stok: <?= $u["stok"] ?>)
                        </option>
                    <?php } ?>
                </select>

                <!-- Müşteri -->
                <label>🧑‍🤝‍🧑 Müşteri Seç</label>
                <select name="musteri_id" required>
                    <option value="">-- Seçiniz --</option>
                    <?php while ($m = mysqli_fetch_assoc($musteriler)) { ?>
                        <option value="<?= $m["musteri_id"] ?>">
                            <?= $m["ad_soyad"] ?> — (Puan: <?= $m["puan"] ?>)
                        </option>
                    <?php } ?>
                </select>

                <!-- Adet -->
                <label>🔢 Adet</label>
                <input type="number" name="adet" min="1" required>

                <!-- Kaydet -->
                <button class="sale-submit">💾 Satışı Kaydet</button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
