<?php
/**
 * Rekam Medis API
 * CRUD operations for medical records with complete relations
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getMedicalRecordById($conn, $_GET['id']);
        } else {
            getAllMedicalRecords($conn);
        }
        break;
        
    case 'POST':
        createMedicalRecord($conn);
        break;
        
    case 'PUT':
        if (isset($_GET['id'])) {
            updateMedicalRecord($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID rekam medis tidak ditemukan', null, 400);
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteMedicalRecord($conn, $_GET['id']);
        } else {
            sendResponse(false, 'ID rekam medis tidak ditemukan', null, 400);
        }
        break;
        
    default:
        sendResponse(false, 'Method not allowed', null, 405);
        break;
}

// Get all medical records with complete info
function getAllMedicalRecords($conn) {
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    $pasien_id = isset($_GET['pasien_id']) ? (int)$_GET['pasien_id'] : 0;
    $dokter_id = isset($_GET['dokter_id']) ? (int)$_GET['dokter_id'] : 0;
    $rumah_sakit_id = isset($_GET['rumah_sakit_id']) ? (int)$_GET['rumah_sakit_id'] : 0;
    $tanggal_dari = isset($_GET['tanggal_dari']) ? sanitizeInput($_GET['tanggal_dari']) : '';
    $tanggal_sampai = isset($_GET['tanggal_sampai']) ? sanitizeInput($_GET['tanggal_sampai']) : '';
    
    $sql = "SELECT rm.*, 
            p.no_rm, p.nama as nama_pasien, p.tanggal_lahir, p.jenis_kelamin as jk_pasien, p.no_telp as telp_pasien,
            d.nama as nama_dokter, d.spesialisasi, d.sip,
            rs.nama as nama_rumah_sakit, rs.kota as kota_rs,
            penyakit.kode_icd, penyakit.nama_penyakit
            FROM rekam_medis rm
            INNER JOIN pasien p ON rm.pasien_id = p.id
            INNER JOIN dokter d ON rm.dokter_id = d.id
            INNER JOIN rumah_sakit rs ON rm.rumah_sakit_id = rs.id
            LEFT JOIN penyakit ON rm.penyakit_id = penyakit.id
            WHERE 1=1";
    
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (p.nama LIKE '%$search%' OR p.no_rm LIKE '%$search%' OR rm.no_rekam_medis LIKE '%$search%' OR d.nama LIKE '%$search%')";
    }
    
    if ($pasien_id > 0) {
        $sql .= " AND rm.pasien_id = $pasien_id";
    }
    
    if ($dokter_id > 0) {
        $sql .= " AND rm.dokter_id = $dokter_id";
    }
    
    if ($rumah_sakit_id > 0) {
        $sql .= " AND rm.rumah_sakit_id = $rumah_sakit_id";
    }
    
    if (!empty($tanggal_dari)) {
        $tanggal_dari = $conn->real_escape_string($tanggal_dari);
        $sql .= " AND DATE(rm.tanggal_kunjungan) >= '$tanggal_dari'";
    }
    
    if (!empty($tanggal_sampai)) {
        $tanggal_sampai = $conn->real_escape_string($tanggal_sampai);
        $sql .= " AND DATE(rm.tanggal_kunjungan) <= '$tanggal_sampai'";
    }
    
    $sql .= " ORDER BY rm.tanggal_kunjungan DESC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $records = [];
        while ($row = $result->fetch_assoc()) {
            // Get prescriptions for this medical record
            $rm_id = $row['id'];
            $prescSql = "SELECT ro.*, o.nama_obat, o.jenis as jenis_obat 
                        FROM resep_obat ro 
                        INNER JOIN obat o ON ro.obat_id = o.id 
                        WHERE ro.rekam_medis_id = $rm_id";
            $prescResult = $conn->query($prescSql);
            $row['resep_obat'] = [];
            if ($prescResult) {
                while ($presc = $prescResult->fetch_assoc()) {
                    $row['resep_obat'][] = $presc;
                }
            }
            $records[] = $row;
        }
        sendResponse(true, 'Data rekam medis berhasil diambil', $records);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Get medical record by ID
function getMedicalRecordById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT rm.*, 
            p.no_rm, p.nama as nama_pasien, p.tanggal_lahir, p.jenis_kelamin as jk_pasien, p.alamat as alamat_pasien, p.no_telp as telp_pasien, p.golongan_darah, p.alergi,
            d.nama as nama_dokter, d.spesialisasi, d.sip, d.no_telp as telp_dokter,
            rs.nama as nama_rumah_sakit, rs.alamat as alamat_rs, rs.kota as kota_rs, rs.no_telp as telp_rs,
            penyakit.kode_icd, penyakit.nama_penyakit, penyakit.deskripsi as deskripsi_penyakit
            FROM rekam_medis rm
            INNER JOIN pasien p ON rm.pasien_id = p.id
            INNER JOIN dokter d ON rm.dokter_id = d.id
            INNER JOIN rumah_sakit rs ON rm.rumah_sakit_id = rs.id
            LEFT JOIN penyakit ON rm.penyakit_id = penyakit.id
            WHERE rm.id = $id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $record = $result->fetch_assoc();
        
        // Get prescriptions
        $prescSql = "SELECT ro.*, o.nama_obat, o.jenis as jenis_obat, o.kategori as kategori_obat 
                    FROM resep_obat ro 
                    INNER JOIN obat o ON ro.obat_id = o.id 
                    WHERE ro.rekam_medis_id = $id";
        $prescResult = $conn->query($prescSql);
        $record['resep_obat'] = [];
        if ($prescResult) {
            while ($presc = $prescResult->fetch_assoc()) {
                $record['resep_obat'][] = $presc;
            }
        }
        
        sendResponse(true, 'Data rekam medis ditemukan', $record);
    } else {
        sendResponse(false, 'Rekam medis tidak ditemukan', null, 404);
    }
}

// Create new medical record
function createMedicalRecord($conn) {
    $data = getJSONInput();
    
    $required = ['no_rekam_medis', 'pasien_id', 'dokter_id', 'rumah_sakit_id', 'tanggal_kunjungan', 'keluhan_utama', 'diagnosa'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendResponse(false, "Field $field wajib diisi", null, 400);
        }
    }
    
    $no_rekam_medis = $conn->real_escape_string(sanitizeInput($data['no_rekam_medis']));
    $pasien_id = (int)$data['pasien_id'];
    $dokter_id = (int)$data['dokter_id'];
    $rumah_sakit_id = (int)$data['rumah_sakit_id'];
    $penyakit_id = !empty($data['penyakit_id']) ? (int)$data['penyakit_id'] : 'NULL';
    $tanggal_kunjungan = $conn->real_escape_string($data['tanggal_kunjungan']);
    $keluhan_utama = $conn->real_escape_string(sanitizeInput($data['keluhan_utama']));
    $anamnesis = $conn->real_escape_string(sanitizeInput($data['anamnesis'] ?? ''));
    $pemeriksaan_fisik = $conn->real_escape_string(sanitizeInput($data['pemeriksaan_fisik'] ?? ''));
    $tekanan_darah = $conn->real_escape_string(sanitizeInput($data['tekanan_darah'] ?? ''));
    $suhu_tubuh = !empty($data['suhu_tubuh']) ? (float)$data['suhu_tubuh'] : 'NULL';
    $nadi = !empty($data['nadi']) ? (int)$data['nadi'] : 'NULL';
    $pernapasan = !empty($data['pernapasan']) ? (int)$data['pernapasan'] : 'NULL';
    $tinggi_badan = !empty($data['tinggi_badan']) ? (float)$data['tinggi_badan'] : 'NULL';
    $berat_badan = !empty($data['berat_badan']) ? (float)$data['berat_badan'] : 'NULL';
    $diagnosa = $conn->real_escape_string(sanitizeInput($data['diagnosa']));
    $diagnosa_sekunder = $conn->real_escape_string(sanitizeInput($data['diagnosa_sekunder'] ?? ''));
    $tindakan = $conn->real_escape_string(sanitizeInput($data['tindakan'] ?? ''));
    $pemeriksaan_penunjang = $conn->real_escape_string(sanitizeInput($data['pemeriksaan_penunjang'] ?? ''));
    $catatan_dokter = $conn->real_escape_string(sanitizeInput($data['catatan_dokter'] ?? ''));
    $status_kunjungan = $conn->real_escape_string($data['status_kunjungan'] ?? 'Rawat Jalan');
    $status_pulang = $conn->real_escape_string($data['status_pulang'] ?? '');
    $biaya_pemeriksaan = !empty($data['biaya_pemeriksaan']) ? (float)$data['biaya_pemeriksaan'] : 0;
    
    $sql = "INSERT INTO rekam_medis (no_rekam_medis, pasien_id, dokter_id, rumah_sakit_id, penyakit_id, tanggal_kunjungan, keluhan_utama, anamnesis, pemeriksaan_fisik, tekanan_darah, suhu_tubuh, nadi, pernapasan, tinggi_badan, berat_badan, diagnosa, diagnosa_sekunder, tindakan, pemeriksaan_penunjang, catatan_dokter, status_kunjungan, status_pulang, biaya_pemeriksaan) 
            VALUES ('$no_rekam_medis', $pasien_id, $dokter_id, $rumah_sakit_id, $penyakit_id, '$tanggal_kunjungan', '$keluhan_utama', '$anamnesis', '$pemeriksaan_fisik', '$tekanan_darah', $suhu_tubuh, $nadi, $pernapasan, $tinggi_badan, $berat_badan, '$diagnosa', '$diagnosa_sekunder', '$tindakan', '$pemeriksaan_penunjang', '$catatan_dokter', '$status_kunjungan', " .
            ($status_pulang ? "'$status_pulang'" : "NULL") . ", $biaya_pemeriksaan)";
    
    if ($conn->query($sql)) {
        $newId = $conn->insert_id;
        
        // Insert prescriptions if provided
        if (isset($data['resep_obat']) && is_array($data['resep_obat'])) {
            foreach ($data['resep_obat'] as $resep) {
                if (isset($resep['obat_id']) && isset($resep['jumlah']) && isset($resep['dosis']) && isset($resep['frekuensi'])) {
                    $obat_id = (int)$resep['obat_id'];
                    $jumlah = (int)$resep['jumlah'];
                    $dosis = $conn->real_escape_string(sanitizeInput($resep['dosis']));
                    $frekuensi = $conn->real_escape_string(sanitizeInput($resep['frekuensi']));
                    $waktu_konsumsi = $conn->real_escape_string(sanitizeInput($resep['waktu_konsumsi'] ?? ''));
                    $durasi = $conn->real_escape_string(sanitizeInput($resep['durasi'] ?? ''));
                    $aturan_pakai = $conn->real_escape_string(sanitizeInput($resep['aturan_pakai'] ?? ''));
                    $catatan = $conn->real_escape_string(sanitizeInput($resep['catatan'] ?? ''));
                    $harga_satuan = !empty($resep['harga_satuan']) ? (float)$resep['harga_satuan'] : 0;
                    $total_harga = !empty($resep['total_harga']) ? (float)$resep['total_harga'] : $harga_satuan * $jumlah;
                    
                    $resepSql = "INSERT INTO resep_obat (rekam_medis_id, obat_id, jumlah, dosis, frekuensi, waktu_konsumsi, durasi, aturan_pakai, catatan, harga_satuan, total_harga) 
                                VALUES ($newId, $obat_id, $jumlah, '$dosis', '$frekuensi', '$waktu_konsumsi', '$durasi', '$aturan_pakai', '$catatan', $harga_satuan, $total_harga)";
                    $conn->query($resepSql);
                }
            }
        }
        
        sendResponse(true, 'Rekam medis berhasil ditambahkan', ['id' => $newId], 201);
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Update medical record
function updateMedicalRecord($conn, $id) {
    $id = (int)$id;
    $data = getJSONInput();
    
    $checkSql = "SELECT id FROM rekam_medis WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Rekam medis tidak ditemukan', null, 404);
    }
    
    $updates = [];
    
    if (isset($data['penyakit_id'])) $updates[] = "penyakit_id = " . (!empty($data['penyakit_id']) ? (int)$data['penyakit_id'] : 'NULL');
    if (isset($data['keluhan_utama'])) $updates[] = "keluhan_utama = '" . $conn->real_escape_string(sanitizeInput($data['keluhan_utama'])) . "'";
    if (isset($data['anamnesis'])) $updates[] = "anamnesis = '" . $conn->real_escape_string(sanitizeInput($data['anamnesis'])) . "'";
    if (isset($data['pemeriksaan_fisik'])) $updates[] = "pemeriksaan_fisik = '" . $conn->real_escape_string(sanitizeInput($data['pemeriksaan_fisik'])) . "'";
    if (isset($data['tekanan_darah'])) $updates[] = "tekanan_darah = '" . $conn->real_escape_string(sanitizeInput($data['tekanan_darah'])) . "'";
    if (isset($data['suhu_tubuh'])) $updates[] = "suhu_tubuh = " . (float)$data['suhu_tubuh'];
    if (isset($data['nadi'])) $updates[] = "nadi = " . (int)$data['nadi'];
    if (isset($data['pernapasan'])) $updates[] = "pernapasan = " . (int)$data['pernapasan'];
    if (isset($data['tinggi_badan'])) $updates[] = "tinggi_badan = " . (float)$data['tinggi_badan'];
    if (isset($data['berat_badan'])) $updates[] = "berat_badan = " . (float)$data['berat_badan'];
    if (isset($data['diagnosa'])) $updates[] = "diagnosa = '" . $conn->real_escape_string(sanitizeInput($data['diagnosa'])) . "'";
    if (isset($data['diagnosa_sekunder'])) $updates[] = "diagnosa_sekunder = '" . $conn->real_escape_string(sanitizeInput($data['diagnosa_sekunder'])) . "'";
    if (isset($data['tindakan'])) $updates[] = "tindakan = '" . $conn->real_escape_string(sanitizeInput($data['tindakan'])) . "'";
    if (isset($data['pemeriksaan_penunjang'])) $updates[] = "pemeriksaan_penunjang = '" . $conn->real_escape_string(sanitizeInput($data['pemeriksaan_penunjang'])) . "'";
    if (isset($data['catatan_dokter'])) $updates[] = "catatan_dokter = '" . $conn->real_escape_string(sanitizeInput($data['catatan_dokter'])) . "'";
    if (isset($data['status_kunjungan'])) $updates[] = "status_kunjungan = '" . $conn->real_escape_string($data['status_kunjungan']) . "'";
    if (isset($data['status_pulang'])) $updates[] = "status_pulang = '" . $conn->real_escape_string($data['status_pulang']) . "'";
    if (isset($data['biaya_pemeriksaan'])) $updates[] = "biaya_pemeriksaan = " . (float)$data['biaya_pemeriksaan'];
    
    if (empty($updates)) {
        sendResponse(false, 'Tidak ada data yang diupdate', null, 400);
    }
    
    $sql = "UPDATE rekam_medis SET " . implode(', ', $updates) . " WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Rekam medis berhasil diupdate');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

// Delete medical record
function deleteMedicalRecord($conn, $id) {
    $id = (int)$id;
    
    $checkSql = "SELECT id FROM rekam_medis WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if (!$checkResult || $checkResult->num_rows === 0) {
        sendResponse(false, 'Rekam medis tidak ditemukan', null, 404);
    }
    
    // Prescriptions will be deleted automatically due to CASCADE
    $sql = "DELETE FROM rekam_medis WHERE id = $id";
    
    if ($conn->query($sql)) {
        sendResponse(true, 'Rekam medis berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error, null, 500);
    }
}

$conn->close();
?>
