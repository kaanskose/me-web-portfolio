<?php
// 1. Veritabanı bağlantısı
require_once '../config/database.php';

// 2. Linkten (URL'den) gelen ID numarasını yakala
$siparis_id = $_GET['id'];

// 3. SQL Güncelleme Sorgusu
// "service_orders tablosunu güncelle, status'ü 'approved' yap, ama SADECE id'si bizim gönderdiğimiz id olanı"
$sql = "UPDATE service_orders SET status = 'approved' WHERE id = :id";

// Güvenlik (SQL Injection) önlemi için prepare ve execute kullanıyoruz
$stmt = $db->prepare($sql);
$stmt->execute([
    ':id' => $siparis_id
]);

// 4. İşlem bitince admin paneline geri yönlendir
header("Location: index.php");
exit;
?>