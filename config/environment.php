<?php
/**
 * Environment Configuration Loader
 * Load environment variables from .env file
 */

class Environment {
    
    private static $loaded = false;
    private static $variables = [];
    
    /**
     * Load environment variables from .env file
     */
    public static function load($path = null) {
        if (self::$loaded) {
            return;
        }
        
        if ($path === null) {
            $path = dirname(__DIR__) . '/.env';
        }
        
        if (!file_exists($path)) {
            // Fallback ke default values jika .env tidak ada
            self::setDefaults();
            self::$loaded = true;
            return;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Skip comments
            if (strpos($line, '#') === 0) {
                continue;
            }
            
            // Parse key=value
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes
                if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                    (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                    $value = substr($value, 1, -1);
                }
                
                self::$variables[$key] = $value;
                
                // Set to $_ENV and putenv
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
        
        self::$loaded = true;
    }
    
    /**
     * Get environment variable
     */
    public static function get($key, $default = null) {
        self::load();
        
        // Check $_ENV first
        if (isset($_ENV[$key])) {
            return $_ENV[$key];
        }
        
        // Check getenv
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }
        
        // Check internal variables
        if (isset(self::$variables[$key])) {
            return self::$variables[$key];
        }
        
        return $default;
    }
    
    /**
     * Set default values if .env file doesn't exist
     */
    private static function setDefaults() {
        $defaults = [
            'DB_HOST' => 'localhost',
            'DB_USERNAME' => 'root',
            'DB_PASSWORD' => '',
            'DB_DATABASE' => 'finance_tracker',
            'DB_CHARSET' => 'utf8mb4',
            'APP_NAME' => 'Personal Finance Tracker',
            'APP_URL' => 'http://localhost/personal-finance-tracker',
            'APP_DEBUG' => 'true',
            'APP_TIMEZONE' => 'Asia/Jakarta',
            'APP_KEY' => 'default-key-change-in-production',
            'SESSION_LIFETIME' => '120',
            'SESSION_SECURE' => 'false',
            'SESSION_HTTPONLY' => 'true',
            'RATE_LIMIT_LOGIN' => '5',
            'RATE_LIMIT_REGISTER' => '3',
            'RATE_LIMIT_WINDOW' => '300',
            'MAX_UPLOAD_SIZE' => '5242880',
            'ALLOWED_FILE_TYPES' => 'jpg,jpeg,png,pdf'
        ];
        
        foreach ($defaults as $key => $value) {
            self::$variables[$key] = $value;
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
    
    /**
     * Check if environment is debug mode
     */
    public static function isDebug() {
        return self::get('APP_DEBUG', 'false') === 'true';
    }
    
    /**
     * Get database configuration
     */
    public static function getDatabaseConfig() {
        return [
            'host' => self::get('DB_HOST', 'localhost'),
            'username' => self::get('DB_USERNAME', 'root'),
            'password' => self::get('DB_PASSWORD', ''),
            'database' => self::get('DB_DATABASE', 'finance_tracker'),
            'charset' => self::get('DB_CHARSET', 'utf8mb4')
        ];
    }
    
    /**
     * Get session configuration
     */
    public static function getSessionConfig() {
        return [
            'lifetime' => (int) self::get('SESSION_LIFETIME', 120),
            'secure' => self::get('SESSION_SECURE', 'false') === 'true',
            'httponly' => self::get('SESSION_HTTPONLY', 'true') === 'true'
        ];
    }
    
    /**
     * Get rate limiting configuration
     */
    public static function getRateLimitConfig() {
        return [
            'login_attempts' => (int) self::get('RATE_LIMIT_LOGIN', 5),
            'register_attempts' => (int) self::get('RATE_LIMIT_REGISTER', 3),
            'time_window' => (int) self::get('RATE_LIMIT_WINDOW', 300)
        ];
    }
}

// Auto-load environment on include
Environment::load();
?>
