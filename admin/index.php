<?php
// 1. Veritabanı bağlantımızı bir üst klasörden (../) çağırarak projeye dahil et
require_once '../config/database.php';

// 2. PDO kullanarak 'service_orders' tablosundaki tüm verileri en yeniden en eskiye (ORDER BY id DESC) çekecek SQL sorgusunu yaz.
// İpucu: $db->query() metodunu ve dönen veriyi diziye çevirmek için fetchAll(PDO::FETCH_ASSOC) fonksiyonunu kullan.

// $orders = ... (Yazdığın sorgunun sonucunu bu değişkene ata)

?>
<?php
// 1. Adım: Veritabanı bağlantımızı dahil ediyoruz
require_once '../config/database.php';

// 2. Adım: SQL cümlemizi hazırlıyoruz. "Tüm sütunları (*) service_orders tablosundan seç ve ID'ye göre sondan başa sırala"
$sql = "SELECT * FROM service_orders ORDER BY id DESC";

// ... SIRA SENDE ...

?>

<?php
// 1. Veritabanı bağlantımızı dahil ediyoruz
require_once '../config/database.php';

// 2. SQL Sorgumuzu hazırlıyoruz
$sql = "SELECT * FROM service_orders ORDER BY id DESC";

// 3. Sorguyu çalıştırıp dönen tüm satırları bir dizi (array) olarak $orders değişkenine kaydediyoruz
$stmt = $db->query($sql);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <!-- Ana tasarımdaki renkleri ve fontları kullanmak için CSS'i bağlıyoruz -->
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body style="background-color: var(--bg-color);">
    
    <div id="services" style="padding-top: 40px;">
<h1>Gelen Siparişler (Admin Kontrol Merkezi)</h1>

<!-- TABLO İSKELETİ BAŞLANGICI -->
<table style="width: 100%; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-collapse: collapse; margin-top: 20px;">
    
    <!-- Tablo Başlıkları -->
    <thead>
        <tr style="border-bottom: 2px solid #ddd; text-align: left;">
            <th style="padding: 12px;">ID</th>
            <th style="padding: 12px;">Müşteri</th>
            <th style="padding: 12px;">Şirket/Proje</th>
            <th style="padding: 12px;">Şablon</th>
            <th style="padding: 12px;">Durum</th>
            <th style="padding: 12px;">İşlemler</th>
        </tr>
    </thead>
    
    <!-- Tablo Verileri (Döngü) -->
    <tbody>
        <?php foreach($orders as $order): ?>
        <tr style="border-bottom: 1px solid #eee;">
            
            <td style="padding: 12px;"><?php echo $order['id']; ?></td>
            
            <td style="padding: 12px;">
                <strong><?php echo $order['customer_name']; ?></strong><br>
                <span style="color: #666; font-size: 0.9em;"><?php echo $order['customer_email']; ?></span>
            </td>
            
            <td style="padding: 12px;"><?php echo $order['company_name']; ?></td>
            
            <!-- Hata veren kısmı 'null coalescing' (??) operatörü ile güvene aldık -->
            <td style="padding: 12px;"><?php echo $order['template_name'] ?? '-'; ?></td>
            
            <td style="padding: 12px;">
                <strong><?php echo $order['status']; ?></strong>
            </td>
            
            <!-- Butonlar -->
            <td style="padding: 12px;">
                <a href="approve_payment.php?id=<?php echo $order['id']; ?>" style="background-color: #28a745; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold;">Onayla</a>
                
                <a href="reject_payment.php?id=<?php echo $order['id']; ?>" style="background-color: #dc3545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; margin-left: 5px;">Reddet</a>
            </td>
            
        </tr>
        <?php endforeach; ?>
    </tbody>
    
</table>
<!-- TABLO İSKELETİ BİTİŞİ -->
                
             <tbody>
                <?php foreach($orders as $order): ?>
                    <tr style="border-bottom: 1px solid #eee; text-align: left;">
                        <td style="padding: 10px;"><?php echo $order['id']; ?></td>
                        <td style="padding: 10px;">
                            <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                            <small style="color: #666;"><?php echo htmlspecialchars($order['customer_email']); ?></small>
                        </td>
                        <td style="padding: 10px;"><?php echo htmlspecialchars($order['company_name']); ?></td>
                        <td style="padding: 10px;"><?php echo htmlspecialchars($order['selected_template']); ?></td>
                        <td style="padding: 10px;">
                            <td style="padding: 10px;">
    <a href="approve_payment.php?id=<?php echo $order['id']; ?>" style="background-color: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.85rem;">Onayla</a>
</td>
                            <!-- Duruma göre renkli bir etiket (badge) gösteriyoruz -->
                            <span style="background-color: #ffeeba; color: #856404; padding: 5px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: bold;">
                                <?php echo strtoupper($order['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
             $order['customer_name']) echo ile yazdır -->
                
                <!-- foreach döngüsünü burada bitir -->
                
            </tbody>
        </table>
    </div>

</body>
</html>