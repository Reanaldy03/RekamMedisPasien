<?php
/**
 * Dokter API
 * CRUD operations for doctors with hospital relations
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getDoctorById($conn, $_GET['id']);
        } else {
            getAllDoctors($conn);
        }
        break;
        
    case 'POST':
        createDoctor($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updateDoctor($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID dokter tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteDoctor($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID dokter tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all doctors with hospital info
function getAllDoctors($conn) {
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    $rumah_sakit_id = isset($_GET['rumah_sakit_id']) ? (int)$_GET['rumah_sakit_id'] : 0;
    $spesialisasi = isset($_GET['spesialisasi']) ? sanitizeInput($_GET['spesialisasi']) : '';
    
    $sql = "SELECT d.*, rs.nama as nama_rumah_sakit, rs.kota as kota_rumah_sakit, rs.alamat as alamat_rumah_sakit 
            FROM dokter d 
            INNER JOIN rumah_sakit rs ON d.rumah_sakit_id = rs.id 
            WHERE 1=1";
    
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (d.nama LIKE '%$search%' OR d.sip LIKE '%$search%' OR d.spesialisasi LIKE '%$search%')";
    }
    
    if ($rumah_sakit_id > 0) {
        $sql .= " AND d.rumah_sakit_id = $rumah_sakit_id";
    }
    
    if (!empty($spesialisasi)) {
        $spesialisasi = $conn->real_escape_string($spesialisasi);
        $sql .= " AND d.spesialisasi LIKE '%$spesialisasi%'";
    }
    
    $sql .= " ORDER BY d.nama ASC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $doctors = [];
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
        sendResponse(true, 'Data dokter berhasil diambil', $doctors);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get doctor by ID
function getDoctorById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT d.*, rs.nama as nama_rumah_sakit, rs.kota as kota_rumah_sakit, rs.alamat as alamat_rumah_sakit 
            FROM dokter d 
            INNER JOIN rumah_sakit rs ON d.rumah_sakit_id = rs.id 
            WHERE d.id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $doctor = $result->fetch_assoc();
        sendResponse(true, 'Data dokter ditemukan', $doctor);
    } else {
        sendResponse(false, 'Dokter tidak ditemukan', null, 404);
    }
}

// Create new doctor
function createDoctor($conn) {
    $data = getJSONInput();
    
    $required = ['rumah_sakit_id', 'sip', 'nama', 'spesialisasi'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $rumah_sakit_id = (int)$data['rumah_sakit_id'];
    $nip = $conn->real_escape_string(sanitizeInput($data['nip'] ?? ''));
    $sip = $conn->real_escape_string(sanitizeInput($data['sip']));
    $nama = $conn->real_escape_string(sanitizeInput($data['nama']));
    $spesialisasi = $conn->real_escape_string(sanitizeInput($data['spesialisasi']));
    $sub_spesialisasi = $conn->real_escape_string(sanitizeInput($data['sub_spesialisasi'] ?? ''));
    $no_telp = $conn->real_escape_string(sanitizeInput($data['no_telp'] ?? ''));
    $email = $conn->real_escape_string(sanitizeInput($data['email'] ?? ''));
    $alamat = $conn->real_escape_string(sanitizeInput($data['alamat'] ?? ''));
    $tanggal_lahir = $conn->real_escape_string($data['tanggal_lahir'] ?? '');
    $jenis_kelamin = $conn->real_escape_string($data['jenis_kelamin'] ?? '');
    $pendidikan = $conn->real_escape_string(sanitizeInput($data['pendidikan'] ?? ''));
    $tahun_lulus = !empty($data['tahun_lulus']) ? (int)$data['tahun_lulus'] : 'NULL';
    $tarif_konsultasi = !empty($data['tarif_konsultasi']) ? (float)$data['tarif_konsultasi'] : 0;
    $status = $conn->real_escape_string($data['status'] ?? 'aktif');
    
    $sql = "INSERT INTO dokter (rumah_sakit_id, nip, sip, nama, spesialisasi, sub_spesialisasi, no_telp, email, alamat, tanggal_lahir, jenis_kelamin, pendidikan, tahun_lulus, tarif_konsultasi, status) 
            VALUES ($rumah_sakit_id, '$nip', '$sip', '$nama', '$spesialisasi', '$sub_spesialisasi', '$no_telp', '$email', '$alamat', " . 
            ($tanggal_lahir ? "'$tanggal_lahir'" : "NULL") . ", " . 
            ($jenis_kelamin ? "'$jenis_kelamin'" : "NULL") . ", '$pendidikan', $tahun_lulus, $tarif_konsultasi, '$status')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Dokter berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update doctor
function updateDoctor($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    // Check if doctor exists
    $checkSql = "SELECT id FROM dokter WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Dokter tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['rumah_sakit_id'])) $updates[] = "rumah_sakit_id = " . (int)$data['rumah_sakit_id'];
    if (isset($data['nip'])) $updates[] = "nip = '" . $conn->real_escape_string(sanitizeInput($data['nip'])) . "'";
    if (isset($data['sip'])) $updates[] = "sip = '" . $conn->real_escape_string(sanitizeInput($data['sip'])) . "'";
    if (isset($data['nama'])) $updates[] = "nama = '" . $conn->real_escape_string(sanitizeInput($data['nama'])) . "'";
    if (isset($data['spesialisasi'])) $updates[] = "spesialisasi = '" . $conn->real_escape_string(sanitizeInput($data['spesialisasi'])) . "'";
    if (isset($data['sub_spesialisasi'])) $updates[] = "sub_spesialisasi = '" . $conn->real_escape_string(sanitizeInput($data['sub_spesialisasi'])) . "'";
    if (isset($data['no_telp'])) $updates[] = "no_telp = '" . $conn->real_escape_string(sanitizeInput($data['no_telp'])) . "'";
    if (isset($data['email'])) $updates[] = "email = '" . $conn->real_escape_string(sanitizeInput($data['email'])) . "'";
    if (isset($data['alamat'])) $updates[] = "alamat = '" . $conn->real_escape_string(sanitizeInput($data['alamat'])) . "'";
    if (isset($data['tanggal_lahir'])) $updates[] = "tanggal_lahir = '" . $conn->real_escape_string($data['tanggal_lahir']) . "'";
    if (isset($data['jenis_kelamin'])) $updates[] = "jenis_kelamin = '" . $conn->real_escape_string($data['jenis_kelamin']) . "'";
    if (isset($data['pendidikan'])) $updates[] = "pendidikan = '" . $conn->real_escape_string(sanitizeInput($data['pendidikan'])) . "'";
    if (isset($data['tahun_lulus'])) $updates[] = "tahun_lulus = " . (int)$data['tahun_lulus'];
    if (isset($data['tarif_konsultasi'])) $updates[] = "tarif_konsultasi = " . (float)$data['tarif_konsultasi'];
    if (isset($data['status'])) $updates[] = "status = '" . $conn->real_escape_string($data['status']) . "'";
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE dokter SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Dokter berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete doctor
function deleteDoctor($conn, $id) {
    $id = (int)$id;
    
    // Check if doctor exists
    $checkSql = "SELECT id FROM dokter WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Dokter tidak ditemukan', null, 404);
    }
    
    $sql = "DELETE FROM dokter WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Dokter berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
