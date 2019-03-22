<?php
/**
 * Error Handler
 * Custom error handling untuk aplikasi
 */

class ErrorHandler {
    
    /**
     * Setup error handler
     */
    public static function init() {
        // Set custom error handler
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        
        // Register shutdown function untuk fatal errors
        register_shutdown_function([self::class, 'handleShutdown']);
    }
    
    /**
     * Handle PHP errors
     */
    public static function handleError($severity, $message, $file, $line) {
        if (!(error_reporting() & $severity)) {
            return false;
        }
        
        $error = [
            'type' => 'error',
            'severity' => $severity,
            'message' => $message,
            'file' => $file,
            'line' => $line,
            'timestamp' => date('Y-m-d H:i:s'),
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ];
        
        self::logError($error);
        
        if (Environment::isDebug()) {
            echo "<div style='background: #ffebee; color: #c62828; padding: 10px; margin: 10px 0; border-left: 4px solid #c62828;'>";
            echo "<strong>Error:</strong> {$message} in <strong>{$file}</strong> on line <strong>{$line}</strong>";
            echo "</div>";
        }
        
        return true;
    }
    
    /**
     * Handle uncaught exceptions
     */
    public static function handleException($exception) {
        $error = [
            'type' => 'exception',
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'timestamp' => date('Y-m-d H:i:s'),
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ];
        
        self::logError($error);
        
        if (Environment::isDebug()) {
            echo "<div style='background: #ffebee; color: #c62828; padding: 15px; margin: 10px 0; border-left: 4px solid #c62828;'>";
            echo "<h3>Uncaught Exception</h3>";
            echo "<p><strong>Message:</strong> " . $exception->getMessage() . "</p>";
            echo "<p><strong>File:</strong> " . $exception->getFile() . "</p>";
            echo "<p><strong>Line:</strong> " . $exception->getLine() . "</p>";
            echo "<details><summary>Stack Trace</summary><pre>" . $exception->getTraceAsString() . "</pre></details>";
            echo "</div>";
        } else {
            http_response_code(500);
            include __DIR__ . '/../pages/error.php';
        }
    }
    
    /**
     * Handle fatal errors
     */
    public static function handleShutdown() {
        $error = error_get_last();
        
        if ($error && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
            $errorData = [
                'type' => 'fatal',
                'message' => $error['message'],
                'file' => $error['file'],
                'line' => $error['line'],
                'timestamp' => date('Y-m-d H:i:s'),
                'url' => $_SERVER['REQUEST_URI'] ?? '',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ];
            
            self::logError($errorData);
            
            if (!Environment::isDebug()) {
                http_response_code(500);
                include __DIR__ . '/../pages/error.php';
            }
        }
    }
    
    /**
     * Log error to file
     */
    private static function logError($error) {
        $logDir = dirname(__DIR__) . '/logs';
        
        // Create logs directory if it doesn't exist
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/error-' . date('Y-m-d') . '.log';
        $logEntry = json_encode($error) . "\n";
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Log custom message
     */
    public static function log($message, $level = 'info', $context = []) {
        $logDir = dirname(__DIR__) . '/logs';
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/app-' . date('Y-m-d') . '.log';
        
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'level' => $level,
            'message' => $message,
            'context' => $context,
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ];
        
        $logLine = json_encode($logEntry) . "\n";
        file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Helper methods for different log levels
     */
    public static function info($message, $context = []) {
        self::log($message, 'info', $context);
    }
    
    public static function warning($message, $context = []) {
        self::log($message, 'warning', $context);
    }
    
    public static function error($message, $context = []) {
        self::log($message, 'error', $context);
    }
    
    public static function debug($message, $context = []) {
        if (Environment::isDebug()) {
            self::log($message, 'debug', $context);
        }
    }
}

// Initialize error handler
ErrorHandler::init();
?>
