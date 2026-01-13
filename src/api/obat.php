<?php
/**
 * Obat API
 * CRUD operations for medications (master data with stock management)
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getMedicationById($conn, $_GET['id']);
        } else {
            getAllMedications($conn);
        }
        break;
        
    case 'POST':
        createMedication($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updateMedication($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID obat tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteMedication($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID obat tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all medications
function getAllMedications($conn) {
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    $jenis = isset($_GET['jenis']) ? sanitizeInput($_GET['jenis']) : '';
    $kategori = isset($_GET['kategori']) ? sanitizeInput($_GET['kategori']) : '';
    $low_stock = isset($_GET['low_stock']) && $_GET['low_stock'] === 'true';
    
    $sql = "SELECT * FROM obat WHERE 1=1";
    
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (nama_obat LIKE '%$search%' OR kode_obat LIKE '%$search%' OR nama_generik LIKE '%$search%')";
    }
    
    if (!empty($jenis)) {
        $jenis = $conn->real_escape_string($jenis);
        $sql .= " AND jenis = '$jenis'";
    }
    
    if (!empty($kategori)) {
        $kategori = $conn->real_escape_string($kategori);
        $sql .= " AND kategori LIKE '%$kategori%'";
    }
    
    if ($low_stock) {
        $sql .= " AND stok <= stok_minimum";
    }
    
    $sql .= " ORDER BY nama_obat ASC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $medications = [];
        while ($row = $result->fetch_assoc()) {
            $medications[] = $row;
        }
        sendResponse(true, 'Data obat berhasil diambil', $medications);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get medication by ID
function getMedicationById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT * FROM obat WHERE id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $medication = $result->fetch_assoc();
        sendResponse(true, 'Data obat ditemukan', $medication);
    } else {
        sendResponse(false, 'Obat tidak ditemukan', null, 404);
    }
}

// Create new medication
function createMedication($conn) {
    $data = getJSONInput();
    
    $required = ['kode_obat', 'nama_obat', 'jenis'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $kode_obat = $conn->real_escape_string(sanitizeInput($data['kode_obat']));
    $nama_obat = $conn->real_escape_string(sanitizeInput($data['nama_obat']));
    $nama_generik = $conn->real_escape_string(sanitizeInput($data['nama_generik'] ?? ''));
    $jenis = $conn->real_escape_string($data['jenis']);
    $kategori = $conn->real_escape_string(sanitizeInput($data['kategori'] ?? ''));
    $produsen = $conn->real_escape_string(sanitizeInput($data['produsen'] ?? ''));
    $satuan = $conn->real_escape_string(sanitizeInput($data['satuan'] ?? 'box'));
    $harga_satuan = !empty($data['harga_satuan']) ? (float)$data['harga_satuan'] : 0;
    $stok = (int)($data['stok'] ?? 0);
    $stok_minimum = (int)($data['stok_minimum'] ?? 10);
    $tanggal_kadaluarsa = $conn->real_escape_string($data['tanggal_kadaluarsa'] ?? '');
    $deskripsi = $conn->real_escape_string(sanitizeInput($data['deskripsi'] ?? ''));
    $efek_samping = $conn->real_escape_string(sanitizeInput($data['efek_samping'] ?? ''));
    $kontraindikasi = $conn->real_escape_string(sanitizeInput($data['kontraindikasi'] ?? ''));
    
    $sql = "INSERT INTO obat (kode_obat, nama_obat, nama_generik, jenis, kategori, produsen, satuan, harga_satuan, stok, stok_minimum, tanggal_kadaluarsa, deskripsi, efek_samping, kontraindikasi) 
            VALUES ('$kode_obat', '$nama_obat', '$nama_generik', '$jenis', '$kategori', '$produsen', '$satuan', $harga_satuan, $stok, $stok_minimum, " .
            ($tanggal_kadaluarsa ? "'$tanggal_kadaluarsa'" : "NULL") . ", '$deskripsi', '$efek_samping', '$kontraindikasi')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Obat berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update medication
function updateMedication($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    $checkSql = "SELECT id FROM obat WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Obat tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['kode_obat'])) $updates[] = "kode_obat = '" . $conn->real_escape_string(sanitizeInput($data['kode_obat'])) . "'";
    if (isset($data['nama_obat'])) $updates[] = "nama_obat = '" . $conn->real_escape_string(sanitizeInput($data['nama_obat'])) . "'";
    if (isset($data['nama_generik'])) $updates[] = "nama_generik = '" . $conn->real_escape_string(sanitizeInput($data['nama_generik'])) . "'";
    if (isset($data['jenis'])) $updates[] = "jenis = '" . $conn->real_escape_string($data['jenis']) . "'";
    if (isset($data['kategori'])) $updates[] = "kategori = '" . $conn->real_escape_string(sanitizeInput($data['kategori'])) . "'";
    if (isset($data['produsen'])) $updates[] = "produsen = '" . $conn->real_escape_string(sanitizeInput($data['produsen'])) . "'";
    if (isset($data['satuan'])) $updates[] = "satuan = '" . $conn->real_escape_string(sanitizeInput($data['satuan'])) . "'";
    if (isset($data['harga_satuan'])) $updates[] = "harga_satuan = " . (float)$data['harga_satuan'];
    if (isset($data['stok'])) $updates[] = "stok = " . (int)$data['stok'];
    if (isset($data['stok_minimum'])) $updates[] = "stok_minimum = " . (int)$data['stok_minimum'];
    if (isset($data['tanggal_kadaluarsa'])) $updates[] = "tanggal_kadaluarsa = '" . $conn->real_escape_string($data['tanggal_kadaluarsa']) . "'";
    if (isset($data['deskripsi'])) $updates[] = "deskripsi = '" . $conn->real_escape_string(sanitizeInput($data['deskripsi'])) . "'";
    if (isset($data['efek_samping'])) $updates[] = "efek_samping = '" . $conn->real_escape_string(sanitizeInput($data['efek_samping'])) . "'";
    if (isset($data['kontraindikasi'])) $updates[] = "kontraindikasi = '" . $conn->real_escape_string(sanitizeInput($data['kontraindikasi'])) . "'";
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE obat SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Obat berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete medication
function deleteMedication($conn, $id) {
    $id = (int)$id;
    
    $checkSql = "SELECT id FROM obat WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Obat tidak ditemukan', null, 404);
    }
    
    $sql = "DELETE FROM obat WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Obat berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
