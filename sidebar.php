<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h2 class="sidebar-title">KİTAPÇIDAYIM</h2>

    <ul class="menu">

        <li>
            <a href="dashboard.php"
               class="<?= $current == 'dashboard.php' ? 'active' : '' ?>">
               🏠 Ana Sayfa
            </a>
        </li>

        <li>
            <a href="satislar.php"
               class="<?= $current == 'satislar.php' ? 'active' : '' ?>">
               💰 Satışlar
            </a>
        </li>

        <li>
            <a href="stoklar.php"
               class="<?= $current == 'stoklar.php' ? 'active' : '' ?>">
               📦 Stoklar
            </a>
        </li>

        <li>
            <a href="musteriler.php"
               class="<?= $current == 'musteriler.php' ? 'active' : '' ?>">
               🧍‍♂️ Müşteriler
            </a>
        </li>

        <li>
            <a href="yayinevleri.php"
               class="<?= $current == 'yayinevleri.php' ? 'active' : '' ?>">
               🏢 Yayınevleri
            </a>
        </li>

        <li>
            <a href="urunler.php"
               class="<?= $current == 'urunler.php' ? 'active' : '' ?>">
               📘 Ürünler
            </a>
        </li>

        <li>
            <a href="siparisler.php"
               class="<?= $current == 'siparisler.php' ? 'active' : '' ?>">
               📦 Siparişler
            </a>
        </li>

        <li>
            <a href="yorumlar.php"
               class="<?= $current == 'yorumlar.php' ? 'active' : '' ?>">
               💬 Müşteri Yorumları
            </a>
        </li>

        <li>
            <a href="logout.php" class="logout-btn">
                🚪 Çıkış Yap
            </a>
        </li>

    </ul>
</div>
