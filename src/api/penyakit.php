<?php
/**
 * Penyakit API
 * CRUD operations for diseases (master data with ICD codes)
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getDiseaseById($conn, $_GET['id']);
        } else {
            getAllDiseases($conn);
        }
        break;
        
    case 'POST':
        createDisease($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updateDisease($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID penyakit tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteDisease($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID penyakit tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all diseases
function getAllDiseases($conn) {
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    $kategori = isset($_GET['kategori']) ? sanitizeInput($_GET['kategori']) : '';
    
    $sql = "SELECT * FROM penyakit WHERE 1=1";
    
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (nama_penyakit LIKE '%$search%' OR kode_icd LIKE '%$search%')";
    }
    
    if (!empty($kategori)) {
        $kategori = $conn->real_escape_string($kategori);
        $sql .= " AND kategori LIKE '%$kategori%'";
    }
    
    $sql .= " ORDER BY kode_icd ASC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $diseases = [];
        while ($row = $result->fetch_assoc()) {
            $diseases[] = $row;
        }
        sendResponse(true, 'Data penyakit berhasil diambil', $diseases);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get disease by ID
function getDiseaseById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT * FROM penyakit WHERE id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $disease = $result->fetch_assoc();
        sendResponse(true, 'Data penyakit ditemukan', $disease);
    } else {
        sendResponse(false, 'Penyakit tidak ditemukan', null, 404);
    }
}

// Create new disease
function createDisease($conn) {
    $data = getJSONInput();
    
    $required = ['kode_icd', 'nama_penyakit'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $kode_icd = $conn->real_escape_string(sanitizeInput($data['kode_icd']));
    $nama_penyakit = $conn->real_escape_string(sanitizeInput($data['nama_penyakit']));
    $kategori = $conn->real_escape_string(sanitizeInput($data['kategori'] ?? ''));
    $deskripsi = $conn->real_escape_string(sanitizeInput($data['deskripsi'] ?? ''));
    $gejala_umum = $conn->real_escape_string(sanitizeInput($data['gejala_umum'] ?? ''));
    $penanganan_umum = $conn->real_escape_string(sanitizeInput($data['penanganan_umum'] ?? ''));
    
    $sql = "INSERT INTO penyakit (kode_icd, nama_penyakit, kategori, deskripsi, gejala_umum, penanganan_umum) 
            VALUES ('$kode_icd', '$nama_penyakit', '$kategori', '$deskripsi', '$gejala_umum', '$penanganan_umum')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Penyakit berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update disease
function updateDisease($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    $checkSql = "SELECT id FROM penyakit WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Penyakit tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['kode_icd'])) $updates[] = "kode_icd = '" . $conn->real_escape_string(sanitizeInput($data['kode_icd'])) . "'";
    if (isset($data['nama_penyakit'])) $updates[] = "nama_penyakit = '" . $conn->real_escape_string(sanitizeInput($data['nama_penyakit'])) . "'";
    if (isset($data['kategori'])) $updates[] = "kategori = '" . $conn->real_escape_string(sanitizeInput($data['kategori'])) . "'";
    if (isset($data['deskripsi'])) $updates[] = "deskripsi = '" . $conn->real_escape_string(sanitizeInput($data['deskripsi'])) . "'";
    if (isset($data['gejala_umum'])) $updates[] = "gejala_umum = '" . $conn->real_escape_string(sanitizeInput($data['gejala_umum'])) . "'";
    if (isset($data['penanganan_umum'])) $updates[] = "penanganan_umum = '" . $conn->real_escape_string(sanitizeInput($data['penanganan_umum'])) . "'";
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE penyakit SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Penyakit berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete disease
function deleteDisease($conn, $id) {
    $id = (int)$id;
    
    $checkSql = "SELECT id FROM penyakit WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Penyakit tidak ditemukan', null, 404);
    }
    
    $sql = "DELETE FROM penyakit WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Penyakit berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
