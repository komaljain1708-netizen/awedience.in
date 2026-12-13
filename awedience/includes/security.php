<?php
/**
 * Security Helper Functions
 * Provides secure methods for database operations and password handling
 */

/**
 * Hash a password using PHP's password_hash function
 * @param string $password The plain text password
 * @return string The hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify a password against a hash
 * @param string $password The plain text password to verify
 * @param string $hash The hashed password from database
 * @return bool True if password matches, false otherwise
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Execute a prepared statement safely
 * @param mysqli $dbc Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Query parameters
 * @param string $types Parameter types (e.g., 'ss' for two strings)
 * @return mysqli_result|bool Result of query or false on error
 */
function executePreparedStatement($dbc, $query, $params = [], $types = '') {
    $stmt = $dbc->prepare($query);
    
    if (!$stmt) {
        error_log("Prepared Statement Error: " . $dbc->error);
        return false;
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        error_log("Execute Error: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    return $stmt->get_result();
}

/**
 * Get a single row from a prepared statement
 * @param mysqli $dbc Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Query parameters
 * @param string $types Parameter types
 * @return array|null Single row or null if not found
 */
function getRow($dbc, $query, $params = [], $types = '') {
    $result = executePreparedStatement($dbc, $query, $params, $types);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Execute an INSERT/UPDATE/DELETE query safely
 * @param mysqli $dbc Database connection
 * @param string $query SQL query with placeholders
 * @param array $params Query parameters
 * @param string $types Parameter types
 * @return bool True on success, false on failure
 */
function executeQuery($dbc, $query, $params = [], $types = '') {
    $stmt = $dbc->prepare($query);
    
    if (!$stmt) {
        error_log("Prepared Statement Error: " . $dbc->error);
        return false;
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        error_log("Execute Error: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $stmt->close();
    return true;
}

/**
 * Get last insert ID
 * @param mysqli $dbc Database connection
 * @return int Last inserted ID
 */
function getLastInsertId($dbc) {
    return $dbc->insert_id;
}

/**
 * Sanitize user input
 * @param string $input User input
 * @return string Trimmed and sanitized input
 */
function sanitizeInput($input) {
    return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
}
?>
