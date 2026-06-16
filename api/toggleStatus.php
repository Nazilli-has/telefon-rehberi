<?php
// api/toggleStatus.php - Aktif/Pasif durumu değiştirme (yetkili IP'ler için)
require_once 'database.php';
require_once 'auth.php';

header('Content-Type: application/json; charset=utf-8');

$userIP = getUserIP();

if (!isAuthorized()) {
    logAction('TOGGLE_STATUS_UNAUTHORIZED', $userIP, 'Yetkisiz erişim denemesi');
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
    $durum = isset($data['durum']) ? intval($data['durum']) : 0;
    
    if ($id <= 0) throw new Exception('Geçersiz ID');
    if ($durum !== 0 && $durum !== 1) throw new Exception('Geçersiz durum');
    
    $sql = "UPDATE kisiler SET durum = ?, updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Sorgu hazırlama hatası: ' . $conn->error);
    }
    
    $stmt->bind_param('ii', $durum, $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Durum değiştirme hatası: ' . $stmt->error);
    }
    
    if ($stmt->affected_rows === 0) {
        throw new Exception('Güncellenecek kayıt bulunamadı');
    }
    
    $durum_text = $durum == 1 ? 'Aktif' : 'Pasif';
    logAction('TOGGLE_STATUS', $userIP, "ID: $id, Yeni Durum: $durum_text");
    
    echo json_encode([
        'success' => true,
        'message' => 'Durum başarıyla değiştirildi',
        'durum' => $durum
    ]);
    
    $stmt->close();
    
} catch (Exception $e) {
    logAction('TOGGLE_STATUS_ERROR', $userIP, $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    http_response_code(400);
}

$db->close();
?>