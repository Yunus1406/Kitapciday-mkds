<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

include("baglan.php");

/* --- KATEGORİ AĞACI --- */
function kategoriAgaci($conn, $parent_id = null, $level = 0)
{
    $sql = "SELECT * FROM kategoriler 
            WHERE " . ($parent_id === null ? "ust_id IS NULL" : "ust_id = $parent_id") . "
            ORDER BY ad ASC";

    $result = mysqli_query($conn, $sql);
    $liste = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $row['seviye'] = $level;
        $liste[] = $row;

        $alt = kategoriAgaci($conn, $row['kategori_id'], $level + 1);
        $liste = array_merge($liste, $alt);
    }
    return $liste;
}

$kategoriAgaci = kategoriAgaci($conn);
$yayinevleri = mysqli_query($conn, "SELECT * FROM yayinevleri ORDER BY ad ASC");

/* --- FİLTRE ALANLARI --- */
$fKategori = $_GET['kategori'] ?? "0";
$fYayinevi = $_GET['yayinevi'] ?? "0";
$fDurum    = $_GET['durum'] ?? "";

/* --- SAYISAL FİLTRELER --- */
$counts = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) AS tukendi,
        SUM(CASE WHEN stok > 0 AND stok <= kritik_stok THEN 1 ELSE 0 END) AS kritik,
        SUM(CASE WHEN stok > kritik_stok THEN 1 ELSE 0 END) AS yeterli,
        COUNT(*) AS hepsi
    FROM urunler
"));

/* --- WHERE KOŞULLARI --- */
$where = [];

if ($fKategori !== "0") $where[] = "u.kategori_id = " . (int)$fKategori;
if ($fYayinevi !== "0") $where[] = "u.yayinevi_id = " . (int)$fYayinevi;

if ($fDurum === "tukendi")         $where[] = "u.stok = 0";
elseif ($fDurum === "kritik")      $where[] = "(u.stok > 0 AND u.stok <= u.kritik_stok)";
elseif ($fDurum === "yeterli")     $where[] = "u.stok > u.kritik_stok";

$whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

/* --- ÜRÜNLERİ ÇEK --- */
$urunler = mysqli_query($conn, "
    SELECT 
        u.*,
        k.ad AS kategori_adi,
        y.ad AS yayinevi_adi
    FROM urunler u
    LEFT JOIN kategoriler k ON k.kategori_id = u.kategori_id
    LEFT JOIN yayinevleri y ON y.yayinevi_id = u.yayinevi_id
    $whereSQL
    ORDER BY u.urun_id DESC
");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Ürünler</title>
<link rel="stylesheet" href="css/style.css?v=9999">

<style>
/* SARI TEMAYA UYUMLU FİLTRE TARZI */
.filter-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 18px;
}

.filter-buttons a {
    padding: 10px 16px;
    border-radius: 8px;
    color: #FFD84D;
    text-decoration: none;
    font-weight: bold;
    background: #111;
    border: 2px solid transparent;
    transition: .25s;
}

.filter-buttons a:hover {
    background: #222;
}

.active-hepsi { border-color: #FFD84D; }
.active-kritik { border-color: #ff3333; }
.active-tukendi { border-color: #888; }
.active-yeterli { border-color: #2ecc71; }

/* FİLTRE PANELİ */
.filter-box {
    background:#0a0a0a;
    border:1px solid #333;
    padding:20px;
    border-radius:12px;
    margin-bottom:25px;
    display:flex;
    gap:25px;
    flex-wrap:wrap;
}

.filter-box select {
    padding:10px;
    width:220px;
    background:#1a1a1a;
    color:#fff;
    border:1px solid #444;
    border-radius:8px;
}

.filter-btn {
    background:#FFD84D;
    color:#000;
    padding:12px 20px;
    font-weight:bold;
    border-radius:8px;
    border:none;
    cursor:pointer;
}

.reset-btn {
    background:#ff4444;
    padding:12px 20px;
    border-radius:8px;
    text-decoration:none;
    color:#fff;
    font-weight:bold;
}

.search-box {
    position:relative;
    margin:15px 0;
}
.search-box input {
    width:100%;
    padding:12px 14px;
    border-radius:8px;
    background:#111;
    border:1px solid #333;
    color:#fff;
}
.search-box .search-icon {
    position:absolute;
    right:12px;
    top:10px;
    color:#FFD84D;
}
</style>

</head>

<body class="dashboard-body">

<?php include("sidebar.php"); ?>

<div class="main-content">

    <h1 class="welcome">📦 Ürün Listesi</h1>

    <a href="urun_ekle.php" class="btn-add">➕ Yeni Ürün Ekle</a>

    <!-- ARAMA -->
    <div class="search-box">
        <input type="text" id="urunArama" placeholder="Ad veya Barkod Ara...">
        <span class="search-icon">🔍</span>
    </div>

    <!-- DURUM BUTONLARI -->
    <div class="filter-buttons">

        <a href="urunler.php"
           class="<?= $fDurum=='' ? 'active-hepsi' : '' ?>">
            Tümü (<?= $counts['hepsi'] ?>)
        </a>

        <a href="urunler.php?durum=kritik"
           class="<?= $fDurum=='kritik' ? 'active-kritik' : '' ?>">
            ⚠ Kritik (<?= $counts['kritik'] ?>)
        </a>

        <a href="urunler.php?durum=tukendi"
           class="<?= $fDurum=='tukendi' ? 'active-tukendi' : '' ?>">
            ❌ Tükendi (<?= $counts['tukendi'] ?>)
        </a>

        <a href="urunler.php?durum=yeterli"
           class="<?= $fDurum=='yeterli' ? 'active-yeterli' : '' ?>">
            ✔ Yeterli (<?= $counts['yeterli'] ?>)
        </a>

    </div>

    <!-- FİLTRE PANELİ -->
    <form method="GET">
        <div class="filter-box">

            <div>
                <strong style="color:#FFD84D">📚 Kategori</strong><br>
                <select name="kategori">
                    <option value="0">Tümü</option>

                    <?php foreach ($kategoriAgaci as $kat) { ?>
                        <option value="<?= $kat['kategori_id'] ?>" <?= ($fKategori == $kat['kategori_id']) ? "selected" : "" ?>>
                            <?= str_repeat("— ", $kat['seviye']) . $kat['ad'] ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div>
                <strong style="color:#FFD84D">🏢 Yayınevi</strong><br>
                <select name="yayinevi">
                    <option value="0">Tümü</option>

                    <?php while ($y = mysqli_fetch_assoc($yayinevleri)) { ?>
                        <option value="<?= $y['yayinevi_id'] ?>" <?= ($fYayinevi == $y['yayinevi_id']) ? "selected" : "" ?>>
                            <?= $y['ad'] ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div>
                <strong style="color:#FFD84D">📉 Stok Durumu</strong><br>
                <select name="durum">
                    <option value="">Tümü</option>
                    <option value="tukendi" <?= ($fDurum=="tukendi") ? "selected" : "" ?>>Tükendi ❌</option>
                    <option value="kritik"  <?= ($fDurum=="kritik")  ? "selected" : "" ?>>Kritik ⚠</option>
                    <option value="yeterli" <?= ($fDurum=="yeterli") ? "selected" : "" ?>>Yeterli ✔</option>
                </select>
            </div>

            <button class="filter-btn">Filtrele</button>
            <a href="urunler.php" class="reset-btn">Sıfırla</a>

        </div>
    </form>

    <!-- ÜRÜN TABLOSU -->
    <?php include("urunler_tablo.php"); ?>

</div>


<script>
// Ad ve barkod arama
document.getElementById("urunArama").addEventListener("keyup", function () {
    let arama = this.value.toLowerCase();
    let satirlar = document.querySelectorAll("table tbody tr");

    satirlar.forEach(satir => {

        let adHucre = satir.querySelector("td:nth-child(2)");
        let barkodHucre = satir.querySelector("td:nth-child(3)");

        if (!adHucre || !barkodHucre) return;

        let ad = adHucre.textContent.toLowerCase();
        let barkod = barkodHucre.textContent.toLowerCase();

        satir.style.display = (ad.includes(arama) || barkod.includes(arama)) ? "" : "none";
    });
});
</script>

</body>
</html>
