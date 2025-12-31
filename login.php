<?php
session_start();

$dogruKullanici = "Mervan";
$dogruSifre = "123456";

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ADMIN GİRİŞİ
    if (isset($_POST["admin_giris"])) {
        $kullanici = $_POST["kullanici"];
        $sifre = $_POST["sifre"];

        if ($kullanici === $dogruKullanici && $sifre === $dogruSifre) {
            $_SESSION["giris"] = true;
            $_SESSION["kullanici"] = $kullanici;
            header("Location: dashboard.php");
            exit;
        } else {
            $hata = "Admin kullanıcı adı veya şifre hatalı!";
        }
    }

    // MÜŞTERİ GİRİŞİ
    if (isset($_POST["musteri_giris"])) {
        include("baglan.php");

        $ad_soyad = trim($_POST["ad_soyad"]);
        $musteri_id = intval($_POST["musteri_id"]);

        $sorgu = mysqli_query($conn,
            "SELECT * FROM musteriler 
             WHERE musteri_id = $musteri_id 
             AND ad_soyad = '$ad_soyad'
             LIMIT 1"
        );

        if (mysqli_num_rows($sorgu) > 0) {

            $_SESSION["musteri_giris"] = true;
            $_SESSION["musteri_id"] = $musteri_id;
            $_SESSION["musteri_ad"] = $ad_soyad;

            header("Location: musteri_panel.php");
            exit;
        } else {
            $hata = "Müşteri bulunamadı! Bilgileri kontrol edin.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Giriş Yap</title>
<link rel="stylesheet" href="css/style.css">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;

    background: linear-gradient(135deg, #000000 0%, #0d0d0d 40%, #1a1a1a 100%),
                url('images/loginbg.jpg') no-repeat center center/cover;

    background-blend-mode: overlay;
}

.login-wrapper {
    width: 100%;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    width: 380px;
    background: rgba(0,0,0,0.82);
    padding: 35px;
    border-radius: 14px;
    border: 2px solid #FFC300;
    box-shadow: 0 0 25px #FFC30055;
    backdrop-filter: blur(6px);
    text-align: center;
}

.logo-title {
    font-size: 30px;
    font-weight: bold;
    color: #FFC300;
    text-shadow: 0 0 18px #FFC300aa;
    margin-bottom: 25px;
}

.login-card input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #111;
    color: #fff;
    font-size: 15px;
}

.login-card button {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    border-radius: 8px;
    border: none;
    background: #FFC300;
    font-weight: bold;
    color: #000;
    cursor: pointer;
    transition: 0.25s;
}

.login-card button:hover {
    background: #e3b000;
    box-shadow: 0 0 15px #FFC300aa;
}

.hr-text {
    margin: 22px 0;
    color: #777;
    font-size: 12px;
    text-transform: uppercase;
}

.error {
    color: #ff5252;
    margin-top: 10px;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">

        <div class="logo-title">KİTAPÇIDAYIM</div>

        <!-- ADMIN GİRİŞ -->
        <form method="POST">
            <input type="text" name="kullanici" placeholder="Admin Kullanıcı Adı">
            <input type="password" name="sifre" placeholder="Admin Şifre">
            <button name="admin_giris">🔐 Admin Girişi</button>
        </form>

        <div class="hr-text">— MÜŞTERİ —</div>

        <!-- MÜŞTERİ GİRİŞİ (Ad + ID) -->
        <form method="POST">
            <input type="text" name="ad_soyad" placeholder="Ad Soyad (örn: Ahmet Yılmaz)" required>
            <input type="number" name="musteri_id" placeholder="Müşteri ID (örn: 15)" required>
            <button name="musteri_giris">🧍‍♂️ Müşteri Girişi</button>
        </form>

        <?php if ($hata != "") { ?>
            <p class="error"><?= $hata ?></p>
        <?php } ?>

    </div>
</div>

</body>
</html>
