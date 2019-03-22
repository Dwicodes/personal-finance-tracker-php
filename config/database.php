<?php
// Load environment configuration
require_once __DIR__ . '/environment.php';
require_once __DIR__ . '/error_handler.php';

// Get database configuration from environment
$config = Environment::getDatabaseConfig();

$host     = $config['host'];
$username = $config['username'];
$password = $config['password'];
$database = $config['database'];
$charset  = $config['charset'];

try {
    // Membuat koneksi dengan error handling yang lebih baik
    $conn = new mysqli($host, $username, $password, $database);
    
    // Set charset
    $conn->set_charset($charset);
    
    // Cek koneksi
    if ($conn->connect_error) {
        throw new Exception("Koneksi gagal: " . $conn->connect_error);
    }
    
    // Set timezone
    $timezone = Environment::get('APP_TIMEZONE', 'Asia/Jakarta');
    date_default_timezone_set($timezone);
    
    ErrorHandler::info('Database connection established', ['host' => $host, 'database' => $database]);
    
} catch (Exception $e) {
    // Log error
    ErrorHandler::error('Database connection failed', [
        'error' => $e->getMessage(),
        'host' => $host,
        'database' => $database
    ]);
    
    if (Environment::isDebug()) {
        die("Database connection error: " . $e->getMessage());
    } else {
        die("Maaf, terjadi kesalahan koneksi database. Silakan coba lagi nanti.");
    }
}

// Set error reporting berdasarkan environment
if (!Environment::isDebug()) {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
?>
