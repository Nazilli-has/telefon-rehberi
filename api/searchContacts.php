<?php
// api/searchContacts.php - Arama ve öneriler
require_once 'database.php';
require_once 'auth.php';

try {
    $conn = $db->getConnection();
    
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    $type = isset($_GET['type']) ? $_GET['type'] : 'search'; // 'search' veya 'suggest'
    
    if (empty($query)) {
        echo json_encode(['success' => true, 'data' => []]);
        exit;
    }
    
    // Türkçe karakterler için arama
    $searchQuery = '%' . addslashes($query) . '%';
    
    $sql = "SELECT id, ad_soyad, birim, grup, telefon1, telefon2, durum 
            FROM kisiler 
            WHERE deleted_at IS NULL 
            AND (ad_soyad LIKE ? OR birim LIKE ? OR grup LIKE ? OR telefon1 LIKE ? OR telefon2 LIKE ?)
            ORDER BY ad_soyad ASC";
    
    if ($type === 'suggest') {
        $sql .= ' LIMIT 10';
    } else {
        $sql .= ' LIMIT 100';
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Sorgu hazırlama hatası: ' . $conn->error);
    }
    
    $stmt->bind_param('sssss', $searchQuery, $searchQuery, $searchQuery, $searchQuery, $searchQuery);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $kisiler = [];
    
    while ($row = $result->fetch_assoc()) {
        $kisiler[] = $row;
    }
    
    if ($type === 'suggest') {
        // Öneriler için sadece ad, birim ve grup döndür
        $suggestions = [];
        foreach ($kisiler as $kisi) {
            $suggestions[] = [
                'id' => $kisi['id'],
                'label' => $kisi['ad_soyad'] . ' - ' . $kisi['birim'],
                'value' => $kisi['ad_soyad']
            ];
        }
        echo json_encode([
            'success' => true,
            'data' => $suggestions
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => $kisiler,
            'total' => count($kisiler)
        ]);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$db->close();
?>