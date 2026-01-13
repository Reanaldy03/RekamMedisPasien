# Rekam Medis API Documentation

**Aplikasi Rekam Medis Pasien**  
Backend API untuk sistem manajemen rekam medis rumah sakit menggunakan PHP Native + MySQL

---

## 📋 Daftar Isi

- [Database Setup](#-database-setup)
- [Struktur Database](#-struktur-database)
- [API Configuration](#-api-configuration)
- [API Endpoints](#-api-endpoints)
- [Response Format](#-response-format)
- [Testing](#-testing)

---

## 🗄️ Database Setup

### Cara Import Database

#### Metode 1: Menggunakan phpMyAdmin
1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
2. Klik tab **"Import"**
3. Pilih file `setup_database.sql`
4. Klik **"Go"** atau **"Kirim"**
5. Database `rekam_medis` akan otomatis dibuat lengkap dengan data sample

#### Metode 2: Menggunakan Command Line
```bash
mysql -u root -p < setup_database.sql
```

### Konfigurasi Database

Edit file `config.php` untuk mengatur koneksi database:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rekam_medis');
```

### Default User Credentials

Database sudah dilengkapi dengan user sample untuk testing:

| Username | Password | Role | Email |
|----------|----------|------|-------|
| admin | password | admin | admin@rekammedis.com |
| staff | password | staff | staff@rekammedis.com |
| dokter | password | dokter | dr.ahmad@hospital.com |

> **Note:** Password hash menggunakan `password_hash()` PHP dengan algorithm `PASSWORD_DEFAULT`

---

## 📊 Struktur Database

### ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    users ||--o{ rekam_medis : "mencatat"
    rumah_sakit ||--o{ dokter : "memiliki"
    rumah_sakit ||--o{ rekam_medis : "melayani"
    dokter ||--o{ jadwal_dokter : "memiliki"
    dokter ||--o{ rekam_medis : "memeriksa"
    pasien ||--o{ rekam_medis : "memiliki"
    penyakit ||--o{ rekam_medis : "didiagnosa"
    rekam_medis ||--o{ resep_obat : "memiliki"
    obat ||--o{ resep_obat : "diresepkan"
```

### Tabel Utama

#### 1. **users** - Autentikasi Pengguna
Menyimpan data akun untuk login sistem

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| username | VARCHAR(50) | Username unik |
| password | VARCHAR(255) | Password (hashed) |
| nama | VARCHAR(100) | Nama lengkap |
| email | VARCHAR(100) | Email unik |
| role | ENUM | `admin`, `staff`, `dokter` |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

#### 2. **rumah_sakit** - Data Rumah Sakit
Master data rumah sakit

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| kode_rs | VARCHAR(20) | Kode rumah sakit unik |
| nama | VARCHAR(150) | Nama rumah sakit |
| alamat | TEXT | Alamat lengkap |
| kota | VARCHAR(100) | Kota |
| provinsi | VARCHAR(100) | Provinsi |
| no_telp | VARCHAR(20) | Nomor telepon |
| email | VARCHAR(100) | Email |
| tipe | ENUM | `A`, `B`, `C`, `D` |
| akreditasi | ENUM | `Paripurna`, `Utama`, `Madya`, `Dasar`, `Belum Terakreditasi` |
| jumlah_tempat_tidur | INT | Kapasitas tempat tidur |
| website | VARCHAR(150) | URL website |

#### 3. **dokter** - Data Dokter
Profil lengkap dokter yang terhubung dengan rumah sakit

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| rumah_sakit_id | INT | Foreign Key → rumah_sakit |
| nip | VARCHAR(30) | Nomor Induk Pegawai |
| sip | VARCHAR(50) | Surat Izin Praktik (unik) |
| nama | VARCHAR(100) | Nama dokter |
| spesialisasi | VARCHAR(100) | Spesialisasi |
| sub_spesialisasi | VARCHAR(100) | Sub spesialisasi |
| no_telp | VARCHAR(20) | Nomor telepon |
| email | VARCHAR(100) | Email |
| alamat | TEXT | Alamat |
| tanggal_lahir | DATE | Tanggal lahir |
| jenis_kelamin | ENUM | `L`, `P` |
| pendidikan | VARCHAR(150) | Riwayat pendidikan |
| tahun_lulus | YEAR | Tahun lulus |
| foto | VARCHAR(255) | Path foto |
| tarif_konsultasi | DECIMAL(10,2) | Tarif konsultasi |
| status | ENUM | `aktif`, `non-aktif`, `cuti` |

#### 4. **jadwal_dokter** - Jadwal Praktik Dokter

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| dokter_id | INT | Foreign Key → dokter |
| hari | ENUM | `Senin`, `Selasa`, ..., `Minggu` |
| jam_mulai | TIME | Jam mulai praktik |
| jam_selesai | TIME | Jam selesai praktik |
| ruangan | VARCHAR(50) | Nama ruangan |
| kuota_pasien | INT | Kuota maksimal pasien |
| status | ENUM | `aktif`, `libur`, `penuh` |

#### 5. **pasien** - Data Pasien
Data lengkap pasien terdaftar

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| no_rm | VARCHAR(20) | Nomor Rekam Medis (unik) |
| nik | VARCHAR(16) | NIK KTP |
| nama | VARCHAR(100) | Nama lengkap |
| tanggal_lahir | DATE | Tanggal lahir |
| tempat_lahir | VARCHAR(100) | Tempat lahir |
| jenis_kelamin | ENUM | `L`, `P` |
| golongan_darah | ENUM | `A`, `B`, `AB`, `O`, `Tidak Tahu` |
| rhesus | ENUM | `+`, `-`, `Tidak Tahu` |
| alamat | TEXT | Alamat lengkap |
| kota | VARCHAR(100) | Kota |
| provinsi | VARCHAR(100) | Provinsi |
| no_telp | VARCHAR(20) | Nomor telepon |
| email | VARCHAR(100) | Email |
| pekerjaan | VARCHAR(100) | Pekerjaan |
| pendidikan | VARCHAR(50) | Pendidikan terakhir |
| status_perkawinan | ENUM | `Belum Kawin`, `Kawin`, `Cerai Hidup`, `Cerai Mati` |
| nama_kontak_darurat | VARCHAR(100) | Nama kontak darurat |
| hubungan_kontak_darurat | VARCHAR(50) | Hubungan |
| no_telp_kontak_darurat | VARCHAR(20) | Nomor telepon kontak darurat |
| alergi | TEXT | Riwayat alergi |
| riwayat_penyakit_keluarga | TEXT | Riwayat penyakit keluarga |

#### 6. **penyakit** - Master Data Penyakit (ICD-10)

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| kode_icd | VARCHAR(10) | Kode ICD-10 (unik) |
| nama_penyakit | VARCHAR(200) | Nama penyakit |
| kategori | VARCHAR(100) | Kategori penyakit |
| deskripsi | TEXT | Deskripsi |
| gejala_umum | TEXT | Gejala umum |
| penanganan_umum | TEXT | Penanganan umum |

#### 7. **obat** - Master Data Obat/Farmasi

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| kode_obat | VARCHAR(20) | Kode obat (unik) |
| nama_obat | VARCHAR(150) | Nama obat dagang |
| nama_generik | VARCHAR(150) | Nama generik |
| jenis | ENUM | `Tablet`, `Kapsul`, `Sirup`, `Injeksi`, `Salep`, `Tetes`, `Lainnya` |
| kategori | VARCHAR(100) | Kategori (Antibiotik, Analgesik, dll) |
| produsen | VARCHAR(100) | Nama produsen |
| satuan | VARCHAR(20) | Satuan (box, strip, botol) |
| harga_satuan | DECIMAL(10,2) | Harga per satuan |
| stok | INT | Stok tersedia |
| stok_minimum | INT | Batas minimum stok |
| tanggal_kadaluarsa | DATE | Tanggal kadaluarsa |
| deskripsi | TEXT | Deskripsi obat |
| efek_samping | TEXT | Efek samping |
| kontraindikasi | TEXT | Kontraindikasi |

#### 8. **rekam_medis** - Rekam Medis Pasien
Riwayat kunjungan dan pemeriksaan pasien

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| no_rekam_medis | VARCHAR(30) | Nomor rekam medis (unik) |
| pasien_id | INT | Foreign Key → pasien |
| dokter_id | INT | Foreign Key → dokter |
| rumah_sakit_id | INT | Foreign Key → rumah_sakit |
| penyakit_id | INT | Foreign Key → penyakit |
| tanggal_kunjungan | DATETIME | Tanggal dan waktu kunjungan |
| keluhan_utama | TEXT | Keluhan utama pasien |
| anamnesis | TEXT | Riwayat penyakit sekarang |
| pemeriksaan_fisik | TEXT | Hasil pemeriksaan fisik |
| tekanan_darah | VARCHAR(20) | Tekanan darah (mmHg) |
| suhu_tubuh | DECIMAL(4,2) | Suhu tubuh (°C) |
| nadi | INT | Denyut nadi (per menit) |
| pernapasan | INT | Frekuensi napas (per menit) |
| tinggi_badan | DECIMAL(5,2) | Tinggi badan (cm) |
| berat_badan | DECIMAL(5,2) | Berat badan (kg) |
| diagnosa | TEXT | Diagnosa utama |
| diagnosa_sekunder | TEXT | Diagnosa tambahan |
| tindakan | TEXT | Tindakan medis |
| pemeriksaan_penunjang | TEXT | Lab, Rontgen, dll |
| catatan_dokter | TEXT | Catatan tambahan dokter |
| status_kunjungan | ENUM | `Rawat Jalan`, `Rawat Inap`, `IGD`, `Rujukan` |
| status_pulang | ENUM | `Sembuh`, `Membaik`, `Belum Sembuh`, `Meninggal`, `Rujuk` |
| biaya_pemeriksaan | DECIMAL(10,2) | Total biaya |

#### 9. **resep_obat** - Resep Obat
Detail resep obat untuk setiap rekam medis

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| rekam_medis_id | INT | Foreign Key → rekam_medis |
| obat_id | INT | Foreign Key → obat |
| jumlah | INT | Jumlah obat |
| dosis | VARCHAR(50) | Dosis (500mg, 2 tablet) |
| frekuensi | VARCHAR(50) | Frekuensi (3x sehari) |
| waktu_konsumsi | VARCHAR(100) | Waktu konsumsi (sesudah makan) |
| durasi | VARCHAR(50) | Durasi (7 hari) |
| aturan_pakai | TEXT | Aturan pakai lengkap |
| catatan | TEXT | Catatan tambahan |
| harga_satuan | DECIMAL(10,2) | Harga per satuan |
| total_harga | DECIMAL(10,2) | Total harga |

### Database Views

#### view_dokter_lengkap
View untuk mendapatkan informasi dokter beserta rumah sakit tempat praktik

#### view_rekam_medis_lengkap
View untuk mendapatkan rekam medis lengkap dengan data pasien, dokter, rumah sakit, dan penyakit

---

## ⚙️ API Configuration

### File Struktur
```
api/
├── config.php              # Konfigurasi database & helper functions
├── setup_database.sql      # Script setup database
├── auth.php                # Authentication & user management
├── register.php            # User registration
├── rumah_sakit.php         # Hospital CRUD
├── dokter.php              # Doctor CRUD
├── pasien.php              # Patient CRUD
├── penyakit.php            # Disease master data CRUD
├── obat.php                # Medication master data CRUD
├── rekam_medis.php         # Medical record CRUD
├── resep_obat.php          # Prescription CRUD
└── README.md               # This file
```

### CORS Configuration
Semua endpoint sudah dikonfigurasi dengan CORS headers di `config.php`:
- `Access-Control-Allow-Origin: *`
- `Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS`
- `Access-Control-Allow-Headers: Content-Type, Authorization`

### Helper Functions (config.php)
- `getDBConnection()` - Membuat koneksi database
- `sendResponse($success, $message, $data, $code)` - Mengirim response JSON
- `sanitizeInput($data)` - Membersihkan input
- `getJSONInput()` - Mengambil JSON input dari request body

---

## 🔌 API Endpoints

Base URL: `http://localhost/rekam_medis_api/`

### 1. Authentication

#### Login
```
POST /auth.php
Content-Type: application/json

Request Body:
{
  "username": "admin",
  "password": "password"
}

Response Success (200):
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "user": {
      "id": 1,
      "username": "admin",
      "nama": "Administrator",
      "email": "admin@rekammedis.com",
      "role": "admin"
    },
    "token": "base64_encoded_token"
  }
}

Response Error (401):
{
  "success": false,
  "message": "Username atau password salah"
}
```

#### Register User
```
POST /register.php
Content-Type: application/json

Request Body:
{
  "username": "user123",
  "password": "password123",
  "nama": "John Doe",
  "email": "john@example.com",
  "role": "staff"  // optional, default: staff
}

Response Success (201):
{
  "success": true,
  "message": "Registrasi berhasil",
  "data": {
    "id": 4
  }
}
```

#### Get All Users
```
GET /auth.php/user

Response:
{
  "success": true,
  "message": "Data user berhasil diambil",
  "data": [...]
}
```

#### Get User By ID
```
GET /auth.php/user?id=1
```

---

### 2. Rumah Sakit

#### Get All Hospitals
```
GET /rumah_sakit.php
GET /rumah_sakit.php?search=siloam    # Pencarian
```

#### Get Hospital By ID
```
GET /rumah_sakit.php?id=1
```

#### Create Hospital
```
POST /rumah_sakit.php
Content-Type: application/json

Request Body:
{
  "kode_rs": "RS006",
  "nama": "RS Harapan Bunda",
  "alamat": "Jl. Raya Gubeng No. 100",
  "kota": "Surabaya",
  "provinsi": "Jawa Timur",
  "no_telp": "031-1234567",
  "email": "info@harapanbunda.com",
  "tipe": "B",
  "akreditasi": "Madya",
  "jumlah_tempat_tidur": 150,
  "website": "https://harapanbunda.com"
}

Response (201):
{
  "success": true,
  "message": "Rumah sakit berhasil ditambahkan",
  "data": { "id": 6 }
}
```

#### Update Hospital
```
PUT /rumah_sakit.php?id=6
Content-Type: application/json

Request Body:
{
  "nama": "RS Harapan Bunda Sejahtera",
  "akreditasi": "Utama"
}
```

#### Delete Hospital
```
DELETE /rumah_sakit.php?id=6
```

---

### 3. Dokter

#### Get All Doctors
```
GET /dokter.php
GET /dokter.php?search=ahmad
GET /dokter.php?rumah_sakit_id=1
GET /dokter.php?spesialisasi=Jantung
```

#### Get Doctor By ID
```
GET /dokter.php?id=1
```

#### Create Doctor
```
POST /dokter.php
Content-Type: application/json

Request Body:
{
  "rumah_sakit_id": 1,
  "nip": "NIP001",
  "sip": "SIP/009/2024",
  "nama": "Dr. Budi Santoso, Sp.PD",
  "spesialisasi": "Penyakit Dalam",
  "sub_spesialisasi": "",
  "no_telp": "081234567890",
  "email": "budi@hospital.com",
  "alamat": "Jl. Sudirman No. 123",
  "tanggal_lahir": "1980-05-15",
  "jenis_kelamin": "L",
  "pendidikan": "FK Universitas Airlangga",
  "tahun_lulus": 2005,
  "tarif_konsultasi": 300000,
  "status": "aktif"
}
```

#### Update Doctor
```
PUT /dokter.php?id=9
Content-Type: application/json

Request Body:
{
  "tarif_konsultasi": 350000,
  "status": "cuti"
}
```

#### Delete Doctor
```
DELETE /dokter.php?id=9
```

---

### 4. Pasien

#### Get All Patients
```
GET /pasien.php
GET /pasien.php?search=andi
```

#### Get Patient By ID
```
GET /pasien.php?id=1
```

#### Create Patient
```
POST /pasien.php
Content-Type: application/json

Request Body:
{
  "no_rm": "RM0006",
  "nik": "3578012345670006",
  "nama": "Putri Wijaya",
  "tanggal_lahir": "1995-03-15",
  "tempat_lahir": "Surabaya",
  "jenis_kelamin": "P",
  "golongan_darah": "B",
  "rhesus": "+",
  "alamat": "Jl. Diponegoro No. 45",
  "kota": "Surabaya",
  "provinsi": "Jawa Timur",
  "no_telp": "081234567890",
  "email": "putri@email.com",
  "pekerjaan": "Karyawan Swasta",
  "pendidikan": "S1",
  "status_perkawinan": "Belum Kawin",
  "nama_kontak_darurat": "Bapak Wijaya",
  "hubungan_kontak_darurat": "Ayah",
  "no_telp_kontak_darurat": "081234567891",
  "alergi": "Tidak ada",
  "riwayat_penyakit_keluarga": "Tidak ada"
}
```

#### Update Patient
```
PUT /pasien.php?id=6
Content-Type: application/json

Request Body:
{
  "no_telp": "081999888777",
  "email": "putri.new@email.com"
}
```

#### Delete Patient
```
DELETE /pasien.php?id=6
```

---

### 5. Penyakit (ICD-10)

#### Get All Diseases
```
GET /penyakit.php
GET /penyakit.php?search=diabetes
GET /penyakit.php?kategori=Metabolik
```

#### Get Disease By ID
```
GET /penyakit.php?id=1
```

#### Create Disease
```
POST /penyakit.php
Content-Type: application/json

Request Body:
{
  "kode_icd": "B20",
  "nama_penyakit": "HIV Disease",
  "kategori": "Penyakit Infeksi",
  "deskripsi": "Human Immunodeficiency Virus",
  "gejala_umum": "Demam berkepanjangan, penurunan berat badan",
  "penanganan_umum": "ARV therapy, monitoring rutin"
}
```

#### Update Disease
```
PUT /penyakit.php?id=11
```

#### Delete Disease
```
DELETE /penyakit.php?id=11
```

---

### 6. Obat

#### Get All Medications
```
GET /obat.php
GET /obat.php?search=paracetamol
GET /obat.php?jenis=Tablet
GET /obat.php?kategori=Antibiotik
GET /obat.php?low_stock=true
```

#### Get Medication By ID
```
GET /obat.php?id=1
```

#### Create Medication
```
POST /obat.php
Content-Type: application/json

Request Body:
{
  "kode_obat": "OBT011",
  "nama_obat": "Ambroxol 30mg",
  "nama_generik": "Ambroxol",
  "jenis": "Tablet",
  "kategori": "Ekspektoran",
  "produsen": "Kimia Farma",
  "satuan": "strip",
  "harga_satuan": 7000,
  "stok": 200,
  "stok_minimum": 20,
  "tanggal_kadaluarsa": "2026-12-31",
  "deskripsi": "Obat pengencer dahak",
  "efek_samping": "Mual ringan",
  "kontraindikasi": "Hindari pada ibu hamil trimester 1"
}
```

#### Update Medication
```
PUT /obat.php?id=11
Content-Type: application/json

Request Body:
{
  "stok": 180,
  "harga_satuan": 7500
}
```

#### Delete Medication
```
DELETE /obat.php?id=11
```

---

### 7. Rekam Medis

#### Get All Medical Records
```
GET /rekam_medis.php
GET /rekam_medis.php?pasien_id=1
GET /rekam_medis.php?dokter_id=1
GET /rekam_medis.php?rumah_sakit_id=1
GET /rekam_medis.php?tanggal_dari=2024-01-01&tanggal_sampai=2024-01-31
GET /rekam_medis.php?search=andi

Response includes nested resep_obat array
```

#### Get Medical Record By ID
```
GET /rekam_medis.php?id=1

Response includes complete patient, doctor, hospital, disease info and prescriptions
```

#### Create Medical Record
```
POST /rekam_medis.php
Content-Type: application/json

Request Body:
{
  "no_rekam_medis": "RM2024010004",
  "pasien_id": 1,
  "dokter_id": 1,
  "rumah_sakit_id": 1,
  "penyakit_id": 2,
  "tanggal_kunjungan": "2024-01-15 10:00:00",
  "keluhan_utama": "Demam tinggi dan sakit kepala",
  "anamnesis": "Demam sejak 3 hari yang lalu",
  "pemeriksaan_fisik": "Keadaan umum baik",
  "tekanan_darah": "120/80",
  "suhu_tubuh": 38.5,
  "nadi": 88,
  "pernapasan": 20,
  "tinggi_badan": 170,
  "berat_badan": 68,
  "diagnosa": "Demam Tifoid",
  "diagnosa_sekunder": "",
  "tindakan": "Istirahat total, minum banyak air",
  "pemeriksaan_penunjang": "Lab: Widal Test positif",
  "catatan_dokter": "Kontrol 3 hari lagi",
  "status_kunjungan": "Rawat Jalan",
  "status_pulang": "Membaik",
  "biaya_pemeriksaan": 500000,
  "resep_obat": [
    {
      "obat_id": 2,
      "jumlah": 2,
      "dosis": "500mg",
      "frekuensi": "3x sehari",
      "waktu_konsumsi": "Sesudah makan",
      "durasi": "7 hari",
      "aturan_pakai": "Habiskan antibiotik",
      "catatan": "Jangan lupa makan dulu",
      "harga_satuan": 15000,
      "total_harga": 30000
    },
    {
      "obat_id": 1,
      "jumlah": 1,
      "dosis": "500mg",
      "frekuensi": "3x sehari",
      "waktu_konsumsi": "Bila demam",
      "durasi": "3 hari",
      "aturan_pakai": "Bila demam saja",
      "catatan": "",
      "harga_satuan": 5000,
      "total_harga": 5000
    }
  ]
}

Response (201):
{
  "success": true,
  "message": "Rekam medis berhasil ditambahkan",
  "data": { "id": 4 }
}
```

#### Update Medical Record
```
PUT /rekam_medis.php?id=4
Content-Type: application/json

Request Body:
{
  "status_pulang": "Sembuh",
  "catatan_dokter": "Pasien sudah sembuh total"
}
```

#### Delete Medical Record
```
DELETE /rekam_medis.php?id=4

Note: Resep obat akan terhapus otomatis (CASCADE)
```

---

### 8. Resep Obat

#### Get All Prescriptions
```
GET /resep_obat.php
GET /resep_obat.php?rekam_medis_id=1
GET /resep_obat.php?obat_id=2
```

#### Get Prescription By ID
```
GET /resep_obat.php?id=1
```

#### Create Prescription
```
POST /resep_obat.php
Content-Type: application/json

Request Body:
{
  "rekam_medis_id": 1,
  "obat_id": 3,
  "jumlah": 2,
  "dosis": "500mg",
  "frekuensi": "2x sehari",
  "waktu_konsumsi": "Pagi dan malam",
  "durasi": "14 hari",
  "aturan_pakai": "Diminum rutin",
  "catatan": "Jangan lupa kontrol gula darah",
  "harga_satuan": 8000,
  "total_harga": 16000
}
```

#### Update Prescription
```
PUT /resep_obat.php?id=5
Content-Type: application/json

Request Body:
{
  "jumlah": 3,
  "total_harga": 24000
}
```

#### Delete Prescription
```
DELETE /resep_obat.php?id=5
```

---

## 📤 Response Format

### Success Response
```json
{
  "success": true,
  "message": "Pesan sukses",
  "data": {
    // Data yang diminta
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Pesan error"
}
```

### HTTP Status Codes
- `200` - OK (GET, PUT, DELETE success)
- `201` - Created (POST success)
- `400` - Bad Request (Missing required fields, validation error)
- `401` - Unauthorized (Login failed)
- `404` - Not Found (Resource tidak ditemukan)
- `405` - Method Not Allowed
- `500` - Internal Server Error (Database error)

---

## 🧪 Testing

### Menggunakan Browser
Untuk testing GET request, bisa langsung buka di browser:
```
http://localhost/rekam_medis_api/rumah_sakit.php
http://localhost/rekam_medis_api/dokter.php?rumah_sakit_id=1
http://localhost/rekam_medis_api/pasien.php?search=andi
```

### Menggunakan Postman
1. Import collection dari dokumentasi ini
2. Set base URL: `http://localhost/rekam_medis_api/`
3. Untuk POST/PUT request:
   - Method: POST/PUT
   - Headers: `Content-Type: application/json`
   - Body: raw JSON

### Menggunakan cURL

#### GET Request
```bash
curl http://localhost/rekam_medis_api/dokter.php
```

#### POST Request (Login)
```bash
curl -X POST http://localhost/rekam_medis_api/auth.php \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"password"}'
```

#### POST Request (Create Patient)
```bash
curl -X POST http://localhost/rekam_medis_api/pasien.php \
  -H "Content-Type: application/json" \
  -d '{
    "no_rm": "RM0006",
    "nama": "Test Patient",
    "tanggal_lahir": "1990-01-01",
    "jenis_kelamin": "L",
    "alamat": "Jl. Test No. 1"
  }'
```

#### PUT Request
```bash
curl -X PUT "http://localhost/rekam_medis_api/pasien.php?id=6" \
  -H "Content-Type: application/json" \
  -d '{"no_telp":"081234567890"}'
```

#### DELETE Request
```bash
curl -X DELETE "http://localhost/rekam_medis_api/pasien.php?id=6"
```

---

## 📝 Notes

### Security Considerations
- Semua input sudah menggunakan `sanitizeInput()` dan `real_escape_string()`
- Password menggunakan `password_hash()` dengan `PASSWORD_DEFAULT`
- Token authentication masih sederhana (base64), untuk production sebaiknya gunakan JWT

### Foreign Key Constraints
- Semua foreign key menggunakan `ON DELETE CASCADE` atau `ON DELETE SET NULL`
- Hapus rumah sakit akan menghapus semua dokter dan rekam medis terkait
- Hapus rekam medis akan menghapus semua resep obat terkait

### Sample Data
Database sudah dilengkapi dengan:
- 3 users (admin, staff, dokter)
- 5 rumah sakit
- 8 dokter
- 7 jadwal dokter
- 5 pasien
- 10 penyakit (ICD-10)
- 10 obat
- 3 rekam medis
- 4 resep obat

---

## 📞 Support

Untuk pertanyaan atau bug report, silakan hubungi developer atau buat issue di repository.

---

**Last Updated:** Januari 2026  
**Version:** 1.0.0  
**Database:** MySQL 5.7+  
**PHP Version:** 7.4+
