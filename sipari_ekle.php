<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");
mysqli_set_charset($conn, "utf8");

$hata = "";
$basari = "";

// Ürünler
$urunler = mysqli_query($conn, "SELECT urun_id, ad, stok FROM urunler ORDER BY ad ASC");

// Müşteriler
$musteriler = mysqli_query($conn, "SELECT musteri_id, ad_soyad FROM musteriler ORDER BY ad_soyad ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $urun_id    = isset($_POST['urun_id'])    ? (int)$_POST['urun_id']    : 0;
    $musteri_id = isset($_POST['musteri_id']) ? (int)$_POST['musteri_id'] : 0;
    $miktar     = isset($_POST['miktar'])     ? (int)$_POST['miktar']     : 0;
    $durum      = isset($_POST['durum'])      ? trim($_POST['durum'])     : 'Beklemede';

    if ($urun_id <= 0 || $musteri_id <= 0 || $miktar <= 0) {
        $hata = "Lütfen tüm alanları doğru doldurun.";
    } else {

        $durum = mysqli_real_escape_string($conn, $durum);

        $sql = "INSERT INTO siparisler (urun_id, musteri_id, miktar, durum)
                VALUES ($urun_id, $musteri_id, $miktar, '$durum')";

        if (mysqli_query($conn, $sql)) {
            // Başarılı → sipariş listesine dön
            header("Location: siparisler.php");
            exit();
        } else {
            $hata = "Kayıt sırasında bir hata oluştu: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Sipariş Ekle</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-card {
            background: #111;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #333;
            box-shadow: 0 0 15px rgba(255, 195, 0, 0.25);
            margin-top: 20px;
            max-width: 450px;
        }
        .form-card label {
            display: block;
            margin-bottom: 6px;
            color: #FFC300;
            font-weight: bold;
        }
        .form-card select,
        .form-card input,
        .form-card button {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border-radius: 6px;
            border: 1px solid #444;
            background: #222;
            color: #fff;
        }
        .form-card button {
            background: #FFC300;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        .form-card button:hover {
            background: #e3b100;
        }
        .error-msg {
            color: #ff4d4d;
            margin-bottom: 10px;
        }
        .success-msg {
            color: #7CFC00;
            margin-bottom: 10px;
        }
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #FFC300;
            text-decoration: none;
        }
    </style>
</head>
<body class="dashboard-body">

<?php include("sidebar.php"); ?>

<div class="main-content">
    <h1 class="welcome">📦 Yeni Sipariş Ekle</h1>

    <div class="form-card">

        <?php if ($hata !== "") { ?>
            <div class="error-msg"><?= $hata; ?></div>
        <?php } ?>

        <form method="POST">

            <label>Ürün Seç</label>
            <select name="urun_id" required>
                <option value="">Seçiniz</option>
                <?php if ($urunler && mysqli_num_rows($urunler) > 0) { ?>
                    <?php while ($u = mysqli_fetch_assoc($urunler)) { ?>
                        <option value="<?= $u['urun_id']; ?>">
                            <?= $u['ad']; ?> (Stok: <?= $u['stok']; ?>)
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>

            <label>Müşteri Seç</label>
            <select name="musteri_id" required>
                <option value="">Seçiniz</option>
                <?php if ($musteriler && mysqli_num_rows($musteriler) > 0) { ?>
                    <?php while ($m = mysqli_fetch_assoc($musteriler)) { ?>
                        <option value="<?= $m['musteri_id']; ?>">
                            <?= $m['ad_soyad']; ?> (ID: <?= $m['musteri_id']; ?>)
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>

            <label>Miktar</label>
            <input type="number" name="miktar" min="1" required>

            <label>Durum</label>
            <select name="durum">
                <option value="Beklemede">Beklemede</option>
                <option value="Hazırlanıyor">Hazırlanıyor</option>
                <option value="Tamamlandı">Tamamlandı</option>
            </select>

            <button type="submit">Kaydet</button>
        </form>

        <a href="siparisler.php" class="back-link">← Sipariş listesine dön</a>
    </div>
</div>

</body>
</html>
