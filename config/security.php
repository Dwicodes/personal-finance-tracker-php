<?php
/**
 * Security Helper Functions
 * Berisi fungsi-fungsi untuk keamanan aplikasi
 */

// Mulai session dengan pengaturan keamanan
function secure_session_start() {
    // Pengaturan session yang lebih aman
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set ke 1 jika menggunakan HTTPS
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Regenerate session ID secara berkala untuk mencegah session hijacking
    if (!isset($_SESSION['last_regeneration'])) {
        $_SESSION['last_regeneration'] = time();
    } else if (time() - $_SESSION['last_regeneration'] > 300) { // 5 menit
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Fungsi untuk validasi input
function validate_input($data, $type = 'string', $max_length = null) {
    $data = trim($data);
    
    switch ($type) {
        case 'string':
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
            break;
        case 'email':
            $data = filter_var($data, FILTER_VALIDATE_EMAIL);
            break;
        case 'int':
            $data = filter_var($data, FILTER_VALIDATE_INT);
            break;
        case 'float':
            $data = filter_var($data, FILTER_VALIDATE_FLOAT);
            break;
        case 'date':
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
                return false;
            }
            break;
    }
    
    if ($max_length && strlen($data) > $max_length) {
        return false;
    }
    
    return $data;
}

// Fungsi untuk mencegah CSRF
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Fungsi untuk rate limiting sederhana
function check_rate_limit($action, $limit = 5, $time_window = 300) {
    $key = $action . '_' . $_SERVER['REMOTE_ADDR'];
    
    if (!isset($_SESSION['rate_limit'][$key])) {
        $_SESSION['rate_limit'][$key] = [
            'count' => 1,
            'first_attempt' => time()
        ];
        return true;
    }
    
    $data = $_SESSION['rate_limit'][$key];
    
    // Reset jika sudah melewati time window
    if (time() - $data['first_attempt'] > $time_window) {
        $_SESSION['rate_limit'][$key] = [
            'count' => 1,
            'first_attempt' => time()
        ];
        return true;
    }
    
    // Tambah counter
    $_SESSION['rate_limit'][$key]['count']++;
    
    // Cek apakah sudah melewati limit
    return $_SESSION['rate_limit'][$key]['count'] <= $limit;
}

// Fungsi untuk sanitasi output
function safe_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Fungsi untuk validasi file upload (jika nanti ditambahkan)
function validate_file_upload($file, $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'], $max_size = 5242880) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return false;
    }
    
    if ($file['size'] > $max_size) {
        return false;
    }
    
    return true;
}

// Fungsi untuk log aktivitas (untuk audit trail)
function log_activity($user_id, $action, $details = '') {
    global $conn;
    
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, details, ip_address, user_agent, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("issss", $user_id, $action, $details, $ip_address, $user_agent);
    $stmt->execute();
}
?>
