<?php
// api/addContact.php - Yeni kişi ekleme (yetkili IP'ler için)
require_once 'database.php';
require_once 'auth.php';

header('Content-Type: application/json; charset=utf-8');

$userIP = getUserIP();

if (!isAuthorized()) {
    logAction('ADD_CONTACT_UNAUTHORIZED', $userIP, 'Yetkisiz erişim denemesi');
    echo json_encode([
        'success' => false,
        'message' => 'Yetkilendirme hatası. IP adresiniz: ' . $userIP
    ]);
    http_response_code(403);
    exit;
}

try {
    $conn = $db->getConnection();
    
    // POST verilerini al
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        throw new Exception('Geçersiz JSON verisi');
    }
    
    $ad_soyad = isset($data['ad_soyad']) ? trim($data['ad_soyad']) : '';
    $birim = isset($data['birim']) ? trim($data['birim']) : '';
    $grup = isset($data['grup']) ? trim($data['grup']) : 'Diğer';
    $telefon1 = isset($data['telefon1']) ? trim($data['telefon1']) : '';
    $telefon2 = isset($data['telefon2']) ? trim($data['telefon2']) : NULL;
    
    // Validasyon
    if (empty($ad_soyad)) throw new Exception('Ad Soyad gereklidir');
    if (empty($birim)) throw new Exception('Birim gereklidir');
    if (empty($telefon1)) throw new Exception('Telefon 1 gereklidir');
    
    $sql = "INSERT INTO kisiler (ad_soyad, birim, grup, telefon1, telefon2, durum, created_at, updated_at, ekleyen_ip) 
            VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW(), ?)";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Sorgu hazırlama hatası: ' . $conn->error);
    }
    
    $stmt->bind_param('ssssss', $ad_soyad, $birim, $grup, $telefon1, $telefon2, $userIP);
    
    if (!$stmt->execute()) {
        throw new Exception('Kayıt eklenirken hata: ' . $stmt->error);
    }
    
    $new_id = $stmt->insert_id;
    logAction('ADD_CONTACT', $userIP, "Ad: $ad_soyad, Birim: $birim, Tel: $telefon1");
    
    echo json_encode([
        'success' => true,
        'message' => 'Kişi başarıyla eklendi',
        'id' => $new_id
    ]);
    
    $stmt->close();
    
} catch (Exception $e) {
    logAction('ADD_CONTACT_ERROR', $userIP, $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    http_response_code(400);
}

$db->close();
?>