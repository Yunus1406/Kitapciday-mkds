<?php
session_start();

// Eğer müşteri giriş yapmadıysa login'e gönder
if (!isset($_SESSION["musteri_giris"])) {
    header("Location: musteri_login.php");
    exit();
}

$musteri_id = $_SESSION["musteri_id"];
$musteri_ad = $_SESSION["musteri_ad"];

// Veritabanı
$conn = mysqli_connect("localhost", "root", "", "kiitapcidayimproje3");
mysqli_set_charset($conn, "utf8");


// ---------------- YORUM EKLEME ----------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["yorum_ekle"])) {

    $urun_id = (int)$_POST["urun_id"];
    $yorum   = mysqli_real_escape_string($conn, $_POST["yorum"]);

    if (!empty($yorum)) {
        mysqli_query($conn, "
            INSERT INTO yorumlar (musteri_id, urun_id, yorum)
            VALUES ($musteri_id, $urun_id, '$yorum')
        ");
    }

    header("Location: musteri_panel.php");
    exit();
}


// ---------------- MÜŞTERİNİN SON ALDIĞI ÜRÜN ----------------
$satislar = mysqli_query($conn, "
    SELECT 
        u.urun_id,
        u.ad AS urun_adi,
        s.adet,
        s.tarih
    FROM satislar s
    JOIN urunler u ON u.urun_id = s.urun_id
    WHERE s.musteri_id = $musteri_id
    ORDER BY s.tarih DESC
    LIMIT 1
");

?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Müşteri Paneli</title>
<link rel="stylesheet" href="css/style.css">

<style>
/* ---------------------------------
   🔥 SARI CYBERPUNK TEMA 
--------------------------------- */
.panel-card {
    background: rgba(10,10,10,0.90);
    padding: 25px;
    border-radius: 14px;
    border: 2px solid #FFD84D;
    box-shadow: 0 0 18px #FFD84D55;
    margin-bottom: 30px;
}

.panel-title {
    font-size: 26px;
    color: #FFD84D;
    text-shadow: 0 0 14px #FFD84D;
    margin-bottom: 15px;
}

.urun-kutu {
    background: #111;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #FFD84D55;
    margin-bottom: 18px;
    box-shadow: 0 0 20px #FFD84D22;
}

.urun-kutu h3 {
    color: #FFD84D;
}

.yorum-alan textarea {
    width: 100%;
    height: 70px;
    background: #151515;
    border: 1px solid #FFD84D55;
    color: #fff;
    padding: 10px;
    border-radius: 8px;
}

.yorum-alan textarea:focus {
    box-shadow: 0 0 10px #FFD84Daa;
    outline: none;
}

.yorum-gonder {
    padding: 8px 15px;
    background: #FFD84D;
    color: #000;
    font-weight: bold;
    border: none;
    margin-top: 8px;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 0 12px #FFD84Daa;
}

.yorum-gonder:hover {
    background: #e6c000;
    box-shadow: 0 0 18px #FFD84Dcc;
}

.yorum-listesi {
    margin-top: 15px;
    padding-left: 15px;
    color: #fff;
    border-left: 2px solid #FFD84D88;
}

.yorum-listesi strong {
    color: #FFD84D;
}
</style>

</head>

<body class="dashboard-body" style="margin-left:0;">

<div class="main-content" style="margin-left:0; max-width:700px; margin:auto; padding-top:40px;">

    <div class="panel-card">
        <h1 class="panel-title">Hoş geldin <?= htmlspecialchars($musteri_ad) ?> 👋</h1>

        <p style="color:#fff; font-size:16px;">
            Son satın aldığın kitap aşağıdadır, yorum bırakabilirsin.
        </p>
    </div>


    <div class="panel-card">
        <h2 class="panel-title">📘 Son Aldığın Kitap</h2>

        <?php if (mysqli_num_rows($satislar) == 0): ?>
            <p style="color:#ccc;">Henüz satın alma geçmişin bulunmuyor.</p>
        <?php else: ?>

            <?php 
            $s = mysqli_fetch_assoc($satislar);
            $uid = $s["urun_id"];

            // Bu ürüne yazılmış yorumları çek
            $yorumlar = mysqli_query($conn, "
                SELECT yorum, tarih 
                FROM yorumlar
                WHERE musteri_id = $musteri_id AND urun_id = $uid
                ORDER BY tarih DESC
            ");
            ?>

            <div class="urun-kutu">
                <h3><?= htmlspecialchars($s["urun_adi"]) ?></h3>
                <p style="color:#aaa; font-size:13px;">
                    Satın alınan miktar: <?= $s["adet"] ?>  
                    <br>
                    Tarih: <?= $s["tarih"] ?>
                </p>

                <form method="POST" class="yorum-alan">
                    <input type="hidden" name="urun_id" value="<?= $uid ?>">
                    <textarea name="yorum" placeholder="Bu kitap hakkında yorum yaz..."></textarea>
                    <button class="yorum-gonder" name="yorum_ekle">Gönder</button>
                </form>

                <!-- Yorumlar -->
                <?php if (mysqli_num_rows($yorumlar) > 0): ?>
                <div class="yorum-listesi">
                    <strong>Yorumların:</strong><br><br>

                    <?php while ($y = mysqli_fetch_assoc($yorumlar)): ?>
                        <div style="margin-bottom:10px;">
                            <span><?= nl2br(htmlspecialchars($y["yorum"])) ?></span><br>
                            <small style="color:#888;"><?= $y["tarih"] ?></small>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

    <a href="musteri_logout.php"
       style="display:block; margin-top:25px; text-align:center; color:#FFD84D; text-decoration:none; font-size:18px;">
       ⬅ Çıkış Yap
    </a>

</div>

</body>
</html>
