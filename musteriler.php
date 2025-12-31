<?php
$sayfa_baslik = "Müşteriler";

$conn = mysqli_connect("localhost", "root", "", "kiitapcidayimproje3");
mysqli_set_charset($conn, "utf8");

// ----------------- AKSİYONLAR -----------------
if (isset($_GET['sil'])) {
    $sil_id = (int)$_GET['sil'];
    mysqli_query($conn, "DELETE FROM satislar WHERE musteri_id = $sil_id");
    mysqli_query($conn, "DELETE FROM musteriler WHERE musteri_id = $sil_id");
    header("Location: musteriler.php");
    exit();
}

if (isset($_POST['puan_guncelle'])) {
    $mid   = (int)$_POST['musteri_id'];
    $delta = (int)$_POST['delta'];

    mysqli_query($conn, "
        UPDATE musteriler 
        SET puan = GREATEST(0, puan + $delta) 
        WHERE musteri_id = $mid
    ");

    header("Location: musteriler.php?detay=$mid");
    exit();
}

if (isset($_POST['musteri_duzenle'])) {
    $mid   = (int)$_POST['musteri_id'];
    $ad    = mysqli_real_escape_string($conn, $_POST['ad_soyad']);
    $tel   = mysqli_real_escape_string($conn, $_POST['telefon']);
    $puan  = (int)$_POST['puan'];

    mysqli_query($conn, "
        UPDATE musteriler 
        SET ad_soyad='$ad', telefon='$tel', puan=$puan
        WHERE musteri_id = $mid
    ");

    header("Location: musteriler.php?detay=$mid");
    exit();
}

// ----------------- ARAMA & SIRALAMA -----------------
$arama      = $_GET['ara']    ?? "";
$sirala     = $_GET['sirala'] ?? "";
$detay_id   = isset($_GET['detay'])   ? (int)$_GET['detay']   : 0;
$duzenle_id = isset($_GET['duzenle']) ? (int)$_GET['duzenle'] : 0;

// ----------------- TÜM MÜŞTERİLER İÇİN SEVİYE HARİTASI -----------------
$toplamSorgu = mysqli_query($conn, "SELECT COUNT(*) AS toplam FROM musteriler");
$toplamMusteri = mysqli_fetch_assoc($toplamSorgu)['toplam'];

$minKategori = 30;
$elmasLimit  = max($minKategori, floor($toplamMusteri * 0.25));
$altinLimit  = max($minKategori, floor($toplamMusteri * 0.50));
$gumusLimit  = max($minKategori, floor($toplamMusteri * 0.75));

$seviyeMap = [];

$sevSorgu = mysqli_query($conn, "
    SELECT musteri_id, puan 
    FROM musteriler 
    ORDER BY puan DESC, musteri_id ASC
");

$rank = 0;
while ($row = mysqli_fetch_assoc($sevSorgu)) {
    $rank++;

    if ($rank <= $elmasLimit) $seviye = "Elmas";
    elseif ($rank <= $altinLimit) $seviye = "Altın";
    elseif ($rank <= $gumusLimit) $seviye = "Gümüş";
    else $seviye = "Bronz";

    $seviyeMap[$row['musteri_id']] = $seviye;
}

// ----------------- LİSTE SORGUSU -----------------
$sql = "SELECT musteri_id, ad_soyad, telefon, puan FROM musteriler WHERE 1=1";

if (!empty($arama)) {
    $a = mysqli_real_escape_string($conn, $arama);
    $sql .= " AND (ad_soyad LIKE '%$a%' OR musteri_id LIKE '%$a%')";
}

if ($sirala == "puan_asc") $sql .= " ORDER BY puan ASC";
elseif ($sirala == "puan_desc") $sql .= " ORDER BY puan DESC";
else $sql .= " ORDER BY musteri_id ASC";

$liste = mysqli_query($conn, $sql);

// ----------------- DETAY -----------------
$detay_veri = null;
$siparisler = [];

if ($detay_id > 0) {
    $dq = mysqli_query($conn, "SELECT * FROM musteriler WHERE musteri_id = $detay_id LIMIT 1");
    $detay_veri = mysqli_fetch_assoc($dq);

    if ($detay_veri) {
        $sp = mysqli_query($conn, "
            SELECT 
                s.tarih,
                COALESCE(u.ad, 'Ürün Silinmiş') AS urun_adi,
                s.adet
            FROM satislar s
            LEFT JOIN urunler u ON u.urun_id = s.urun_id
            WHERE s.musteri_id = $detay_id
            ORDER BY s.tarih DESC
            LIMIT 30
        ");
        while ($r = mysqli_fetch_assoc($sp)) $siparisler[] = $r;
    }
}

// ----------------- HTML -----------------
ob_start();
?>

<!-- DETAY PANELİ -->
<?php if ($detay_veri): ?>
<div style="margin-bottom:25px; padding:20px; background:#111; border-radius:12px; border:1px solid #444;">
    <h3>Müşteri Detayı (ID: <?= $detay_veri['musteri_id'] ?>)</h3>

    <p><strong>Ad Soyad:</strong> <?= htmlspecialchars($detay_veri['ad_soyad']) ?></p>
    <p><strong>Telefon:</strong> <?= htmlspecialchars($detay_veri['telefon']) ?></p>
    <p><strong>Puan:</strong> <?= $detay_veri['puan'] ?></p>
    <p><strong>Seviye:</strong> <?= $seviyeMap[$detay_veri['musteri_id']] ?></p>

    <h4 style="margin-top:15px;">Son 30 Satışı</h4>

    <?php if (count($siparisler) == 0): ?>
        <p>Müşterinin satış kaydı yok.</p>
    <?php else: ?>
        <table class="data-table">
            <tr><th>Tarih</th><th>Ürün</th><th>Adet</th></tr>
            <?php foreach($siparisler as $s): ?>
                <tr>
                    <td><?= $s['tarih'] ?></td>
                    <td><?= htmlspecialchars($s['urun_adi']) ?></td>
                    <td><?= $s['adet'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php endif; ?>


<!-- ⭐⭐⭐ DÜZENLE PANELİ (EKLENEN KISIM) ⭐⭐⭐ -->
<?php if ($duzenle_id > 0): 

    $dq2 = mysqli_query($conn, "SELECT * FROM musteriler WHERE musteri_id = $duzenle_id LIMIT 1");
    $duzenle_veri = mysqli_fetch_assoc($dq2);

    if ($duzenle_veri):
?>
<div style="margin-bottom:25px; padding:20px; background:#1a1a1a; border-radius:12px; border:1px solid #555;">
    <h3 style="color:#FFD84D;">Müşteri Düzenle (ID: <?= $duzenle_veri['musteri_id'] ?>)</h3>

    <form method="POST">

        <input type="hidden" name="musteri_id" value="<?= $duzenle_veri['musteri_id'] ?>">

        <label style="color:#FFD84D;">Ad Soyad</label>
        <input type="text" name="ad_soyad" value="<?= htmlspecialchars($duzenle_veri['ad_soyad']) ?>"
               style="width:100%; padding:10px; background:#222; border:1px solid #555; border-radius:8px; color:#fff;">

        <br><br>

        <label style="color:#FFD84D;">Telefon</label>
        <input type="text" name="telefon" value="<?= htmlspecialchars($duzenle_veri['telefon']) ?>"
               style="width:100%; padding:10px; background:#222; border:1px solid #555; border-radius:8px; color:#fff;">

        <br><br>

        <label style="color:#FFD84D;">Puan</label>
        <input type="number" name="puan" value="<?= $duzenle_veri['puan'] ?>"
               style="width:100%; padding:10px; background:#222; border:1px solid #555; border-radius:8px; color:#fff;">

        <br><br>

        <button name="musteri_duzenle"
                style="padding:10px 20px; background:#FFC300; border:none; color:#000; border-radius:8px; cursor:pointer; font-weight:bold;">
            Kaydet
        </button>

    </form>
</div>
<?php endif; endif; ?>


<!-- ARAMA ve LİSTE -->
<form method="GET" style="margin-bottom:20px; display:flex; gap:10px;">
    <input type="text" name="ara" value="<?= htmlspecialchars($arama) ?>"
        placeholder="İsim veya ID ile ara..." 
        style="padding:8px; width:230px; border:1px solid #555; background:#111; color:#fff; border-radius:10px;">

    <select name="sirala" style="padding:8px; border-radius:10px; background:#111; color:#fff;">
        <option value="">Sıralama yok</option>
        <option value="puan_asc"  <?= $sirala=="puan_asc"?"selected":"" ?>>Puan artan</option>
        <option value="puan_desc" <?= $sirala=="puan_desc"?"selected":"" ?>>Puan azalan</option>
    </select>

    <button style="padding:8px 15px; background:#FFC300; border:none; border-radius:10px;">Uygula</button>

    <?php if ($arama || $sirala): ?>
        <a href="musteriler.php" style="padding:8px 15px; background:#444; color:#fff; border-radius:10px;">Sıfırla</a>
    <?php endif; ?>
</form>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Ad Soyad</th>
        <th>Telefon</th>
        <th>Puan</th>
        <th>Seviye</th>
        <th>İşlemler</th>
    </tr>

    <?php while($m = mysqli_fetch_assoc($liste)): 
        $mid = $m['musteri_id'];
        $sev = $seviyeMap[$mid];

        $sevClass = 'badge-bronz';
        if ($sev === 'Gümüş') $sevClass = 'badge-gumus';
        elseif ($sev === 'Altın') $sevClass = 'badge-altin';
        elseif ($sev === 'Elmas') $sevClass = 'badge-elmas';
    ?>
    <tr>
        <td><?= $m['musteri_id'] ?></td>
        <td><?= htmlspecialchars($m['ad_soyad']) ?></td>
        <td><?= htmlspecialchars($m['telefon']) ?></td>
        <td><?= $m['puan'] ?></td>
        <td><span class="<?= $sevClass ?>"><?= $sev ?></span></td>

        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="musteri_id" value="<?= $mid ?>">
                <input type="hidden" name="delta" value="10">
                <button name="puan_guncelle" style="padding:4px 7px; background:#2ecc71; border:none; border-radius:6px; font-size:11px;">+10</button>
            </form>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="musteri_id" value="<?= $mid ?>">
                <input type="hidden" name="delta" value="-10">
                <button name="puan_guncelle" style="padding:4px 7px; background:#e67e22; border:none; border-radius:6px; font-size:11px;">-10</button>
            </form>

            <a href="musteriler.php?detay=<?= $mid ?>" style="padding:4px 7px;background:#3498db;border-radius:6px;font-size:11px;">Detay</a>

            <a href="musteriler.php?duzenle=<?= $mid ?>" style="padding:4px 7px;background:#9b59b6;border-radius:6px;font-size:11px;">Düzenle</a>

            <a onclick="return confirm('Bu müşteriyi silmek istediğine emin misin?')" 
               href="musteriler.php?sil=<?= $mid ?>" 
               style="padding:4px 7px;background:#e74c3c;border-radius:6px;font-size:11px;">Sil</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
$icerik = ob_get_clean();
include "template.php";
?>
