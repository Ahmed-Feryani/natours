<?php
// Start output buffering to prevent accidental output before JSON
ob_start();

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400);
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

// Autoload classes
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize Database connection with error handling
try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Initialize core classes
    $user = new User($db);
    $auth = new Auth($db, $user);
    $tour = new Tour($db);
    $booking = new Booking($db);
    $review = new Review($db);
} catch (Exception $e) {
    // If initialization fails, log it and return error
    error_log('Config initialization error: ' . $e->getMessage());
    // Set JSON header for error response
    ob_end_clean();
    header('Content-Type: application/json');
    exit(json_encode(['success' => false, 'message' => 'System error. Please try again.']));
}

// Custom error handler to prevent HTML error display
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("$errno: $errstr in $errfile on line $errline");
    // Don't stop execution for warnings, just log them
    return true;
});

// Shutdown handler to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && ($error['type'] === E_ERROR || $error['type'] === E_PARSE || $error['type'] === E_CORE_ERROR)) {
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'A system error occurred. Please try again.'
        ]);
    }
});

// Legacy helper functions for backward compatibility
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function get_user_role() {
    return $_SESSION['user_role'] ?? 'user';
}

function require_login() {
    if (!is_logged_in()) {
        // Check if this is an API request
        if (strpos($_SERVER['REQUEST_URI'], '/php/') !== false) {
            json_response(false, 'Please log in first');
        } else {
            header('Location: login.php');
            exit();
        }
    }
}

function require_admin() {
    require_login();
    if (get_user_role() !== 'admin') {
        json_response(false, 'Admin access required');
        exit();
    }
}

// JSON response helper function
function json_response($success, $message, $data = null) {
    // Clear any buffered output to prevent HTML errors from appearing
    ob_end_clean();
    
    $response = [
        'success' => $success,
        'message' => $message
    ];

    if ($data !== null) {
        $response['data'] = $data;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
