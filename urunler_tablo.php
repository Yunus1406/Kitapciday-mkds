<?php
// Güvenlik
if (!isset($conn)) {
    die("Dosya doğrudan çalıştırılamaz.");
}

/* -------------------------------------
   🔥 FİLTRE TOPLAMA
-------------------------------------- */

$durum = $_GET['durum'] ?? "";
$stok  = $_GET['stok'] ?? "";
$stokDurum = $durum !== "" ? $durum : $stok;

$kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$yayinevi = isset($_GET['yayinevi']) ? (int)$_GET['yayinevi'] : 0;


/* -------------------------------------
   🔥 SQL
-------------------------------------- */

$sql = "
    SELECT 
        u.*, 
        k.ad AS kategori_adi, 
        y.ad AS yayinevi_adi
    FROM urunler u
    LEFT JOIN kategoriler k ON k.kategori_id = u.kategori_id
    LEFT JOIN yayinevleri y ON y.yayinevi_id = u.yayinevi_id
    WHERE 1
";

if ($kategori > 0) $sql .= " AND u.kategori_id = $kategori ";
if ($yayinevi > 0) $sql .= " AND u.yayinevi_id = $yayinevi ";

if ($stokDurum == "tukendi") {
    $sql .= " AND u.stok = 0 ";
}
elseif ($stokDurum == "kritik") {
    $sql .= " AND u.stok > 0 AND u.stok <= u.kritik_stok ";
}
elseif ($stokDurum == "yeterli") {
    $sql .= " AND u.stok > u.kritik_stok ";
}

$sql .= " ORDER BY u.ad ASC";

$sonuc = mysqli_query($conn, $sql);
?>

<table class="data-table">
    <tr>
        <th>ID</th>
        <th>Ad</th>
        <th>Barkod</th>
        <th>Kategori</th>
        <th>Yayınevi</th>
        <th>Stok</th>
        <th>Kritik</th>
        <th>Durum</th>
        <th>İşlemler</th>
    </tr>

<?php if (mysqli_num_rows($sonuc) == 0): ?>

    <tr>
        <td colspan="9" style="text-align:center; color:#ff4444; font-weight:bold;">
            Sorgu bulunamadı!
        </td>
    </tr>

<?php else: ?>

    <?php while ($u = mysqli_fetch_assoc($sonuc)):

        // 🔥 DURUM RENKLERİ — SARI TEMA
        if ($u["stok"] <= 0) {
            $durumBadge = "<span class='badge badge-tukendi'>❌ Tükendi</span>";
        } 
        elseif ($u["stok"] > 0 && $u["stok"] <= $u["kritik_stok"]) {
            $durumBadge = "<span class='badge badge-kritik'>⚠ Kritik</span>";
        } 
        else {
            $durumBadge = "<span class='badge badge-yeterli'>✔ Yeterli</span>";
        }

    ?>
        <tr>
            <td><?= $u["urun_id"] ?></td>
            <td><?= htmlspecialchars($u["ad"]) ?></td>
            <td><?= htmlspecialchars($u["barkod"]) ?></td>
            <td><?= $u["kategori_adi"] ?></td>
            <td><?= $u["yayinevi_adi"] ?></td>
            <td><?= $u["stok"] ?></td>
            <td><?= $u["kritik_stok"] ?></td>
            <td><?= $durumBadge ?></td>

            <td>

                <!-- 🔽 -10 -->
                <a href="stok_guncelle.php?id=<?= $u['urun_id'] ?>&islem=eksi10"
                   class="btn-action btn-minus">-10</a>

                <!-- 🔼 +10 -->
                <a href="stok_guncelle.php?id=<?= $u['urun_id'] ?>&islem=arti10"
                   class="btn-action btn-plus">+10</a>

                <!-- ✏ Düzenle -->
                <a href="urun_duzenle.php?id=<?= $u['urun_id'] ?>" 
                   class="btn-action btn-edit">✏ Düzenle</a>

                <!-- 🗑 Sil -->
                <a href="urun_sil.php?id=<?= $u['urun_id'] ?>"
                   class="btn-action btn-delete"
                   onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?');">
                    🗑 Sil
                </a>
            </td>
        </tr>

    <?php endwhile; ?>

<?php endif; ?>
</table>
