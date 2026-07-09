<?php
// 1. Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Database Credentials
$db_host = 'dukabora';
$db_user = 'dukabora';
$db_pass = 'Admin@12345';
$db_name = 'dukabora';

// 3. Custom Error Handling Function
function log_and_show_error($user_message, $technical_details) {
    $log_message = date('Y-m-d H:i:s') . " - DUKA BORA ERROR: " . $technical_details . "\n";
    error_log($log_message);

    die("
        <div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>
            <h2 style='color: #ef4444;'>⚠️ System Error</h2>
            <p>" . htmlspecialchars($user_message) . "</p>
            <p style='color: #666; font-size: 0.9em;'>The technical details have been logged for our team to fix.</p>
        </div>
    ");
}

mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);

// 5. The Bulletproof Connection Block
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    
} catch (Exception $e) {
    log_and_show_error(
        "We are currently experiencing database issues. Please check back in a few minutes.", 
        $e->getMessage()
    );
}

// 6. Reusable function to sanitize user inputs
function safe_input($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}
?>