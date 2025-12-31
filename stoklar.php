<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "kiitapcidayimproje3");
$conn->set_charset("utf8");
if ($conn->connect_error) { die("Bağlantı hatası: " . $conn->connect_error); }

$sorgu = "
SELECT 
    u.urun_id,
    u.ad,
    u.stok,
    u.kritik_stok,
    (SELECT COUNT(*) FROM siparisler 
        WHERE urun_id = u.urun_id 
        AND durum = 'Beklemede') AS beklemede_siparis
FROM urunler u
ORDER BY u.ad ASC
";
$urunler = $conn->query($sorgu);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Stok Yönetimi</title>
<link rel="stylesheet" href="css/style.css?v=9999">

<style>

/* ---------------------------------------------------
   🔥 SADECE STOK SAYFASINA ÖZEL RENKLER — SİDEBARA DOKUNMUYOR
--------------------------------------------------- */

.search-box input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    background: #1a1a1a;
    border: 1px solid #FFD84D;
    color: #fff;
    font-size: 16px;
    box-shadow: 0 0 12px #FFD84D44;
}

.filter-btn {
    background: #FFC300;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    border: none;
    margin: 15px 0;
    color: #000;
    box-shadow: 0 0 12px #FFD84Daa;
}

.badge {
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: bold;
    color: #fff;
}

.badge-kritik { background:#ff4d4d; }
.badge-sinir  { background:#ffae42; color:#000; }
.badge-iyi    { background:#27ae60; }

.badge-siparis {
    background:#FFD84D; 
    color:#000; 
    box-shadow:0 0 12px #FFD84Daa;
}

.siparis-btn {
    background:#FFC300;
    color:#000;
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
    box-shadow:0 0 10px #FFD84D99;
}
.siparis-btn:hover {
    background:#e3b100;
    box-shadow:0 0 15px #FFD84D;
}

/* Tablo */
.data-table {
    width: 100%;
    border: 1px solid #FFD84D44;
    box-shadow: 0 0 20px #FFD84D22;
}

.data-table th {
    background:#261d00;
    color:#FFD84D;
    padding:14px;
    border-bottom:2px solid #FFD84D;
}

.data-table td {
    border-bottom:1px solid #3a2f02;
    padding:12px;
    color:#fff;
}

.data-table tr:hover {
    background:rgba(255,216,77,0.06);
}

</style>
</head>

<body class="dashboard-body">

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1 class="welcome">📦 Stok Yönetimi</h1>

    <div class="search-box">
        <input type="text" id="ara" placeholder="Ürün ara...">
    </div>

    <button class="filter-btn" onclick="filtreKritik()">🔍 Sadece Kritik Stokları Göster</button>

    <table class="data-table" id="stokTablosu">
        <tr>
            <th>Ürün Adı</th>
            <th>Stok</th>
            <th>Kritik Stok</th>
            <th>Durum</th>
            <th>Sipariş Durumu</th>
            <th>İşlem</th>
        </tr>

        <?php while ($u = $urunler->fetch_assoc()) {

            if ($u["stok"] < $u["kritik_stok"]) {
                $durum = "<span class='badge badge-kritik'>🔴 Kritik</span>";
                $isKritik = "evet";
            } elseif ($u["stok"] == $u["kritik_stok"]) {
                $durum = "<span class='badge badge-sinir'>🟠 Sınırda</span>";
                $isKritik = "evet";
            } else {
                $durum = "<span class='badge badge-iyi'>🟢 Yeterli</span>";
                $isKritik = "hayir";
            }

            $siparisDurum = $u["beklemede_siparis"] > 0 
                ? "<span class='badge badge-siparis'>📦 Siparişte</span>" 
                : "-";
        ?>

        <tr data-kritik="<?= $isKritik ?>">
            <td><?= htmlspecialchars($u["ad"]) ?></td>
            <td><?= $u["stok"] ?></td>
            <td><?= $u["kritik_stok"] ?></td>
            <td><?= $durum ?></td>
            <td><?= $siparisDurum ?></td>
            <td>
                <?php if ($u["beklemede_siparis"] == 0) { ?>
                    <a href="siparis_olustur.php?id=<?= $u['urun_id'] ?>" class="siparis-btn">➕ Sipariş Ver</a>
                <?php } ?>
            </td>
        </tr>

        <?php } ?>
    </table>
</div>

<script>
document.getElementById("ara").addEventListener("keyup", function() {
    let aranan = this.value.toLowerCase();
    document.querySelectorAll("#stokTablosu tr").forEach((tr, i) => {
        if (i === 0) return;
        tr.style.display = tr.innerText.toLowerCase().includes(aranan) ? "" : "none";
    });
});

function filtreKritik() {
    document.querySelectorAll("#stokTablosu tr").forEach((tr, i) => {
        if (i === 0) return;
        tr.style.display = tr.dataset.kritik === "evet" ? "" : "none";
    });
}
</script>

</body>
</html>
