<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Include the database connection file
require_once 'includes/database.php'; // Adjust path if necessary, assuming includes/ is relative to this script

// Function to handle the response and exit
function sendResponse($success, $message, $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

// Check for POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(false, "Invalid request method.", 405);
}

// Get the raw JSON data from the request body
$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

if (!isset($data['email'])) {
    sendResponse(false, "Email is missing from request.", 400);
}

$email = $data['email'];

// Basic validation and sanitization
$email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(false, "Invalid email format.", 400);
}

// Global variable $pdo is available after including database.php
global $pdo; 

try {
    // 1. Prepare the SQL Statement to prevent SQL Injection
    // We use a prepared statement to securely insert the email and current timestamp
    $stmt = $pdo->prepare("INSERT INTO newsletter (email, subscription_date) VALUES (:email, NOW())");
    $stmt->bindParam(':email', $email);

    // 2. Execute the statement
    $stmt->execute();

    // 3. Send success response
    sendResponse(true, "You are successfully subscribed! Welcome to our kitchen.", 200);

} catch (PDOException $e) {
    // Check for duplicate entry error (common MySQL error code '23000' for unique constraint violation)
    if ($e->getCode() == '23000') {
        sendResponse(true, "You are already subscribed. Thank you!", 200);
    } else {
        // Log error for internal tracking (e.g., connection failure, table error)
        error_log("Database Subscription Error: " . $e->getMessage());
        // Send a generic error message to the client
        sendResponse(false, "An unexpected error occurred during subscription. Please try again later.", 500);
    }
} catch (Exception $e) {
    // Catch other general errors
    error_log("General Subscription Error: " . $e->getMessage());
    sendResponse(false, "A system error prevented subscription.", 500);
}

// No need to close PDO connection explicitly as it will close when script finishes
?>
