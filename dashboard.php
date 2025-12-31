<?php
session_start();

if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit();
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Veritabanı
$conn = mysqli_connect("localhost", "root", "", "kiitapcidayimproje3");
mysqli_set_charset($conn, "utf8");

if (mysqli_connect_errno()) {
    die("Veritabanı bağlantı hatası: " . mysqli_connect_error());
}

/* ------------------------ OTOMATİK SİPARİŞ ------------------------ */
$kritikUrunler = mysqli_query($conn, "
    SELECT urun_id, stok, kritik_stok
    FROM urunler
    WHERE stok < kritik_stok
");

while ($u = mysqli_fetch_assoc($kritikUrunler)) {
    $urunID = $u["urun_id"];

    $kontrol = mysqli_query($conn, "
        SELECT COUNT(*) AS s
        FROM siparisler
        WHERE urun_id = $urunID AND durum = 'Beklemede'
    ");

    if (mysqli_fetch_assoc($kontrol)["s"] == 0) {
        $siparisMiktar = max(1, $u["kritik_stok"] - $u["stok"]);
        mysqli_query($conn, "
            INSERT INTO siparisler (urun_id, miktar, durum)
            VALUES ($urunID, $siparisMiktar, 'Beklemede')
        ");
    }
}

/* ------------------------ Sayısal Kartlar ------------------------ */
$bekleyenSiparis = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS s FROM siparisler WHERE durum='Beklemede'
"))["s"];

$kritikStok = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS s FROM urunler WHERE stok < kritik_stok
"))["s"];

$bugun = date("Y-m-d");
$bugunkuSatis = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(adet) AS toplam FROM satislar WHERE DATE(tarih) = '$bugun'
"))["toplam"] ?? 0;

$urunSayisi = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) AS s FROM urunler
"))["s"];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css?v=99">

<style>
.chart-card {
    background:#0a0a0a;
    padding:25px;
    border-radius:15px;
    margin:25px 0;
    border:1px solid #FFD84D;
    box-shadow:0 0 25px #FFD84D55;
}

.canvas-wrapper {
    width:100%;
    max-width:700px;
    height:350px;
    margin:auto;
}

.canvas-wrapper canvas {
    height:100% !important;
}
</style>
</head>

<body class="dashboard-body">

<?php include "sidebar.php"; ?>

<div class="main-content">

    <div class="cards">
        <div class="card"><h3>📦 Bekleyen Siparişler</h3><p><?= $bekleyenSiparis ?></p></div>
        <div class="card"><h3>⚠ Kritik Stok</h3><p><?= $kritikStok ?></p></div>
        <div class="card"><h3>📈 Bugünkü Satış</h3><p><?= $bugunkuSatis ?></p></div>
        <div class="card"><h3>📘 Ürün Sayısı</h3><p><?= $urunSayisi ?></p></div>
    </div>

    <h1 class="welcome">Hoş geldin, <?= $_SESSION["kullanici"] ?> 👋</h1>

    <div class="chart-card">
        <h2>📈 Aylık Satış Grafiği</h2>
        <div class="canvas-wrapper"><canvas id="aylikChart"></canvas></div>
    </div>

    <div class="chart-card">
        <h2>📅 Günlük Satış Grafiği</h2>
        <div class="canvas-wrapper"><canvas id="gunlukChart"></canvas></div>
    </div>

    <div class="chart-card">
        <h2>🔥 En Çok Satan Ürünler</h2>
        <div class="canvas-wrapper"><canvas id="urunChart"></canvas></div>
    </div>

    <div class="chart-card">
        <h2>📈 Haftalık Satış Grafiği</h2>
        <div class="canvas-wrapper"><canvas id="haftaChart"></canvas></div>
    </div>

    <div class="chart-card">
        <h2>🧍 En Çok Ürün Alan Müşteriler</h2>
        <div class="canvas-wrapper"><canvas id="musteriChart"></canvas></div>
    </div>
</div> <!-- main-content kapanışı -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Varsayılan chart renklerini sarı temaya göre ayarla
Chart.defaults.color = "#FFD84D";
Chart.defaults.borderColor = "rgba(255,216,77,0.35)";

// ---- GRAFİK DEĞİŞKENLERİ ----
let aylikChart, gunlukChart, urunChart, haftaChart, musteriChart;

// ---- GRAFİKLERİ YENİDEN OLUŞTUR ----
function grafikOlustur(data){

    // Önce varsa eski grafikleri siliyoruz (çakışma olmasın)
    if (aylikChart) aylikChart.destroy();
    if (gunlukChart) gunlukChart.destroy();
    if (urunChart) urunChart.destroy();
    if (haftaChart) haftaChart.destroy();
    if (musteriChart) musteriChart.destroy();

    // ------------ Aylık ------------
    aylikChart = new Chart(document.getElementById("aylikChart"), {
        type: "line",
        data: {
            labels: data.aylar,
            datasets: [{
                label: "Aylık Satış",
                data: data.adetler,
                borderColor: "#FFC300",
                borderWidth: 3,
                pointBackgroundColor: "#FFC300",
                pointRadius: 6,
                tension: .4
            }]
        },
        options:{
            plugins:{
                legend:{ labels:{ color:"#FFD84D" } }
            },
            scales:{
                x:{ ticks:{ color:"#FFD84D" } },
                y:{ ticks:{ color:"#FFD84D" } }
            }
        }
    });

    // ------------ Günlük ------------
    gunlukChart = new Chart(document.getElementById("gunlukChart"), {
        type: "bar",
        data: {
            labels: data.gunler,
            datasets: [{
                label: "Günlük Satış",
                data: data.gunlukAdet,
                backgroundColor: "#FFD84D",
                borderRadius: 12
            }]
        },
        options:{
            plugins:{
                legend:{ labels:{ color:"#FFD84D" } }
            },
            scales:{
                x:{ ticks:{ color:"#FFD84D" } },
                y:{ ticks:{ color:"#FFD84D" } }
            }
        }
    });

    // ------------ En Çok Satan (pasta) ------------
    urunChart = new Chart(document.getElementById("urunChart"), {
        type: "doughnut",
        data: {
            labels: data.urunIsimleri,
            datasets: [{
                data: data.urunSatislari,
                backgroundColor: ["#FFC300","#f39c12","#e74c3c","#27ae60","#3498db"],
                borderWidth: 2,
                borderColor: "#141414"
            }]
        },
        options:{
            maintainAspectRatio:false,
            cutout:"55%",
            plugins:{
                legend:{
                    position:"left",
                    labels:{ font:{size:15}, padding:15, color:"#FFD84D" }
                }
            }
        }
    });

    // ------------ Haftalık ------------
    haftaChart = new Chart(document.getElementById("haftaChart"), {
        type: "line",
        data: {
            labels: data.haftalar,
            datasets: [{
                label: "Haftalık Satış",
                data: data.haftalikAdet,
                borderColor: "#FFD84D",
                backgroundColor: "rgba(255,216,77,0.2)",
                borderWidth: 3,
                fill: true,
                tension: .3
            }]
        },
        options:{
            plugins:{
                legend:{ labels:{ color:"#FFD84D" } }
            },
            scales:{
                x:{ ticks:{ color:"#FFD84D" } },
                y:{ ticks:{ color:"#FFD84D" } }
            }
        }
    });

    // ------------ En Çok Müşteri (pasta) ------------
    musteriChart = new Chart(document.getElementById("musteriChart"), {
        type: "doughnut",
        data: {
            labels: data.musteriEtiket,
            datasets: [{
                data: data.musteriToplam,
                backgroundColor: ["#e67e22","#2ecc71","#3498db","#9b59b6","#f1c40f"],
                borderWidth: 2,
                borderColor: "#141414"
            }]
        },
        options:{
            maintainAspectRatio:false,
            cutout:"55%",
            plugins:{
                legend:{
                    position:"left",
                    labels:{ font:{size:15}, padding:15, color:"#FFD84D" }
                }
            }
        }
    });
}

// ---- 5 SANİYEDE BİR VERİLERİ YENİLE ----
function verileriYukle(){
    fetch("dashboard_api.php")
        .then(res => res.json())
        .then(data => grafikOlustur(data))
        .catch(err => console.error("HATA:", err));
}

// ---- SAYFA AÇILDIĞI AN GRAFİKLERİ OLUŞTUR ----
verileriYukle();

// ---- OTOMATİK YENİLEMESİN (5 saniye) ----
setInterval(verileriYukle, 5000);
</script>

</body>
</html>
