<?php
header("Content-Type: application/json");

// DB connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "housingscheme";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "DB connection failed"]));
}

// Read input
$input = json_decode(file_get_contents("php://input"), true);
$houseNo = trim($input['houseNo'] ?? '');
$HouseOwneId = $input['HouseOwneId'] ?? null;
$password = trim($input['house_password'] ?? '');

if (!$houseNo || !$password) {
    echo json_encode(["success" => false, "message" => "HouseNo and password required"]);
    exit;
}

// Check if house already exists
$stmt = $conn->prepare("SELECT houseNo FROM houses WHERE houseNo = ?");
$stmt->bind_param("s", $houseNo);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "House already exists"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert house
$stmt = $conn->prepare("INSERT INTO houses (houseNo, HouseOwneId, house_password) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $houseNo, $HouseOwneId, $hashedPassword);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "House created successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to create house"]);
}

$stmt->close();
$conn->close();
?>
