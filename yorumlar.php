<?php
session_start();

// Admin giriş kontrolü
if (!isset($_SESSION["giris"])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "kiitapcidayimproje3");
mysqli_set_charset($conn, "utf8");

// ------------------- YORUM SİL -------------------
if (isset($_GET["sil"])) {
    $yorum_id = (int)$_GET["sil"];
    mysqli_query($conn, "DELETE FROM yorumlar WHERE yorum_id = $yorum_id");
    header("Location: yorumlar.php");
    exit();
}

// ------------------- TÜM YORUMLARI ÇEK -------------------
$sonuclar = mysqli_query($conn, "
    SELECT 
        y.yorum_id,
        y.yorum,
        y.tarih,
        u.ad AS urun_adi,
        m.ad_soyad AS musteri_adi,
        y.musteri_id,
        y.urun_id
    FROM yorumlar y
    LEFT JOIN urunler u ON u.urun_id = y.urun_id
    LEFT JOIN musteriler m ON m.musteri_id = y.musteri_id
    ORDER BY y.tarih DESC
");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Müşteri Yorumları</title>
<link rel="stylesheet" href="css/style.css?v=9999">

<style>
/* Tekil yorum kutuları için özel neon tasarım */
.yorum-kutu {
    background: rgba(10,10,10,0.85);
    padding: 18px;
    border-radius: 12px;
    border: 1px solid #FFD84D66;
    margin-bottom: 20px;
    box-shadow: 0 0 18px #FFD84D33;
}
</style>

</head>

<body class="dashboard-body">

<?php include "sidebar.php"; ?>

<div class="main-content">

    <h1 class="welcome">💬 Müşteri Yorumları</h1>

    <?php if (mysqli_num_rows($sonuclar) == 0): ?>

        <p style="color:#ccc;">Henüz hiç yorum bulunamadı.</p>

    <?php else: ?>

        <table class="data-table">
            <tr>
                <th>ID</th>
                <th>Müşteri</th>
                <th>Ürün</th>
                <th>Yorum</th>
                <th>Tarih</th>
                <th>Sil</th>
            </tr>

            <?php while ($y = mysqli_fetch_assoc($sonuclar)): ?>
                <tr>
                    <td><?= $y["yorum_id"] ?></td>

                    <td>
                        <?= htmlspecialchars($y["musteri_adi"]) ?><br>
                        <small style="color:#aaa;">(ID: <?= $y["musteri_id"] ?>)</small>
                    </td>

                    <td><?= htmlspecialchars($y["urun_adi"]) ?></td>

                    <td style="max-width:320px; white-space:pre-wrap;">
                        <?= nl2br(htmlspecialchars($y["yorum"])) ?>
                    </td>

                    <td><?= $y["tarih"] ?></td>

                    <td>
                        <a href="yorumlar.php?sil=<?= $y['yorum_id'] ?>"
                           onclick="return confirm('Bu yorumu silmek istediğine emin misin?')"
                           class="btn-action btn-delete">
                            🗑 Sil
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php endif; ?>

</div>

</body>
</html>
