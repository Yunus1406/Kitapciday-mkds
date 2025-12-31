<?php
include "baglan.php"; // veritabanı bağlantısı

$sayfa_baslik = "Yayınevleri";

// Yayın evlerini kitap sayılarıyla çek
$sql = "
    SELECT y.yayinevi_id, y.ad AS yayinevi_adi, 
    COUNT(u.urun_id) AS toplam_kitap
    FROM yayinevleri y
    LEFT JOIN urunler u ON u.yayinevi_id = y.yayinevi_id
    GROUP BY y.yayinevi_id
    ORDER BY y.ad ASC
";

$sonuc = mysqli_query($conn, $sql);

// İçerik oluşturma
$icerik = '
<table class="data-table">
    <tr>
        <th>Yayınevi</th>
        <th>Toplam Kitap</th>
    </tr>
';

while ($row = mysqli_fetch_assoc($sonuc)) {
    $icerik .= '
    <tr>
        <td>' . $row["yayinevi_adi"] . '</td>
        <td>' . $row["toplam_kitap"] . '</td>
    </tr>';
}

$icerik .= '</table>';

include "template.php";
?>
