<?php
// Veritabanı bağlantımızı dahil ediyoruz 
require '../config/database.php';

//Tarayıcıda JSON formatında cevap vereceğimizi söylüyoruz
header('Content-type:application/json');

//sadece Post isteklerine izin veriyoruz (Güvenlik önlemi)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//Formdan gelen verileri alıyoruz
$customer_name = $_POST['customer_name'] ?? '';
$customer_email = $_POST['customer_email'] ??'';
$company_name = $_POST['company_name'] ??'';
$project_details = $_POST['project_details'] ??'';
$selected_template = $_POST['selected_template'] ??'';

//Basit bir boş alan kontrolü (Validation)
if (empty($customer_name) || empty($customer_email) || empty($company_name) || empty($project_details)) {
      echo json_encode(['status'=> 'error', 'message'=> 'Please fill in all required fields. ']);
       exit;
}

try {
    // SQL Injection saldırılarını önlemek için Prepared Statemets (Hazırlıklı İfadeler) kullanıyoruz
$sql = "INSERT INTO service_orders (customer_name, customer_email, company_name, project_details, selected_template, status) 
                VALUES (:name, :email, :company, :details, :template, 'pending')";   
 $stmt = $db->prepare($sql);
 $stmt->execute([
    ':name' => $customer_name,
    ':email'=> $customer_email,
    ':company'=>$company_name,
    ':details'=> $project_details,
    ':template'=> $selected_template

 ]);
       echo json_encode(['status' => 'success', 'message' => 'Your project request has been sent successfully! We will review it shortly.']);

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}