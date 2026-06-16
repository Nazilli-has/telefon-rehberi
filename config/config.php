<?php
// config.php - Güncellenmiş config
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'telefon_rehberi');
define('YETKILI_IPLER', '127.0.0.1,::1,10.9.56.1,10.9.56.50,10.9.56.51');

// Standart ve Özel Yönlendirme URL'leri
define('YONLENDIRME_URL', 'http://10.9.56.12/Bilgi_islem/tel/rehber.php');
define('OZEL_IP', '10.9.56.209'); // Mehmet Bey'in IP adresi
define('OZEL_YONLENDIRME_URL', 'http://10.9.56.12/Bilgi_islem/tel/Mehmet_rehber.php'); // Gideceği özel sayfa

define('KURUM_ADI', 'Nazilli Devlet Hastanesi');
define('SAYFA_BASLIK', 'Kurum İçi Telefon Rehberi');
define('YONETICI_ADI', 'Levent AKKAYA');
define('YONETICI_UNVAN', 'Bilgi İşlem');
define('SURUM', '2.1.1');

// Türkçe karakter fonksiyonları
function turkceKucukHarf($metin) {
    $buyuk = ['A','B','C','Ç','D','E','F','G','Ğ','H','I','İ','J','K','L','M','N','O','Ö','P','R','S','Ş','T','U','Ü','V','Y','Z'];
    $kucuk = ['a','b','c','ç','d','e','f','g','ğ','h','ı','i','j','k','l','m','n','o','ö','p','r','s','ş','t','u','ü','v','y','z'];
    return str_replace($buyuk, $kucuk, $metin);
}

function turkceBuyukHarf($metin) {
    return str_replace(
        ['a','b','c','ç','d','e','f','g','ğ','h','ı','i','j','k','l','m','n','o','ö','p','r','s','ş','t','u','ü','v','y','z'],
        ['A','B','C','Ç','D','E','F','G','Ğ','H','I','İ','J','K','L','M','N','O','Ö','P','R','S','Ş','T','U','Ü','V','Y','Z'],
        mb_strtolower($metin, 'UTF-8')
    );
}
?>