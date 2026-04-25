<?php
include "db.php";

// Read raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
if (!isset($data['shop_name'], $data['phone'], $data['password'])) {
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$shop_name = trim($data['shop_name']);
$phone     = trim($data['phone']);
$password  = $data['password'];

// Check if phone exists
$stmt = $conn->prepare("SELECT id FROM shops WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode([
        "status" => false,
        "message" => "Phone already registered"
    ]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert user
$stmt = $conn->prepare("INSERT INTO shops (shop_name, phone, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $shop_name, $phone, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Registration successful",
        "data" => [
            "shop_id" => $stmt->insert_id,
            "shop_name" => $shop_name,
            "phone" => $phone
        ]
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Registration failed"
    ]);
}
?>