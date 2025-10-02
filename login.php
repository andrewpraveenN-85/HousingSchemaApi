<?php
header("Content-Type: application/json");

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

// Define manual admin credentials
$adminEmail = "admin@example.com";
$adminPassword = "123456"; // plain password

// Check credentials
if ($email === $adminEmail && $password === $adminPassword) {
    echo json_encode([
        "success" => true,
        "message" => "Login successful",
        "user" => [
            "name" => "System Admin",
            "role" => "Admin",
            "email" => $adminEmail
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email or password"
    ]);
}
?>
