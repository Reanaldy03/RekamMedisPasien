<?php
/**
 * Resep Obat API
 * CRUD operations for prescriptions
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getPrescriptionById($conn, $_GET['id']);
        } else {
            getAllPrescriptions($conn);
        }
        break;
        
    case 'POST':
        createPrescription($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updatePrescription($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID resep tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deletePrescription($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID resep tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all prescriptions
function getAllPrescriptions($conn) {
    $rekam_medis_id = isset($_GET['rekam_medis_id']) ? (int)$_GET['rekam_medis_id'] : 0;
    $obat_id = isset($_GET['obat_id']) ? (int)$_GET['obat_id'] : 0;
    
    $sql = "SELECT ro.*, 
            o.kode_obat, o.nama_obat, o.nama_generik, o.jenis as jenis_obat, o.kategori as kategori_obat,
            rm.no_rekam_medis, rm.tanggal_kunjungan,
            p.nama as nama_pasien, p.no_rm
            FROM resep_obat ro
            INNER JOIN obat o ON ro.obat_id = o.id
            INNER JOIN rekam_medis rm ON ro.rekam_medis_id = rm.id
            INNER JOIN pasien p ON rm.pasien_id = p.id
            WHERE 1=1";
    
    if ($rekam_medis_id > 0) {
        $sql .= " AND ro.rekam_medis_id = $rekam_medis_id";
    }
    
    if ($obat_id > 0) {
        $sql .= " AND ro.obat_id = $obat_id";
    }
    
    $sql .= " ORDER BY ro.created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $prescriptions = [];
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }
        sendResponse(true, 'Data resep obat berhasil diambil', $prescriptions);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get prescription by ID
function getPrescriptionById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT ro.*, 
            o.kode_obat, o.nama_obat, o.nama_generik, o.jenis as jenis_obat, o.kategori as kategori_obat,
            rm.no_rekam_medis, rm.tanggal_kunjungan,
            p.nama as nama_pasien, p.no_rm
            FROM resep_obat ro
            INNER JOIN obat o ON ro.obat_id = o.id
            INNER JOIN rekam_medis rm ON ro.rekam_medis_id = rm.id
            INNER JOIN pasien p ON rm.pasien_id = p.id
            WHERE ro.id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $prescription = $result->fetch_assoc();
        sendResponse(true, 'Data resep ditemukan', $prescription);
    } else {
        sendResponse(false, 'Resep tidak ditemukan', null, 404);
    }
}

// Create new prescription
function createPrescription($conn) {
    $data = getJSONInput();
    
    $required = ['rekam_medis_id', 'obat_id', 'jumlah', 'dosis', 'frekuensi'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $rekam_medis_id = (int)$data['rekam_medis_id'];
    $obat_id = (int)$data['obat_id'];
    $jumlah = (int)$data['jumlah'];
    $dosis = $conn->real_escape_string(sanitizeInput($data['dosis']));
    $frekuensi = $conn->real_escape_string(sanitizeInput($data['frekuensi']));
    $waktu_konsumsi = $conn->real_escape_string(sanitizeInput($data['waktu_konsumsi'] ?? ''));
    $durasi = $conn->real_escape_string(sanitizeInput($data['durasi'] ?? ''));
    $aturan_pakai = $conn->real_escape_string(sanitizeInput($data['aturan_pakai'] ?? ''));
    $catatan = $conn->real_escape_string(sanitizeInput($data['catatan'] ?? ''));
    $harga_satuan = !empty($data['harga_satuan']) ? (float)$data['harga_satuan'] : 0;
    $total_harga = !empty($data['total_harga']) ? (float)$data['total_harga'] : $harga_satuan * $jumlah;
    
    $sql = "INSERT INTO resep_obat (rekam_medis_id, obat_id, jumlah, dosis, frekuensi, waktu_konsumsi, durasi, aturan_pakai, catatan, harga_satuan, total_harga) 
            VALUES ($rekam_medis_id, $obat_id, $jumlah, '$dosis', '$frekuensi', '$waktu_konsumsi', '$durasi', '$aturan_pakai', '$catatan', $harga_satuan, $total_harga)";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Resep obat berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update prescription
function updatePrescription($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    $checkSql = "SELECT id FROM resep_obat WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Resep tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['obat_id'])) $updates[] = "obat_id = " . (int)$data['obat_id'];
    if (isset($data['jumlah'])) $updates[] = "jumlah = " . (int)$data['jumlah'];
    if (isset($data['dosis'])) $updates[] = "dosis = '" . $conn->real_escape_string(sanitizeInput($data['dosis'])) . "'";
    if (isset($data['frekuensi'])) $updates[] = "frekuensi = '" . $conn->real_escape_string(sanitizeInput($data['frekuensi'])) . "'";
    if (isset($data['waktu_konsumsi'])) $updates[] = "waktu_konsumsi = '" . $conn->real_escape_string(sanitizeInput($data['waktu_konsumsi'])) . "'";
    if (isset($data['durasi'])) $updates[] = "durasi = '" . $conn->real_escape_string(sanitizeInput($data['durasi'])) . "'";
    if (isset($data['aturan_pakai'])) $updates[] = "aturan_pakai = '" . $conn->real_escape_string(sanitizeInput($data['aturan_pakai'])) . "'";
    if (isset($data['catatan'])) $updates[] = "catatan = '" . $conn->real_escape_string(sanitizeInput($data['catatan'])) . "'";
    if (isset($data['harga_satuan'])) $updates[] = "harga_satuan = " . (float)$data['harga_satuan'];
    if (isset($data['total_harga'])) $updates[] = "total_harga = " . (float)$data['total_harga'];
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE resep_obat SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Resep obat berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete prescription
function deletePrescription($conn, $id) {
    $id = (int)$id;
    
    $checkSql = "SELECT id FROM resep_obat WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Resep tidak ditemukan', null, 404);
    }
    
    $sql = "DELETE FROM resep_obat WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Resep obat berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
