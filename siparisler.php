<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

// Veritabanı bağlantısı
$baglanti = new mysqli("localhost", "root", "", "kiitapcidayimproje3");
$baglanti->set_charset("utf8");

if ($baglanti->connect_error) {
    die("Bağlantı hatası: " . $baglanti->connect_error);
}

/* 📦 Siparişleri ürün adıyla çek */
$sorgu = "
SELECT 
    s.siparis_id,
    u.ad AS urun_adi,
    s.miktar,
    s.tarih,
    s.durum
FROM 
    siparisler s
JOIN 
    urunler u ON s.urun_id = u.urun_id
ORDER BY 
    s.tarih DESC
";

$siparisler = $baglanti->query($sorgu);

// aktif menü algılat
$aktif = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Yönetimi</title>
    <link rel="stylesheet" href="css/style.css?v=999">
</head>

<body class="dashboard-body">

<?php include "sidebar.php"; ?>

<div class="main-content">
    
    <h1 class="welcome">📦 Sipariş Yönetimi</h1>

    <table class="data-table">
        <tr>
            <th>Sipariş ID</th>
            <th>Ürün Adı</th>
            <th>Miktar</th>
            <th>Tarih</th>
            <th>Durum</th>
            <th>İşlem</th>
        </tr>

        <?php while ($row = $siparisler->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["siparis_id"] ?></td>
                <td><?= htmlspecialchars($row["urun_adi"]) ?></td>
                <td><?= $row["miktar"] ?></td>
                <td><?= $row["tarih"] ?></td>

                <td>
                    <?php 
                        $durum = $row["durum"];

                        if ($durum == "Hazırlanıyor") {
                            echo "<span class='badge badge-kritik'>🟡 Hazırlanıyor</span>";
                        }
                        elseif ($durum == "Beklemede") {
                            echo "<span class='badge badge-tukendi'>⚪ Beklemede</span>";
                        }
                        elseif ($durum == "Tamamlandı") {
                            echo "<span class='badge badge-yeterli'>🟢 Tamamlandı</span>";
                        }
                        elseif ($durum == "İptal") {
                            echo "<span class='badge badge-tukendi'>🔴 İptal</span>";
                        }
                        else {
                            echo htmlspecialchars($durum);
                        }
                    ?>
                </td>

                <td>

                    <?php if ($durum == "Beklemede" || $durum == "Hazırlanıyor"): ?>

                        <form action="siparis_iptal.php" method="POST" style="display:inline;">
                            <input type="hidden" name="siparis_id" value="<?= $row['siparis_id'] ?>">

                            <button 
                                onclick="return confirm('Bu siparişi iptal etmek istiyor musun?')"
                                style="padding:8px 12px;
                                       background:#ff0055;
                                       color:#fff;
                                       border:none;
                                       border-radius:8px;
                                       font-weight:bold;
                                       box-shadow:0 0 12px #ff005588;
                                       cursor:pointer;">
                                ❌ İptal Et
                            </button>
                        </form>

                    <?php else: ?>
                        <span style="color:#777; font-size:13px;">—</span>
                    <?php endif; ?>

                </td>

            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
