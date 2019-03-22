<?php
/**
 * Validation Helper Functions
 * Berisi fungsi-fungsi validasi input
 */

class Validator {
    
    private $errors = [];
    
    /**
     * Validasi field yang wajib diisi
     */
    public function required($field, $value, $message = null) {
        if (empty(trim($value))) {
            $this->errors[$field] = $message ?: "Field {$field} wajib diisi";
        }
        return $this;
    }
    
    /**
     * Validasi panjang minimal string
     */
    public function minLength($field, $value, $min, $message = null) {
        if (strlen(trim($value)) < $min) {
            $this->errors[$field] = $message ?: "Field {$field} minimal {$min} karakter";
        }
        return $this;
    }
    
    /**
     * Validasi panjang maksimal string
     */
    public function maxLength($field, $value, $max, $message = null) {
        if (strlen(trim($value)) > $max) {
            $this->errors[$field] = $message ?: "Field {$field} maksimal {$max} karakter";
        }
        return $this;
    }
    
    /**
     * Validasi format email
     */
    public function email($field, $value, $message = null) {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?: "Format email tidak valid";
        }
        return $this;
    }
    
    /**
     * Validasi angka
     */
    public function numeric($field, $value, $message = null) {
        if (!is_numeric($value)) {
            $this->errors[$field] = $message ?: "Field {$field} harus berupa angka";
        }
        return $this;
    }
    
    /**
     * Validasi angka positif
     */
    public function positive($field, $value, $message = null) {
        if (!is_numeric($value) || $value <= 0) {
            $this->errors[$field] = $message ?: "Field {$field} harus berupa angka positif";
        }
        return $this;
    }
    
    /**
     * Validasi format tanggal
     */
    public function date($field, $value, $message = null) {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            $this->errors[$field] = $message ?: "Format tanggal tidak valid (YYYY-MM-DD)";
        }
        return $this;
    }
    
    /**
     * Validasi tanggal tidak boleh di masa depan
     */
    public function notFuture($field, $value, $message = null) {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        $today = new DateTime();
        
        if ($date && $date > $today) {
            $this->errors[$field] = $message ?: "Tanggal tidak boleh di masa depan";
        }
        return $this;
    }
    
    /**
     * Validasi pattern regex
     */
    public function pattern($field, $value, $pattern, $message = null) {
        if (!preg_match($pattern, $value)) {
            $this->errors[$field] = $message ?: "Format {$field} tidak valid";
        }
        return $this;
    }
    
    /**
     * Validasi nilai ada dalam array pilihan
     */
    public function inArray($field, $value, $array, $message = null) {
        if (!in_array($value, $array)) {
            $this->errors[$field] = $message ?: "Nilai {$field} tidak valid";
        }
        return $this;
    }
    
    /**
     * Validasi konfirmasi password
     */
    public function confirmed($field, $value, $confirmValue, $message = null) {
        if ($value !== $confirmValue) {
            $this->errors[$field] = $message ?: "Konfirmasi password tidak sama";
        }
        return $this;
    }
    
    /**
     * Validasi unik di database
     */
    public function unique($field, $value, $table, $column, $excludeId = null, $message = null) {
        global $conn;
        
        $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
        $params = [$value];
        $types = "s";
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
            $types .= "i";
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            $this->errors[$field] = $message ?: "{$field} sudah digunakan";
        }
        
        return $this;
    }
    
    /**
     * Cek apakah ada error
     */
    public function fails() {
        return !empty($this->errors);
    }
    
    /**
     * Cek apakah validasi sukses
     */
    public function passes() {
        return empty($this->errors);
    }
    
    /**
     * Get semua error
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get error untuk field tertentu
     */
    public function getError($field) {
        return isset($this->errors[$field]) ? $this->errors[$field] : null;
    }
    
    /**
     * Get error pertama
     */
    public function getFirstError() {
        return !empty($this->errors) ? array_values($this->errors)[0] : null;
    }
    
    /**
     * Reset errors
     */
    public function reset() {
        $this->errors = [];
        return $this;
    }
}

/**
 * Helper function untuk membuat instance validator baru
 */
function validator() {
    return new Validator();
}

/**
 * Sanitasi input umum
 */
function sanitize($input, $type = 'string') {
    if (is_array($input)) {
        return array_map(function($item) use ($type) {
            return sanitize($item, $type);
        }, $input);
    }
    
    switch ($type) {
        case 'string':
            return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        case 'int':
            return (int) $input;
        case 'float':
            return (float) $input;
        case 'email':
            return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
        case 'url':
            return filter_var(trim($input), FILTER_SANITIZE_URL);
        default:
            return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Validasi CSRF token
 */
function validateCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generate CSRF token untuk form
 */
function csrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Generate CSRF input field untuk form
 */
function csrfField() {
    $token = csrfToken();
    return "<input type='hidden' name='csrf_token' value='{$token}'>";
}
?>
