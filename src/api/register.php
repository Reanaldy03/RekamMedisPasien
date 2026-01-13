<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = getJSONInput();
    
    // Validate required fields
    $required = ['username', 'password', 'nama', 'email'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    // Sanitize input
    $username = $conn->real_escape_string(sanitizeInput($data['username']));
    $nama = $conn->real_escape_string(sanitizeInput($data['nama']));
    $email = $conn->real_escape_string(sanitizeInput($data['email']));
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // Default role is staff (or user choice if desired, but safer to default to staff/member)
    // For this app, let's allow 'staff' or 'dokter' if passed, otherwise default to 'staff'
    // Usually admin role should not be registerable publicly
    $role = isset($data['role']) ? $conn->real_escape_string($data['role']) : 'staff';
    if (!in_array($role, ['staff', 'dokter'])) {
        $role = 'staff';
    }

    // Check if username or email already exists
    $checkSql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $checkResult = $conn->query($checkSql);
    
    if ($checkResult && $checkResult->num_rows > 0) {
        sendResponse(false, 'Username atau Email sudah terdaftar', null, 400);
    }
    
    // Insert new user
    $sql = "INSERT INTO users (username, password, nama, email, role) 
            VALUES ('$username', '$password', '$nama', '$email', '$role')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Registrasi berhasil', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Database Error: ' . $conn->error, null, 500);
    }

} else {
    sendResponse(false, 'Method not allowed', null, 405);
}

$conn->close();
?>
