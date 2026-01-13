<?php
/**
 * Rumah Sakit API
 * CRUD operations for hospitals
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getHospitalById($conn, $_GET['id']);
        } else {
            getAllHospitals($conn);
        }
        break;
        
    case 'POST':
        createHospital($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updateHospital($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID rumah sakit tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteHospital($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID rumah sakit tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all hospitals
function getAllHospitals($conn) {
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    
    $sql = "SELECT * FROM rumah_sakit WHERE 1=1";
    
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (nama LIKE '%$search%' OR kota LIKE '%$search%' OR kode_rs LIKE '%$search%')";
    }
    
    $sql .= " ORDER BY nama ASC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $hospitals = [];
        while ($row = $result->fetch_assoc()) {
            $hospitals[] = $row;
        }
        sendResponse(true, 'Data rumah sakit berhasil diambil', $hospitals);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get hospital by ID
function getHospitalById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT * FROM rumah_sakit WHERE id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $hospital = $result->fetch_assoc();
        sendResponse(true, 'Data rumah sakit ditemukan', $hospital);
    } else {
        sendResponse(false, 'Rumah sakit tidak ditemukan', null, 404);
    }
}

// Create new hospital
function createHospital($conn) {
    $data = getJSONInput();
    
    $required = ['kode_rs', 'nama', 'alamat', 'no_telp'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $kode_rs = $conn->real_escape_string(sanitizeInput($data['kode_rs']));
    $nama = $conn->real_escape_string(sanitizeInput($data['nama']));
    $alamat = $conn->real_escape_string(sanitizeInput($data['alamat']));
    $kota = $conn->real_escape_string(sanitizeInput($data['kota'] ?? ''));
    $provinsi = $conn->real_escape_string(sanitizeInput($data['provinsi'] ?? ''));
    $no_telp = $conn->real_escape_string(sanitizeInput($data['no_telp']));
    $email = $conn->real_escape_string(sanitizeInput($data['email'] ?? ''));
    $tipe = $conn->real_escape_string($data['tipe'] ?? 'C');
    $akreditasi = $conn->real_escape_string($data['akreditasi'] ?? 'Belum Terakreditasi');
    $jumlah_tempat_tidur = (int)($data['jumlah_tempat_tidur'] ?? 0);
    $website = $conn->real_escape_string(sanitizeInput($data['website'] ?? ''));
    
    $sql = "INSERT INTO rumah_sakit (kode_rs, nama, alamat, kota, provinsi, no_telp, email, tipe, akreditasi, jumlah_tempat_tidur, website) 
            VALUES ('$kode_rs', '$nama', '$alamat', '$kota', '$provinsi', '$no_telp', '$email', '$tipe', '$akreditasi', $jumlah_tempat_tidur, '$website')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Rumah sakit berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update hospital
function updateHospital($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    // Check if hospital exists
    $checkSql = "SELECT id FROM rumah_sakit WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Rumah sakit tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['kode_rs'])) $updates[] = "kode_rs = '" . $conn->real_escape_string(sanitizeInput($data['kode_rs'])) . "'";
    if (isset($data['nama'])) $updates[] = "nama = '" . $conn->real_escape_string(sanitizeInput($data['nama'])) . "'";
    if (isset($data['alamat'])) $updates[] = "alamat = '" . $conn->real_escape_string(sanitizeInput($data['alamat'])) . "'";
    if (isset($data['kota'])) $updates[] = "kota = '" . $conn->real_escape_string(sanitizeInput($data['kota'])) . "'";
    if (isset($data['provinsi'])) $updates[] = "provinsi = '" . $conn->real_escape_string(sanitizeInput($data['provinsi'])) . "'";
    if (isset($data['no_telp'])) $updates[] = "no_telp = '" . $conn->real_escape_string(sanitizeInput($data['no_telp'])) . "'";
    if (isset($data['email'])) $updates[] = "email = '" . $conn->real_escape_string(sanitizeInput($data['email'])) . "'";
    if (isset($data['tipe'])) $updates[] = "tipe = '" . $conn->real_escape_string($data['tipe']) . "'";
    if (isset($data['akreditasi'])) $updates[] = "akreditasi = '" . $conn->real_escape_string($data['akreditasi']) . "'";
    if (isset($data['jumlah_tempat_tidur'])) $updates[] = "jumlah_tempat_tidur = " . (int)$data['jumlah_tempat_tidur'];
    if (isset($data['website'])) $updates[] = "website = '" . $conn->real_escape_string(sanitizeInput($data['website'])) . "'";
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE rumah_sakit SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Rumah sakit berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete hospital
function deleteHospital($conn, $id) {
    $id = (int)$id;
    
    // Check if hospital exists
    $checkSql = "SELECT id FROM rumah_sakit WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Rumah sakit tidak ditemukan', null, 404);
    }
    
    $sql = "DELETE FROM rumah_sakit WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Rumah sakit berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
