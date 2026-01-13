<?php
/**
 * Authentication API
 * Login and user management
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

$request_uri = $_SERVER['REQUEST_URI'];

// Route handling
if ($method === 'POST') {
    // If POST request comes directly to auth.php, treat it as login
    login($conn);
} elseif (strpos($request_uri, '/register') !== false) {
    if ($method === 'POST') {
        register($conn);
    } else {
        sendResponse(false, 'Method not allowed', null, 405);
    }
} elseif (strpos($request_uri, '/user') !== false) {
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            getUserById($conn, $_GET['id']);
        } else {
            getAllUsers($conn);
        }
    } else {
        sendResponse(false, 'Method not allowed', null, 405);
    }
} else {
    // For GET requests or other methods
    sendResponse(false, 'Invalid endpoint or method', null, 404);
}

// Login function
function login($conn) {
    $data = getJSONInput();
    
    if (!isset($data['username']) || !isset($data['password'])) {
        sendResponse(false, 'Username dan password harus diisi', null, 400);
    }
    
    $username = $conn->real_escape_string(sanitizeInput($data['username']));
    $password = $data['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password (using password_verify for hashed passwords)
        if (password_verify($password, $user['password'])) {
            // Remove password from response
            unset($user['password']);
            
            // Generate simple token (in production, use JWT)
            $token = base64_encode($user['id'] . ':' . time());
            
            sendResponse(true, 'Login berhasil', [
                'user' => $user,
                'token' => $token
            ]);
        } else {
            sendResponse(false, 'Username atau password salah', null, 401);
        }
    } else {
        sendResponse(false, 'Username atau password salah', null, 401);
    }
}

// Register function
function register($conn) {
    $data = getJSONInput();
    
    $required = ['username', 'password', 'nama', 'email'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $username = $conn->real_escape_string(sanitizeInput($data['username']));
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $nama = $conn->real_escape_string(sanitizeInput($data['nama']));
    $email = $conn->real_escape_string(sanitizeInput($data['email']));
    $role = $conn->real_escape_string($data['role'] ?? 'staff');
    
    // Check if username already exists
    $checkSql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $checkResult = $conn->query($checkSql);
    
    if ($checkResult && $checkResult->num_rows > 0) {
        sendResponse(false, 'Username atau email sudah terdaftar', null, 400);
    }
    
    $sql = "INSERT INTO users (username, password, nama, email, role) 
            VALUES ('$username', '$password', '$nama', '$email', '$role')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Registrasi berhasil', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get all users
function getAllUsers($conn) {
    $sql = "SELECT id, username, nama, email, role, created_at FROM users ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        sendResponse(true, 'Data user berhasil diambil', $users);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get user by ID
function getUserById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT id, username, nama, email, role, created_at FROM users WHERE id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        sendResponse(true, 'Data user ditemukan', $user);
    } else {
        sendResponse(false, 'User tidak ditemukan', null, 404);
    }
}

$conn->close();
?>
