<?php
/**
 * Pasien API
 * CRUD operations for patients
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getPatientById($conn, $_GET['id']);
        } else {
            getAllPatients($conn);
        }
        break;
        
    case 'POST':
        createPatient($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updatePatient($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID pasien tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deletePatient($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID pasien tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all patients
function getAllPatients($conn) {
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    
    $sql = "SELECT * FROM pasien WHERE 1=1";
    
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (nama LIKE '%$search%' OR no_rm LIKE '%$search%' OR nik LIKE '%$search%')";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }
        sendResponse(true, 'Data pasien berhasil diambil', $patients);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get patient by ID
function getPatientById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT * FROM pasien WHERE id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        sendResponse(true, 'Data pasien ditemukan', $patient);
    } else {
        sendResponse(false, 'Pasien tidak ditemukan', null, 404);
    }
}

// Create new patient
function createPatient($conn) {
    $data = getJSONInput();
    
    $required = ['no_rm', 'nama', 'tanggal_lahir', 'jenis_kelamin', 'alamat'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $no_rm = $conn->real_escape_string(sanitizeInput($data['no_rm']));
    $nik = $conn->real_escape_string(sanitizeInput($data['nik'] ?? ''));
    $nama = $conn->real_escape_string(sanitizeInput($data['nama']));
    $tanggal_lahir = $conn->real_escape_string($data['tanggal_lahir']);
    $tempat_lahir = $conn->real_escape_string(sanitizeInput($data['tempat_lahir'] ?? ''));
    $jenis_kelamin = $conn->real_escape_string($data['jenis_kelamin']);
    $golongan_darah = $conn->real_escape_string($data['golongan_darah'] ?? 'Tidak Tahu');
    $rhesus = $conn->real_escape_string($data['rhesus'] ?? 'Tidak Tahu');
    $alamat = $conn->real_escape_string(sanitizeInput($data['alamat']));
    $kota = $conn->real_escape_string(sanitizeInput($data['kota'] ?? ''));
    $provinsi = $conn->real_escape_string(sanitizeInput($data['provinsi'] ?? ''));
    $no_telp = $conn->real_escape_string(sanitizeInput($data['no_telp'] ?? ''));
    $email = $conn->real_escape_string(sanitizeInput($data['email'] ?? ''));
    $pekerjaan = $conn->real_escape_string(sanitizeInput($data['pekerjaan'] ?? ''));
    $pendidikan = $conn->real_escape_string(sanitizeInput($data['pendidikan'] ?? ''));
    $status_perkawinan = $conn->real_escape_string($data['status_perkawinan'] ?? '');
    $nama_kontak_darurat = $conn->real_escape_string(sanitizeInput($data['nama_kontak_darurat'] ?? ''));
    $hubungan_kontak_darurat = $conn->real_escape_string(sanitizeInput($data['hubungan_kontak_darurat'] ?? ''));
    $no_telp_kontak_darurat = $conn->real_escape_string(sanitizeInput($data['no_telp_kontak_darurat'] ?? ''));
    $alergi = $conn->real_escape_string(sanitizeInput($data['alergi'] ?? ''));
    $riwayat_penyakit_keluarga = $conn->real_escape_string(sanitizeInput($data['riwayat_penyakit_keluarga'] ?? ''));
    
    $sql = "INSERT INTO pasien (no_rm, nik, nama, tanggal_lahir, tempat_lahir, jenis_kelamin, golongan_darah, rhesus, alamat, kota, provinsi, no_telp, email, pekerjaan, pendidikan, status_perkawinan, nama_kontak_darurat, hubungan_kontak_darurat, no_telp_kontak_darurat, alergi, riwayat_penyakit_keluarga) 
            VALUES ('$no_rm', '$nik', '$nama', '$tanggal_lahir', '$tempat_lahir', '$jenis_kelamin', '$golongan_darah', '$rhesus', '$alamat', '$kota', '$provinsi', '$no_telp', '$email', '$pekerjaan', '$pendidikan', " .
            ($status_perkawinan ? "'$status_perkawinan'" : "NULL") . ", '$nama_kontak_darurat', '$hubungan_kontak_darurat', '$no_telp_kontak_darurat', '$alergi', '$riwayat_penyakit_keluarga')";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        sendResponse(true, 'Pasien berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update patient
function updatePatient($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    $checkSql = "SELECT id FROM pasien WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Pasien tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['no_rm'])) $updates[] = "no_rm = '" . $conn->real_escape_string(sanitizeInput($data['no_rm'])) . "'";
    if (isset($data['nik'])) $updates[] = "nik = '" . $conn->real_escape_string(sanitizeInput($data['nik'])) . "'";
    if (isset($data['nama'])) $updates[] = "nama = '" . $conn->real_escape_string(sanitizeInput($data['nama'])) . "'";
    if (isset($data['tanggal_lahir'])) $updates[] = "tanggal_lahir = '" . $conn->real_escape_string($data['tanggal_lahir']) . "'";
    if (isset($data['tempat_lahir'])) $updates[] = "tempat_lahir = '" . $conn->real_escape_string(sanitizeInput($data['tempat_lahir'])) . "'";
    if (isset($data['jenis_kelamin'])) $updates[] = "jenis_kelamin = '" . $conn->real_escape_string($data['jenis_kelamin']) . "'";
    if (isset($data['golongan_darah'])) $updates[] = "golongan_darah = '" . $conn->real_escape_string($data['golongan_darah']) . "'";
    if (isset($data['rhesus'])) $updates[] = "rhesus = '" . $conn->real_escape_string($data['rhesus']) . "'";
    if (isset($data['alamat'])) $updates[] = "alamat = '" . $conn->real_escape_string(sanitizeInput($data['alamat'])) . "'";
    if (isset($data['kota'])) $updates[] = "kota = '" . $conn->real_escape_string(sanitizeInput($data['kota'])) . "'";
    if (isset($data['provinsi'])) $updates[] = "provinsi = '" . $conn->real_escape_string(sanitizeInput($data['provinsi'])) . "'";
    if (isset($data['no_telp'])) $updates[] = "no_telp = '" . $conn->real_escape_string(sanitizeInput($data['no_telp'])) . "'";
    if (isset($data['email'])) $updates[] = "email = '" . $conn->real_escape_string(sanitizeInput($data['email'])) . "'";
    if (isset($data['pekerjaan'])) $updates[] = "pekerjaan = '" . $conn->real_escape_string(sanitizeInput($data['pekerjaan'])) . "'";
    if (isset($data['pendidikan'])) $updates[] = "pendidikan = '" . $conn->real_escape_string(sanitizeInput($data['pendidikan'])) . "'";
    if (isset($data['status_perkawinan'])) $updates[] = "status_perkawinan = '" . $conn->real_escape_string($data['status_perkawinan']) . "'";
    if (isset($data['nama_kontak_darurat'])) $updates[] = "nama_kontak_darurat = '" . $conn->real_escape_string(sanitizeInput($data['nama_kontak_darurat'])) . "'";
    if (isset($data['hubungan_kontak_darurat'])) $updates[] = "hubungan_kontak_darurat = '" . $conn->real_escape_string(sanitizeInput($data['hubungan_kontak_darurat'])) . "'";
    if (isset($data['no_telp_kontak_darurat'])) $updates[] = "no_telp_kontak_darurat = '" . $conn->real_escape_string(sanitizeInput($data['no_telp_kontak_darurat'])) . "'";
    if (isset($data['alergi'])) $updates[] = "alergi = '" . $conn->real_escape_string(sanitizeInput($data['alergi'])) . "'";
    if (isset($data['riwayat_penyakit_keluarga'])) $updates[] = "riwayat_penyakit_keluarga = '" . $conn->real_escape_string(sanitizeInput($data['riwayat_penyakit_keluarga'])) . "'";
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE pasien SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Pasien berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete patient
function deletePatient($conn, $id) {
    $id = (int)$id;
    
    $checkSql = "SELECT id FROM pasien WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Pasien tidak ditemukan', null, 404);
    }
    
    $sql = "DELETE FROM pasien WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Pasien berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
