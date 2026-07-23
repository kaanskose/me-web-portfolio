<?php 

// 1. Veri tabanı bilgilerini tanımlıyoruz
$host ="sql110.infinityfree.com";
$dbname = "if0_42483127_XXX";
$username = "if0_42483127";
$password = "Ksk374374";

// 2. Bağlantıyı Denme ve Hata Yakalama Blokları
try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;cahrset=utf8mb4",$username,$password);
    // PDO'nun hata fırlatma modunu aktif ediyoruz (Hataları daha net görmek için)
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //Test amaçlı Bağlantı mesajı
    //echo "Veritabnı Bağlantısı başarıyla kuruldu,harika iş!";
    //Veri Tabanına bağlama kodunuz veya şifre yanlışsa burası çalışacak
} catch (PDOException $e) {
    //Eğer bağlantı çökerse veya şifre yanlışsa burası çalışacak
    echo "Bağlantı hatası:". $e->getMessage();
}

?>