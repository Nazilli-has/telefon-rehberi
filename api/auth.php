<?php
// api/auth.php - IP kontrolü ve yetkilendirme

function getUserIP() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        return $_SERVER['REMOTE_ADDR'];
    }
    return '0.0.0.0';
}

function isAuthorized() {
    $userIP = getUserIP();
    $yetkiliIpler = explode(',', YETKILI_IPLER);
    return in_array($userIP, $yetkiliIpler);
}

function logAction($action, $user_ip, $description = '') {
    $logFile = '../logs/actions.log';
    
    if (!is_dir('../logs')) {
        mkdir('../logs', 0755, true);
    }
    
    $logMessage = date('Y-m-d H:i:s') . " | IP: $user_ip | Action: $action | Description: $description\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}
?>