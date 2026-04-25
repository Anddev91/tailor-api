<?php
include "db.php";

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['phone'], $data['password'])) {
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$phone    = trim($data['phone']);
$password = $data['password'];

// Fetch user
$stmt = $conn->prepare("SELECT id, shop_name, password FROM shops WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => false,
        "message" => "Shop not found"
    ]);
    exit;
}

$user = $result->fetch_assoc();

// Verify password
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        "status" => false,
        "message" => "Invalid password"
    ]);
    exit;
}

// Success response
echo json_encode([
    "status" => true,
    "message" => "Login successful",
    "data" => [
        "shop_id" => $user['id'],
        "shop_name" => $user['shop_name']
    ]
]);
?>