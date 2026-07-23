<?php
// 1. Veritabanı bağlantımızı çağırıyoruz
require_once 'config/database.php';

// 2. Sayfaya gerçekten bir form gönderilip gönderilmediğini kontrol ediyoruz
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 3. Formdan gelen verileri güvenli bir şekilde değişkenlere alıyoruz
    $customer_name = $_POST['name'] ?? '';
    $customer_email = $_POST['email'] ?? '';
    $company_name = $_POST['company'] ?? '';
    $template_name = $_POST['template'] ?? 'Belirtilmedi';
    
    // 4. Veritabanına PENDING (Beklemede) olarak ekleme sorgumuzu hazırlıyoruz
    $query = "INSERT INTO orders (customer_name, customer_email, company_name, template_name, status) 
              VALUES (:name, :email, :company, :template, 'PENDING')";
              
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $customer_name);
    $stmt->bindParam(':email', $customer_email);
    $stmt->bindParam(':company', $company_name);
    $stmt->bindParam(':template', $template_name);
    
    // 5. Sorguyu çalıştırıp sonucu ekrana basıyoruz
    if ($stmt->execute()) {
        echo "<h2 style='text-align:center; margin-top:50px; color:#28a745;'>Siparişiniz başarıyla alındı! Admin onayından sonra size dönüş yapılacaktır.</h2>";
        // 3 saniye sonra ana sayfaya geri yönlendirme
        header("refresh:3;url=index.php"); 
        exit;
    } else {
        echo "<h2 style='text-align:center; margin-top:50px; color:#dc3545;'>İşlem sırasında bir hata oluştu.</h2>";
    }

} else {
    // Form dışı kaçak girişleri ana sayfaya şutluyoruz
    header("Location: index.php");
    exit;
}
?>