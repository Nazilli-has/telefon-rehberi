<?php
// api/getContacts.php - Rehberi listele
require_once 'database.php';

try {
    $conn = $db->getConnection();
    
    $sql = "SELECT id, ad_soyad, birim, grup, telefon1, telefon2, durum, created_at, updated_at 
            FROM kisiler 
            WHERE deleted_at IS NULL 
            ORDER BY ad_soyad ASC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception('Sorgu hatası: ' . $conn->error);
    }
    
    $kisiler = [];
    while ($row = $result->fetch_assoc()) {
        $kisiler[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $kisiler,
        'total' => count($kisiler)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$db->close();
?>