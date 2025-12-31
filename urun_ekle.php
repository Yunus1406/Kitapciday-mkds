<?php
session_start();

// Hata gösterme açık
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

// Yayınevlerini çek
$yayinevleri = mysqli_query($conn, "SELECT * FROM yayinevleri ORDER BY ad ASC");

// TÜM kategorileri çek
$kategoriler = mysqli_query($conn, "SELECT * FROM kategoriler ORDER BY ad ASC");

// Kategorileri hiyerarşik organize et
$kategoriList = [];
while ($k = mysqli_fetch_assoc($kategoriler)) {
    $kategoriList[$k['ust_id']][] = $k;
}

function kategoriGoster($ust_id, $seviye, $kategoriList) {
    if (!isset($kategoriList[$ust_id])) return;

    foreach ($kategoriList[$ust_id] as $k) {
        $dash = str_repeat("— ", $seviye);
        echo "<option value='{$k['kategori_id']}'>{$dash}{$k['ad']}</option>";
        kategoriGoster($k['kategori_id'], $seviye + 1, $kategoriList);
    }
}

$hata = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $barkod       = trim($_POST['barkod']);
    $ad           = trim($_POST['ad']);
    $stok         = (int)$_POST['stok'];
    $kritik_stok  = (int)$_POST['kritik_stok'];
    $yayinevi_id  = (int)$_POST['yayinevi_id'];
    $kategori_id  = (int)$_POST['kategori_id'];

    if ($barkod === "" || $ad === "" || $stok < 0 || $kritik_stok < 0 || 
        $yayinevi_id == 0 || $kategori_id == 0) {

        $hata = "Lütfen tüm alanları doldurun.";

    } else {

        // Ürünü ekle
        $sql = "INSERT INTO urunler (barkod, ad, stok, kritik_stok, yayinevi_id, kategori_id) 
                VALUES ('$barkod', '$ad', $stok, $kritik_stok, $yayinevi_id, $kategori_id)";

        if (mysqli_query($conn, $sql)) {

            // Yeni ürün ID
            $new_id = mysqli_insert_id($conn);

            // Kritik stok kontrolü ve sipariş
            if ($stok < $kritik_stok) {

                $siparis_miktar = $kritik_stok - $stok;

                mysqli_query($conn, "
                    INSERT INTO siparisler (urun_id, miktar, durum)
                    VALUES ($new_id, $siparis_miktar, 'Beklemede')
                ");
            }

            header("Location: urunler.php");
            exit();

        } else {
            $hata = "Hata: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Ürün Ekle</title>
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
    <h1 class="welcome">➕ Yeni Kitap Ekle</h1>

    <div class="form-card">

        <?php if ($hata != "") { ?>
            <div class="error-msg"><?= $hata; ?></div>
        <?php } ?>

        <form method="POST">

            <input type="text" name="barkod" placeholder="Barkod" required>

            <input type="text" name="ad" placeholder="Kitap Adı" required>

            <input type="number" name="stok" placeholder="Stok" min="0" required>

            <input type="number" name="kritik_stok" placeholder="Kritik Stok" min="0" required>

            <select name="yayinevi_id" required>
                <option value="">Yayınevi Seçin</option>
                <?php while ($y = mysqli_fetch_assoc($yayinevleri)) { ?>
                    <option value="<?= $y['yayinevi_id']; ?>"><?= $y['ad']; ?></option>
                <?php } ?>
            </select>

            <select name="kategori_id" required>
                <option value="">Kategori Seçin</option>
                <?php kategoriGoster(NULL, 0, $kategoriList); ?>
            </select>

            <button type="submit">Kaydet</button>

        </form>

        <a href="urunler.php" class="back-link">← Ürün listesine dön</a>
    </div>
</div>

</body>
</html>
