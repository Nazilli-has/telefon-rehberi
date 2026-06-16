<?php
// api/updateContact.php - Kişi güncelleme (yetkili IP'ler için)
require_once 'database.php';
require_once 'auth.php';

header('Content-Type: application/json; charset=utf-8');

$userIP = getUserIP();

if (!isAuthorized()) {
    logAction('UPDATE_CONTACT_UNAUTHORIZED', $userIP, 'Yetkisiz erişim denemesi');
    echo json_encode([
        'success' => false,
        'message' => 'Yetkilendirme hatası. IP adresiniz: ' . $userIP
    ]);
    http_response_code(403);
    exit;
}

try {
    $conn = $db->getConnection();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        throw new Exception('Geçersiz JSON verisi');
    }
    
    $id = isset($data['id']) ? intval($data['id']) : 0;
    $ad_soyad = isset($data['ad_soyad']) ? trim($data['ad_soyad']) : '';
    $birim = isset($data['birim']) ? trim($data['birim']) : '';
    $grup = isset($data['grup']) ? trim($data['grup']) : 'Diğer';
    $telefon1 = isset($data['telefon1']) ? trim($data['telefon1']) : '';
    $telefon2 = isset($data['telefon2']) ? trim($data['telefon2']) : NULL;
    
    if ($id <= 0) throw new Exception('Geçersiz ID');
    if (empty($ad_soyad)) throw new Exception('Ad Soyad gereklidir');
    if (empty($birim)) throw new Exception('Birim gereklidir');
    if (empty($telefon1)) throw new Exception('Telefon 1 gereklidir');
    
    $sql = "UPDATE kisiler SET ad_soyad = ?, birim = ?, grup = ?, telefon1 = ?, telefon2 = ?, updated_at = NOW() 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Sorgu hazırlama hatası: ' . $conn->error);
    }
    
    $stmt->bind_param('ssssi', $ad_soyad, $birim, $grup, $telefon1, $telefon2, $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Güncelleme hatası: ' . $stmt->error);
    }
    
    if ($stmt->affected_rows === 0) {
        throw new Exception('Güncellenecek kayıt bulunamadı');
    }
    
    logAction('UPDATE_CONTACT', $userIP, "ID: $id, Ad: $ad_soyad, Birim: $birim");
    
    echo json_encode([
        'success' => true,
        'message' => 'Kişi başarıyla güncellendi'
    ]);
    
    $stmt->close();
    
} catch (Exception $e) {
    logAction('UPDATE_CONTACT_ERROR', $userIP, $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    http_response_code(400);
}

$db->close();
?>