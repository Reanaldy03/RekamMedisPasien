# Rekam Medis Pasien - Ionic Frontend

**Aplikasi Mobile untuk Sistem Manajemen Rekam Medis Rumah Sakit**  
Frontend menggunakan Ionic Angular + Backend PHP Native API

![Ionic](https://img.shields.io/badge/Ionic-7-blue)
![Angular](https://img.shields.io/badge/Angular-18-red)
![TypeScript](https://img.shields.io/badge/TypeScript-5-blue)

---

## 📋 Daftar Isi

- [Tentang Aplikasi](#-tentang-aplikasi)
- [Tech Stack](#-tech-stack)
- [Fitur Utama](#-fitur-utama)
- [Prerequisites](#-prerequisites)
- [Setup & Installation](#-setup--installation)
- [Struktur Aplikasi](#-struktur-aplikasi)
- [Services](#-services)
- [Environment Configuration](#-environment-configuration)
- [Development](#-development)
- [Build & Deployment](#-build--deployment)

---

## 📱 Tentang Aplikasi

**Rekam Medis Pasien** adalah aplikasi mobile berbasis Ionic Angular yang dirancang untuk memudahkan manajemen rekam medis di rumah sakit. Aplikasi ini menyediakan interface yang user-friendly untuk:

- Manajemen data pasien
- Manajemen data dokter dan rumah sakit
- Pencatatan rekam medis lengkap dengan resep obat
- Dashboard statistik
- Master data penyakit (ICD-10) dan obat

---

## 🛠️ Tech Stack

### Frontend
- **Ionic Framework** `7.x` - Hybrid mobile framework
- **Angular** `18.x` - Web application framework
- **TypeScript** `5.x` - Programming language
- **RxJS** - Reactive programming
- **Ionic Components** - UI components

### Backend
- **PHP Native** - REST API
- **MySQL** - Database
- Lihat dokumentasi lengkap di: [`api/README.md`](api/README.md)

---

## ✨ Fitur Utama

### 1. **Authentication**
- ✅ Login dengan username & password
- ✅ Session management dengan localStorage
- ✅ Auto-redirect ke login jika belum authenticated
- ✅ Logout functionality

### 2. **Dashboard (Tab 1)**
- 📊 Statistik total:
  - Total Pasien
  - Total Dokter
  - Total Rumah Sakit
  - Total Rekam Medis
- 📋 Recent medical records
- 👤 Profile shortcut

### 3. **Rumah Sakit (Tab 2)**
- 📋 List semua rumah sakit
- 🔍 Pencarian rumah sakit
- ➕ Tambah rumah sakit baru
- ✏️ Edit data rumah sakit
- 🗑️ Hapus rumah sakit
- 📄 Detail lengkap rumah sakit

### 4. **Dokter (Tab 3)**
- 📋 List semua dokter dengan info rumah sakit
- 🔍 Filter by rumah sakit
- 🔍 Filter by spesialisasi
- ➕ Tambah dokter baru
- ✏️ Edit profil dokter
- 🗑️ Hapus dokter
- 📄 Detail lengkap dokter

### 5. **Pasien (Tab 4)**
- 📋 List semua pasien
- 🔍 Pencarian pasien (nama, NIK, No. RM)
- ➕ Tambah pasien baru
- ✏️ Edit data pasien
- 🗑️ Hapus pasien
- 📄 Detail lengkap pasien dengan:
  - Data pribadi
  - Kontak darurat
  - Riwayat alergi
  - Riwayat penyakit keluarga

### 6. **Rekam Medis (Tab 5)**
- 📋 List semua rekam medis
- 🔍 Filter by pasien
- 🔍 Filter by dokter
- 🔍 Filter by rumah sakit
- ➕ Tambah rekam medis baru dengan:
  - Keluhan utama
  - Anamnesis
  - Pemeriksaan fisik (vital signs)
  - Diagnosa
  - Tindakan
  - Resep obat (multiple)
- ✏️ Edit rekam medis
- 🗑️ Hapus rekam medis
- 📄 Detail lengkap rekam medis dengan resep

### 7. **Master Data (Tab 6)**
- 🏥 **Penyakit (ICD-10)**
  - List penyakit dengan kode ICD
  - Tambah/Edit/Hapus penyakit
  - Kategori penyakit
  - Gejala dan penanganan umum
  
- 💊 **Obat**
  - List obat dengan stok
  - Tambah/Edit/Hapus obat
  - Filter by jenis obat
  - Alert untuk stok rendah
  - Info harga dan kadaluarsa

### 8. **Profile Management**
- 👤 View profile user
- ✏️ Edit profile
- 🔐 Change password
- 🚪 Logout

---

## 📦 Prerequisites

Sebelum menjalankan aplikasi, pastikan sudah menginstall:

- **Node.js** `18.x` atau lebih tinggi
- **npm** `9.x` atau lebih tinggi
- **Ionic CLI** `7.x`
  ```bash
  npm install -g @ionic/cli
  ```
- **Angular CLI** (optional)
  ```bash
  npm install -g @angular/cli
  ```

### Backend Requirements
- **XAMPP** atau server PHP + MySQL
- **PHP** `7.4+`
- **MySQL** `5.7+`

Lihat setup backend di: [`api/README.md`](api/README.md)

---

## 🚀 Setup & Installation

### 1. Clone Repository
```bash
git clone https://github.com/YOUR_USERNAME/RekamMedisPasien.git
cd RekamMedisPasien/src
```

### 2. Install Dependencies
```bash
npm install
```

### 3. Setup Backend API
Ikuti panduan di [`api/README.md`](api/README.md):
1. Import database dari `api/setup_database.sql`
2. Copy folder `api` ke `C:\xampp\htdocs\rekam_medis_api\`
3. Start XAMPP (Apache + MySQL)
4. Test API endpoint

### 4. Configure API URL
Edit file [`environments/environment.ts`](file:///c:/Users/reana/OneDrive/Dokumen/Pemograman%20Mobile/RekamMedisPasien/src/environments/environment.ts):
```typescript
export const environment = {
  production: false,
  apiUrl: 'http://localhost/rekam_medis_api'
};
```

### 5. Run Development Server
```bash
ionic serve
```

Aplikasi akan berjalan di `http://localhost:8100`

### 6. Login
Gunakan credentials default (lihat [`api/README.md`](api/README.md)):
- **Username:** `admin`
- **Password:** `password`

---

## 📁 Struktur Aplikasi

```
src/
├── api/                        # Backend PHP API
│   ├── README.md               # API documentation
│   ├── setup_database.sql      # Database setup script
│   ├── config.php              # Database config
│   └── *.php                   # API endpoints
│
├── app/                        # Angular application
│   ├── login/                  # Login page
│   ├── profile/                # Profile page
│   ├── tab1/                   # Dashboard
│   ├── tab2/                   # Rumah Sakit
│   ├── tab3/                   # Dokter
│   ├── tab4/                   # Pasien
│   ├── tab5/                   # Rekam Medis
│   ├── tab6/                   # Master Data (Penyakit & Obat)
│   ├── tabs/                   # Tab navigation
│   ├── *-modal/                # Modal components
│   ├── app-routing.module.ts   # Routing configuration
│   └── app.module.ts           # App module
│
├── services/                   # Angular services
│   ├── auth.service.ts         # Authentication
│   ├── database.service.ts     # SQLite local storage
│   ├── dokter.service.ts       # Dokter API
│   ├── obat.service.ts         # Obat API
│   ├── pasien.service.ts       # Pasien API
│   ├── penyakit.service.ts     # Penyakit API
│   ├── rekam-medis.service.ts  # Rekam Medis API
│   └── rumah-sakit.service.ts  # Rumah Sakit API
│
├── guards/                     # Route guards
│   └── auth.guard.ts           # Authentication guard
│
├── environments/               # Environment config
│   ├── environment.ts          # Development config
│   └── environment.prod.ts     # Production config
│
├── theme/                      # Global styles
│   └── variables.scss          # CSS variables
│
├── assets/                     # Static assets
│   └── icon/                   # Icons
│
├── global.scss                 # Global SCSS
├── index.html                  # HTML entry point
├── main.ts                     # TypeScript entry point
└── README.md                   # This file
```

---

## 🔧 Services

### 1. **AuthService** ([`auth.service.ts`](file:///c:/Users/reana/OneDrive/Dokumen/Pemograman%20Mobile/RekamMedisPasien/src/services/auth.service.ts))
```typescript
- login(username, password): Observable<any>
- register(userData): Observable<any>
- logout(): void
- get currentUserValue: User
- get currentUser: Observable<User>
```

### 2. **RumahSakitService**
```typescript
- getAll(): Observable<ApiResponse>
- getById(id): Observable<ApiResponse>
- create(data): Observable<ApiResponse>
- update(id, data): Observable<ApiResponse>
- delete(id): Observable<ApiResponse>
```

### 3. **DokterService**
```typescript
- getAll(params?): Observable<ApiResponse>
- getById(id): Observable<ApiResponse>
- create(data): Observable<ApiResponse>
- update(id, data): Observable<ApiResponse>
- delete(id): Observable<ApiResponse>
```

### 4. **PasienService**
```typescript
- getAll(searchTerm?): Observable<ApiResponse>
- getById(id): Observable<ApiResponse>
- create(data): Observable<ApiResponse>
- update(id, data): Observable<ApiResponse>
- delete(id): Observable<ApiResponse>
```

### 5. **RekamMedisService**
```typescript
- getAll(filters?): Observable<ApiResponse>
- getById(id): Observable<ApiResponse>
- create(data): Observable<ApiResponse>
- update(id, data): Observable<ApiResponse>
- delete(id): Observable<ApiResponse>
```

### 6. **PenyakitService**
```typescript
- getAll(params?): Observable<ApiResponse>
- getById(id): Observable<ApiResponse>
- create(data): Observable<ApiResponse>
- update(id, data): Observable<ApiResponse>
- delete(id): Observable<ApiResponse>
```

### 7. **ObatService**
```typescript
- getAll(params?): Observable<ApiResponse>
- getById(id): Observable<ApiResponse>
- create(data): Observable<ApiResponse>
- update(id, data): Observable<ApiResponse>
- delete(id): Observable<ApiResponse>
```

### 8. **DatabaseService**
```typescript
- initializeDatabase(): Promise<void>
- Offline storage dengan SQLite
- Sync mechanism
```

---

## ⚙️ Environment Configuration

### Development ([`environment.ts`](file:///c:/Users/reana/OneDrive/Dokumen/Pemograman%20Mobile/RekamMedisPasien/src/environments/environment.ts))
```typescript
export const environment = {
  production: false,
  apiUrl: 'http://localhost/rekam_medis_api'
};
```

### Production ([`environment.prod.ts`](file:///c:/Users/reana/OneDrive/Dokumen/Pemograman%20Mobile/RekamMedisPasien/src/environments/environment.prod.ts))
```typescript
export const environment = {
  production: true,
  apiUrl: 'https://your-production-api.com/api'
};
```

---

## 💻 Development

### Running Development Server
```bash
# Serve dengan live reload
ionic serve

# Serve dengan specific port
ionic serve --port=8200

# Serve dengan lab mode (iOS & Android side-by-side)
ionic serve --lab
```

### Testing on Mobile Device

#### Android
```bash
# Add Android platform
ionic capacitor add android

# Build and run
ionic capacitor run android

# Or open in Android Studio
ionic capacitor open android
```

#### iOS (macOS only)
```bash
# Add iOS platform
ionic capacitor add ios

# Build and run (requires Xcode)
ionic capacitor run ios

# Or open in Xcode
ionic capacitor open ios
```

### Code Formatting & Linting
```bash
# Run linter
ng lint

# Fix linting issues
ng lint --fix

# Format code (if using Prettier)
npm run format
```

### Generate Components
```bash
# Generate new page
ionic generate page pages/my-page

# Generate new service
ionic generate service services/my-service

# Generate new component
ionic generate component components/my-component
```

---

## 🏗️ Build & Deployment

### Build for Web
```bash
# Development build
ionic build

# Production build
ionic build --prod
```
Output: `www/` folder

### Build for Android
```bash
# Sync with Capacitor
ionic capacitor sync android

# Build APK
cd android
./gradlew assembleDebug

# Build AAB for Play Store
./gradlew bundleRelease
```

### Build for iOS
```bash
# Sync with Capacitor
ionic capacitor sync ios

# Open in Xcode and build
ionic capacitor open ios
```

---

## 🔐 Authentication Flow

```mermaid
graph TD
    A[Start App] --> B{Logged In?}
    B -->|No| C[Redirect to /login]
    B -->|Yes| D[Show Tabs/Dashboard]
    C --> E[User Login]
    E --> F{Valid Credentials?}
    F -->|No| G[Show Error]
    F -->|Yes| H[Save User to localStorage]
    H --> I[Navigate to /tabs/tab1]
    G --> E
    D --> J[User Actions]
    J --> K{Logout?}
    K -->|Yes| L[Clear localStorage]
    K -->|No| J
    L --> C
```

---

## 📱 Screenshots

> TODO: Add screenshots of the app

---

## 🐛 Troubleshooting

### API Connection Error
- Pastikan XAMPP sudah berjalan (Apache + MySQL)
- Check API URL di `environment.ts`
- Test API endpoint di browser: `http://localhost/rekam_medis_api/rumah_sakit.php`

### CORS Error
- Pastikan `config.php` sudah include CORS headers (lihat [`api/README.md`](api/README.md))

### Database Error
- Pastikan database `rekam_medis` sudah diimport
- Check credentials di `api/config.php`

### Build Error
```bash
# Clear cache and reinstall
rm -rf node_modules
npm cache clean --force
npm install
```

### Port Already in Use
```bash
# Kill process on port 8100
# Windows
netstat -ano | findstr :8100
taskkill /PID <PID> /F

# Linux/Mac
lsof -ti:8100 | xargs kill
```

---

## 📚 Additional Resources

- [Ionic Documentation](https://ionicframework.com/docs)
- [Angular Documentation](https://angular.dev)
- [Capacitor Documentation](https://capacitorjs.com/docs)
- **Backend API Docs**: [`api/README.md`](api/README.md)

---

## 👥 Team & Contributors

- Developer: [Your Name]
- Project: Aplikasi Rekam Medis Pasien
- Version: 1.0.0

---

## 📄 License

This project is for educational purposes.

---

## 🔄 Changelog

### v1.0.0 (2026-01-13)
- ✅ Initial release
- ✅ Login & Authentication
- ✅ Dashboard with statistics
- ✅ CRUD Rumah Sakit
- ✅ CRUD Dokter
- ✅ CRUD Pasien
- ✅ CRUD Rekam Medis with Resep
- ✅ Master Data: Penyakit & Obat
- ✅ Profile Management

---

**Happy Coding! 🚀**
