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
?> #ddd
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
        <h2>Gelen Siparişler (Admin Kontrol Merkezi)</h2>
        
        <!-- Verileri göstereceğimiz temel tablo -->
        <table style="width: 100%; max-width: 900px; margin: 30px auto; background: var(--card-bg); padding: 20px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #ddd;">
                    <th style="padding: 10px;">ID</th>
                    <th style="padding: 10px;">Müşteri</th>
                    <th style="padding: 10px;">Şirket/Proje</th>
                    <th style="padding: 10px;">Şablon</th>
                    <th style="padding: 10px;">Durum</th>
                    <th style="padding: 10px;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                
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