<?php
session_start();

// Hata gösterme
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

// ID kontrol
if (!isset($_GET['id'])) {
    header("Location: urunler.php");
    exit();
}

$id = (int)$_GET['id'];

// Ürünü çek
$urun_sorgu = mysqli_query($conn, "SELECT * FROM urunler WHERE urun_id = $id");
$urun = mysqli_fetch_assoc($urun_sorgu);

// Ürün bulunmazsa
if (!$urun) {
    die("Ürün bulunamadı.");
}

// Yayinevleri
$yayinevleri = mysqli_query($conn, "SELECT * FROM yayinevleri ORDER BY ad ASC");

// Kategoriler
$kategoriler = mysqli_query($conn, "SELECT * FROM kategoriler ORDER BY ad ASC");

$hata = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $ad           = trim($_POST['ad']);
    $stok         = (int)$_POST['stok'];
    $kritik_stok  = (int)$_POST['kritik_stok'];
    $yayinevi_id  = (int)$_POST['yayinevi_id'];
    $kategori_id  = (int)$_POST['kategori_id'];  

    if ($ad === "" || $stok < 0 || $kritik_stok < 0 || $yayinevi_id == 0 || $kategori_id == 0) {
        $hata = "Lütfen tüm alanları doldurun.";
    } else {

        $sql = "UPDATE urunler 
                SET ad='$ad', stok=$stok, kritik_stok=$kritik_stok, 
                    yayinevi_id=$yayinevi_id, kategori_id=$kategori_id
                WHERE urun_id = $id";

        if (mysqli_query($conn, $sql)) {

            // Kritik stok kontrolü
            $kritikKontrol = mysqli_query($conn, "
                SELECT stok, kritik_stok FROM urunler WHERE urun_id = $id
            ");
            $kritik = mysqli_fetch_assoc($kritikKontrol);

            if ($kritik && $kritik['stok'] >= $kritik['kritik_stok']) {

                mysqli_query($conn, "
                    DELETE FROM siparisler
                    WHERE urun_id = $id 
                      AND durum = 'Beklemede'
                ");
            }

            header("Location: urunler.php");
            exit();
        } else {
            $hata = "Güncelleme hatası: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .form-card {
            background: radial-gradient(circle, #1a1a1a, #111);
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #333;
            box-shadow: 0 0 20px rgba(255, 195, 0, 0.25);
            margin-top: 25px;
            max-width: 450px;
            animation: fadeIn 0.4s ease;
        }

        .form-card h2 {
            color: #FFC300;
            text-align: center;
            margin-bottom: 20px;
        }

        .form-card input,
        .form-card select {
            width: 100%;
            padding: 12px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid #444;
            background: #181818;
            color: #fff;
            transition: 0.2s;
        }

        .form-card input:focus,
        .form-card select:focus {
            border-color: #FFC300;
            box-shadow: 0 0 10px rgba(255,195,0,0.4);
        }

        .form-card button {
            width: 100%;
            padding: 12px;
            background: #FFC300;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            transition: 0.25s;
        }

        .form-card button:hover {
            background: #e3b100;
            transform: translateY(-2px);
        }

        .error-msg {
            background: #8b0000;
            color: #fff;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            color: #FFC300;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .back-link:hover {
            color: #fff;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="dashboard-body">

<?php include("sidebar.php"); ?>

<div class="main-content">
    <h1 class="welcome">✏️ Ürün Düzenle</h1>

    <div class="form-card">

        <?php if ($hata != "") { ?>
            <div class="error-msg"><?= $hata; ?></div>
        <?php } ?>

        <form method="POST">

            <input type="text" name="ad" value="<?= $urun['ad']; ?>" required>

            <input type="number" name="stok" value="<?= $urun['stok']; ?>" min="0" required>

            <input type="number" name="kritik_stok" value="<?= $urun['kritik_stok']; ?>" min="0" required>

            <select name="yayinevi_id" required>
                <option value="">Yayınevi Seç</option>
                <?php while ($y = mysqli_fetch_assoc($yayinevleri)) { ?>
                    <option value="<?= $y['yayinevi_id']; ?>"
                        <?= ($urun['yayinevi_id'] == $y['yayinevi_id']) ? 'selected' : ''; ?>>
                        <?= $y['ad']; ?>
                    </option>
                <?php } ?>
            </select>

            <select name="kategori_id" required>
                <option value="">Kategori Seç</option>
                <?php while ($k = mysqli_fetch_assoc($kategoriler)) { ?>
                    <option value="<?= $k['kategori_id']; ?>"
                        <?= ($urun['kategori_id'] == $k['kategori_id']) ? 'selected' : ''; ?>>
                        <?= $k['ad']; ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit">Güncelle</button>

        </form>

        <a href="urunler.php" class="back-link">← Ürün listesine dön</a>
    </div>
</div>

</body>
</html>
