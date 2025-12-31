<?php
session_start();

// Sadece müşteri oturumlarını kapatıyoruz
unset($_SESSION["musteri_giris"]);
unset($_SESSION["musteri_id"]);
unset($_SESSION["musteri_ad"]);

session_destroy();

// Tekrar müşteri giriş sayfasına yönlendir
header("Location: musteri_login.php");
exit();
?>
