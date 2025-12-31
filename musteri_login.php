<?php
session_start();

// Veritabanı bağlantısı
$conn = mysqli_connect("localhost", "root", "", "kiitapcidayimproje3");
mysqli_set_charset($conn, "utf8");

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $musteriID = (int)$_POST["musteri_id"];

    // Müşteri var mı kontrol et
    $sorgu = mysqli_query($conn, "
        SELECT musteri_id, ad_soyad 
        FROM musteriler 
        WHERE musteri_id = $musteriID
        LIMIT 1
    ");

    if (mysqli_num_rows($sorgu) > 0) {

        $veri = mysqli_fetch_assoc($sorgu);

        // Müşteri girişini aç
        $_SESSION["musteri_giris"] = true;
        $_SESSION["musteri_id"]    = $veri["musteri_id"];
        $_SESSION["musteri_ad"]    = $veri["ad_soyad"];

        // Panel sayfasına yönlendir
        header("Location: musteri_panel.php");
        exit;

    } else {
        $hata = "Bu ID'ye ait müşteri bulunamadı!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Müşteri Girişi</title>
    <link rel="stylesheet" href="css/style.css">

<!-- ✨ SARİ-SİYAH PREMIUM TASARIM ✨ -->
<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: url('images/loginbg.jpg') no-repeat center center/cover;
}

/* KART */
.login-card {
    width: 380px;
    margin: 0 auto;
    margin-top: 140px;
    padding: 35px;
    background: rgba(0,0,0,0.78);
    border-radius: 14px;
    border: 2px solid #FFC300;
    box-shadow: 0 0 28px #FFC30066;
    backdrop-filter: blur(6px);
    text-align: center;
}

/* BAŞLIK */
.logo {
    font-size: 28px;
    font-weight: bold;
    color: #FFC300;
    text-shadow: 0 0 14px #FFC300aa;
    margin-bottom: 20px;
}

/* INPUT */
.login-card input {
    width: 90%;
    padding: 12px;
    margin-bottom: 12px;
    background: #111;
    border: 1px solid #555;
    border-radius: 8px;
    color: white;
    font-size: 15px;
}

/* BUTON */
.login-card button {
    width: 90%;
    padding: 12px;
    background: #FFC300;
    border: none;
    color: #000;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.25s;
}

.login-card button:hover {
    background: #e3b000;
    box-shadow: 0 0 14px #FFC300aa;
}

/* HATA */
.error {
    color: #ff4d4d;
    font-weight: bold;
    margin-top: 12px;
}

/* GERİ DÖN */
.login-card a {
    display: block;
    margin-top: 18px;
    color: #FFC300;
    text-decoration: none;
    font-size: 15px;
}

.login-card a:hover {
    text-decoration: underline;
}

</style>
</head>

<body>

    <div class="login-card">

        <h1 class="logo">Müşteri Girişi</h1>

        <form method="POST" class="login-form">

            <input type="number" name="musteri_id" placeholder="Müşteri ID" required>

            <button type="submit">Giriş Yap</button>
        </form>

        <?php if ($hata != "") { ?>
            <p class="error"><?= $hata ?></p>
        <?php } ?>

        <a href="login.php">⬅ Admin girişine dön</a>

    </div>

</body>
</html>
