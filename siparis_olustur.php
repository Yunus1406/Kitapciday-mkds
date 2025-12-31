<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

// ID yoksa geri dön
if (!isset($_GET["id"])) {
    header("Location: stoklar.php");
    exit();
}

$urun_id = intval($_GET["id"]);

// Ürünü çek
$urunSorgu = mysqli_query($conn, "
    SELECT urun_id, ad, stok, kritik_stok 
    FROM urunler 
    WHERE urun_id = $urun_id
    LIMIT 1
");

$urun = mysqli_fetch_assoc($urunSorgu);

if (!$urun) {
    die("Ürün bulunamadı.");
}

// Varsayılan sipariş miktarı = kritik - stok
$varsayilan_miktar = max(1, ($urun["kritik_stok"] - $urun["stok"]));

$hata = "";

// Form gönderildiyse
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $miktar = intval($_POST["miktar"]);

    if ($miktar <= 0) {
        $hata = "Miktar 1'den küçük olamaz!";
    } else {

        // Zaten beklemede sipariş var mı?
        $kontrol = mysqli_query($conn, "
            SELECT 1 FROM siparisler 
            WHERE urun_id = $urun_id AND durum = 'Beklemede'
        ");

        if (mysqli_num_rows($kontrol) > 0) {
            $hata = "Bu ürün için zaten bekleyen sipariş var!";
        } else {

            // Siparişi ekle
            mysqli_query($conn, "
                INSERT INTO siparisler (urun_id, miktar, durum) 
                VALUES ($urun_id, $miktar, 'Beklemede')
            ");

            header("Location: siparisler.php");
            exit();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Oluştur</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .form-card {
            background: #111;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #333;
            box-shadow: 0 0 15px rgba(255, 195, 0, 0.25);
            margin-top: 20px;
            max-width: 400px;
        }
        .form-card input, .form-card button {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 6px;
            border: 1px solid #444;
            background: #222;
            color: #fff;
        }
        .form-card button {
            background: #FFC300;
            color: #000;
            cursor: pointer;
            font-weight: bold;
            border: none;
        }
        .form-card button:hover {
            background: #e5b200;
        }
        .error-msg { color: #ff4d4d; margin-bottom: 10px; }
    </style>
</head>

<body class="dashboard-body">

<?php include("sidebar.php"); ?>

<div class="main-content">
    <h1 class="welcome">📦 Sipariş Oluştur</h1>

    <div class="form-card">

        <?php if ($hata != "") { ?>
            <div class="error-msg"><?= $hata ?></div>
        <?php } ?>

        <form method="POST">

            <label style="color:#fff;">Ürün Adı</label>
            <input type="text" value="<?= $urun['ad'] ?>" disabled>

            <label style="color:#fff;">Mevcut Stok</label>
            <input type="text" value="<?= $urun['stok'] ?>" disabled>

            <label style="color:#fff;">Kritik Stok</label>
            <input type="text" value="<?= $urun['kritik_stok'] ?>" disabled>

            <label style="color:#fff;">Sipariş Miktarı</label>
            <input type="number" name="miktar" min="1" value="<?= $varsayilan_miktar ?>" required>

            <button type="submit">📦 Siparişi Oluştur</button>
        </form>

        <br>
        <a href="stoklar.php" style="color:#FFC300;">← Stoklara dön</a>

    </div>
</div>

</body>
</html>
