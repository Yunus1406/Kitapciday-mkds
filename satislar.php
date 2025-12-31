<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

/* --------------------------
   📌 FİLTRE PARAMETRELERİ
-------------------------- */
$f_urun     = $_GET["urun"] ?? "";
$f_musteri  = $_GET["musteri"] ?? "";
$f_basla    = $_GET["basla"] ?? "";
$f_bitis    = $_GET["bitis"] ?? "";

/* --------------------------
   📌 FİLTRE SQL OLUŞTUR
-------------------------- */
$where = [];

if ($f_urun !== "") {
    $where[] = "s.urun_id = " . (int)$f_urun;
}

if ($f_musteri !== "") {
    $where[] = "s.musteri_id = " . (int)$f_musteri;
}

if ($f_basla !== "" && $f_bitis !== "") {
    $where[] = "DATE(s.tarih) BETWEEN '$f_basla' AND '$f_bitis'";
}

$whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

/* --------------------------
   📌 SATIŞLARI ÇEK
-------------------------- */
$satislar = mysqli_query($conn, "
    SELECT 
        s.satis_id,
        s.urun_id,
        s.musteri_id,
        s.adet,
        s.tarih,
        u.ad AS urun_adi,
        m.ad_soyad AS musteri_adi
    FROM satislar s
    LEFT JOIN urunler u ON u.urun_id = s.urun_id
    LEFT JOIN musteriler m ON m.musteri_id = s.musteri_id
    $whereSQL
    ORDER BY s.tarih DESC
");

/* Ürün Liste */
$urunler = mysqli_query($conn, "SELECT * FROM urunler ORDER BY ad ASC");

/* Müşteri Liste */
$musteriler = mysqli_query($conn, "SELECT * FROM musteriler ORDER BY ad_soyad ASC");

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Satışlar</title>

    <!-- 🔥 SARI TEMA BURADA AKTİF EDİLDİ -->
    <link rel="stylesheet" href="css/style.css?v=100">

    <style>
        /* FİLTRE KUTUSU */
        .filter-box {
            background:#0a0a0a;
            padding:20px;
            border-radius:12px;
            border:1px solid #FFD84D55;
            margin-bottom:25px;
            display:flex;
            gap:25px;
            flex-wrap:wrap;
            box-shadow:0 0 15px #FFD84D33;
        }
        .filter-box label {
            font-size:14px;
            color:#FFD84D;
            font-weight:bold;
        }
        .filter-box select,
        .filter-box input {
            padding:10px;
            width:220px;
            border-radius:8px;
            background:#111;
            color:white;
            border:1px solid #444;
        }
        .filter-btn {
            background:#FFC300;
            padding:12px 22px;
            border-radius:8px;
            font-weight:bold;
            border:none;
            cursor:pointer;
            color:black;
            margin-top:18px;
        }
        .reset-btn {
            background:#ff4444;
            padding:12px 22px;
            border-radius:8px;
            color:white;
            text-decoration:none;
            font-weight:bold;
            margin-top:18px;
            display:inline-block;
        }

        /* TABLO GENİŞLETİLDİ */
        .table-container {
            width:100%;
            background:#0a0a0a;
            padding:25px;
            border-radius:15px;
            border:1px solid #FFD84D55;
            box-shadow:0 0 18px #FFD84D33;
        }
        table {
            width:100%;
            border-collapse:collapse;
            color:#fff;
            font-size:16px;
        }
        table th {
            background:#1a1a1a;
            padding:12px;
            color:#FFD84D;
            text-align:left;
            border-bottom:2px solid #FFD84D;
        }
        table td {
            padding:12px;
            border-bottom:1px solid #333;
        }
        table tr:hover {
            background:rgba(255, 216, 77, 0.07);
        }

        /* YENİ SATIŞ EKLE BUTONU */
        .btn-add {
            display:inline-block;
            padding:12px 20px;
            background:#FFC300;
            color:#000;
            font-weight:bold;
            border-radius:8px;
            text-decoration:none;
            margin-bottom:20px;
            box-shadow:0 0 15px #FFC30088;
        }
        .btn-add:hover {
            background:#e3b100;
            box-shadow:0 0 25px #FFC300aa;
        }
    </style>
</head>

<body class="dashboard-body">

<?php include("sidebar.php"); ?>

<div class="main-content">

    <h1 class="welcome">📊 Satış Listesi</h1>

    <a href="satis_ekle.php" class="btn-add">➕ Yeni Satış Ekle</a>

    <!-- FİLTRE PANELİ -->
    <form class="filter-box" method="GET">

        <div>
            <label>Ürün:</label><br>
            <select name="urun">
                <option value="">Tümü</option>
                <?php while ($u = mysqli_fetch_assoc($urunler)) { ?>
                    <option value="<?= $u['urun_id']; ?>" 
                        <?= ($f_urun == $u['urun_id']) ? "selected" : "" ?>>
                        <?= $u['ad']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <label>Müşteri:</label><br>
            <select name="musteri">
                <option value="">Tümü</option>
                <?php while ($m = mysqli_fetch_assoc($musteriler)) { ?>
                    <option value="<?= $m['musteri_id']; ?>"
                        <?= ($f_musteri == $m['musteri_id']) ? "selected" : "" ?>>
                        <?= $m['ad_soyad']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <label>Başlangıç Tarihi:</label><br>
            <input type="date" name="basla" value="<?= $f_basla ?>">
        </div>

        <div>
            <label>Bitiş Tarihi:</label><br>
            <input type="date" name="bitis" value="<?= $f_bitis ?>">
        </div>

        <button class="filter-btn">Filtrele</button>

        <a href="satislar.php" class="reset-btn">Sıfırla</a>

    </form>


    <!-- TABLO -->
    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Ürün</th>
                <th>Müşteri</th>
                <th>Adet</th>
                <th>Tarih</th>
            </tr>

            <?php while ($s = mysqli_fetch_assoc($satislar)) { ?>
            <tr>
                <td><?= $s['satis_id']; ?></td>
                <td><?= $s['urun_adi']; ?></td>
                <td><?= $s['musteri_adi']; ?></td>
                <td><?= $s['adet']; ?></td>
                <td><?= $s['tarih']; ?></td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>
