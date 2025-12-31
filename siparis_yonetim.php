<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");
mysqli_set_charset($conn, "utf8");

// Sipariş Silme
if (isset($_GET["sil"])) {
    $siparis_id = intval($_GET["sil"]);
    mysqli_query($conn, "DELETE FROM siparisler WHERE siparis_id = $siparis_id");
    header("Location: siparis_yonetim.php");
    exit();
}

// Durum Güncelleme
if (isset($_POST["durum_degistir"])) {
    $siparis_id = intval($_POST["siparis_id"]);
    $yeni_durum = mysqli_real_escape_string($conn, $_POST["yeni_durum"]);

    mysqli_query($conn, "UPDATE siparisler SET durum='$yeni_durum' WHERE siparis_id=$siparis_id");

    header("Location: siparis_yonetim.php");
    exit();
}

// Siparişleri çek
$sorgu = mysqli_query($conn, "
    SELECT 
        s.siparis_id,
        s.miktar,
        s.tarih,
        s.durum,
        u.ad AS urun_adi
    FROM siparisler s
    LEFT JOIN urunler u ON u.urun_id = s.urun_id
    ORDER BY s.siparis_id DESC
");

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Yönetimi</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .siparis-card {
            background: #111;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #444;
            color: #FFC300;
            box-shadow: 0 0 15px rgba(255, 195, 0, 0.25);
        }

        .durum-select {
            padding: 6px;
            background: #222;
            color: #FFC300;
            border-radius: 5px;
            border: 1px solid #333;
        }

        .btn-submit {
            padding: 6px 12px;
            background: #FFC300;
            color: #000;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            margin-left: 5px;
        }

        .btn-submit:hover {
            background: #e3b100;
        }

        .btn-sil {
            background: #d62828;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-sil:hover {
            background: #a61b1b;
        }

    </style>
</head>

<body class="dashboard-body">

<?php include("sidebar.php"); ?>

<div class="main-content">

    <h1 class="welcome">📝 Sipariş Yönetimi</h1>

    <div class="siparis-card">

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ürün</th>
                    <th>Miktar</th>
                    <th>Tarih</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = mysqli_fetch_assoc($sorgu)) { ?>
                    <tr>
                        <td><?= $row["siparis_id"] ?></td>
                        <td><?= $row["urun_adi"] ?></td>
                        <td><?= $row["miktar"] ?></td>
                        <td><?= $row["tarih"] ?></td>

                        <td>
                            <form method="POST" style="display:flex; justify-content:center;">
                                <input type="hidden" name="siparis_id" value="<?= $row["siparis_id"] ?>">

                                <select name="yeni_durum" class="durum-select">
                                    <option <?= $row["durum"] == "Beklemede" ? "selected" : "" ?>>Beklemede</option>
                                    <option <?= $row["durum"] == "Hazırlanıyor" ? "selected" : "" ?>>Hazırlanıyor</option>
                                    <option <?= $row["durum"] == "Tamamlandı" ? "selected" : "" ?>>Tamamlandı</option>
                                </select>

                                <button type="submit" name="durum_degistir" class="btn-submit">Kaydet</button>
                            </form>
                        </td>

                        <td>
                            <a class="btn-sil" href="siparis_yonetim.php?sil=<?= $row["siparis_id"] ?>"
                               onclick="return confirm('Siparişi silmek istediğine emin misin?');">
                                Sil
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
