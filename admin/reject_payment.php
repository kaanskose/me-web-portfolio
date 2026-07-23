<?php
// 1. Veritabanı bağlantımızı içeri aktarıyoruz
require_once '../config/database.php';

// 2. URL'den bir 'id' parametresi gelip gelmediğini kontrol ediyoruz
if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    
    // 3. Siparişin statüsünü REJECTED olarak güncelleyen SQL sorgumuzu hazırlıyoruz
    $query = "UPDATE orders SET status = 'REJECTED' WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $order_id);
    
    // 4. Sorguyu çalıştırıp sonucu kontrol ediyoruz
    if ($stmt->execute()) {
        // Başarılı olursa admin ana sayfasına geri yönlendirip mesaj veriyoruz
        header("Location: index.php?status=rejected");
        exit;
    } else {
        echo "İşlem sırasında bir hata oluştu. Lütfen tekrar deneyin.";
    }
} else {
    // Eğer sayfaya id olmadan girilirse güvenliği sağlamak için ana sayfaya atıyoruz
    header("Location: index.php");
    exit;
}
?>