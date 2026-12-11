# Sistem Pengelolaan Permintaan Pengembangan Aplikasi

Prototipe sistem pengelolaan permintaan pengembangan aplikasi perangkat daerah (Diskominfo Kabupaten Lampung Utara). Proyek terdiri dari **backend + API**, **web**, dan **aplikasi mobile Android**.

**Kode hash:** `ac6bc5a0e191033a6f87aabb5ae2f9075334bdb2`

**API MOBILE**
`https://trademarks-terrain-pty-lexington.trycloudflare.com/api`

## Daftar isi

1. [Identitas](#1-identitas)
2. [Arsitektur](#2-arsitektur)
3. [Instalasi dan menjalankan](#3-instalasi-dan-menjalankan)
4. [Mengatur alamat API dan memasang APK](#4-mengatur-alamat-api-dan-memasang-apk)
5. [Akun uji](#5-akun-uji)
6. [Alur status dan hak akses](#6-alur-status-dan-hak-akses)
7. [Daftar endpoint API](#7-daftar-endpoint-api)
8. [Keamanan](#8-keamanan)
9. [Status fitur](#9-status-fitur)
10. [Library pihak ketiga](#10-library-pihak-ketiga)

## 1. Identitas

| | |
|---|---|
| Nama peserta | Puji Barata |
| Backend dan web | CodeIgniter 4 (PHP 8.2), Bootstrap 5.3 |
| Mobile | Flutter (stable), Dart |
| Basis data | MySQL 8 / MariaDB |

Struktur repositori:

```
/backend    CodeIgniter 4 (web + API)
/mobile     Flutter (Android)
/docs       ERD dan dokumen pendukung
/release    APK
```

## 2. Arsitektur

Arsitektur client-server terpusat. Satu backend melayani web dan mobile.

- **Backend (CodeIgniter 4)** menangani validasi, aturan bisnis, hak akses per peran, dan penyimpanan data. Memakai pola **service**: seluruh aturan berada di `app/Services`, sedangkan controller hanya memanggil service. Web dan API memanggil service yang sama, sehingga aturan tidak berbeda antar klien.
- **Web (Bootstrap 5)** untuk Admin, Developer, dan Operator. Autentikasi memakai **JWT yang disimpan di cookie `httpOnly`** (masa berlaku 1 jam). Pesan sementara (flash) dan perlindungan CSRF tetap memakai sesi.
- **API (JSON)** untuk mobile. Autentikasi memakai **Bearer token JWT** (masa berlaku 7 hari). Controller API berada di `app/Controllers/Api`.
- **Mobile (Flutter)** untuk ketiga peran. Token disimpan di penyimpanan aman perangkat (Keystore Android).

Hak akses ditegakkan di backend pada dua lapis: filter rute (`webauth`, `apiauth`, `role`) dan pemeriksaan di service. Menyembunyikan tombol di aplikasi hanyalah kemudahan tampilan.

## 3. Instalasi dan menjalankan

### 3.1 Backend dan web

Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB.

1. Masuk ke folder `backend` lalu pasang dependensi:

   ```bash
   cd backend
   composer install
   ```

2. Salin berkas lingkungan:

   ```bash
   cp env .env
   ```

3. Buka `.env`, atur koneksi basis data dan **kunci JWT**:

   ```env
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = aplikasi-permintaan
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi

   jwt.secret = ISI_DENGAN_STRING_ACAK_MINIMAL_32_KARAKTER
   ```

   Buat kunci acak dengan:

   ```bash
   php -r "echo bin2hex(random_bytes(32));"
   ```

   Aplikasi menolak login bila `jwt.secret` kosong atau kurang dari 32 karakter. Jangan commit berkas `.env`.

4. Buat basis data kosong dengan nama yang sama seperti di `.env` (lewat phpMyAdmin atau MySQL).

5. Jalankan migrasi dan seeder:

   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```

6. Jalankan server:

   ```bash
   php spark serve --host 0.0.0.0 --port 8080
   ```

   Web dapat dibuka di `http://localhost:8080`. Agar dapat diakses dari HP di jaringan yang sama, gunakan IP komputer, misalnya `http://192.168.1.50:8080`.

Berkas lampiran disimpan di `backend/writable/uploads`, di luar folder `public`.

### 3.2 Mobile

Prasyarat: Flutter SDK, Android SDK (lokasi tanpa spasi pada path), emulator atau HP Android dengan USB debugging.

```bash
cd mobile
flutter pub get
flutter run --dart-define=API_URL=http://192.168.1.50:8080/api
```

Untuk emulator Android, alamat komputer adalah `10.0.2.2`, misalnya `http://10.0.2.2:8080/api`.

## 4. Mengatur alamat API dan memasang APK

### 4.1 Alamat API

Alamat API ditentukan saat build melalui parameter `API_URL`. Jika tidak diberikan, aplikasi memakai nilai bawaan di `mobile/lib/config.dart`. Gunakan alamat yang diakhiri `/api`, tanpa garis miring di ujung.

Aplikasi yang dipasang di HP asli harus dapat menjangkau server. Pilihannya: komputer dan HP satu jaringan Wi-Fi dengan alamat IP komputer, atau server yang dapat diakses lewat internet (HTTPS).

### 4.2 Membangun APK

```bash
cd mobile
flutter build apk --release --dart-define=API_URL=https://alamat-server-anda/api
```

Hasilnya ada di `mobile/build/app/outputs/flutter-apk/app-release.apk`. Salin ke folder `/release`.

### 4.3 Memasang APK

1. Ambil `app-release.apk` dari folder `/release`.
2. Kirim ke HP Android (kabel data, Google Drive, atau pesan).
3. Buka berkas di HP dan izinkan pemasangan dari sumber tidak dikenal bila diminta.

## 5. Akun uji

| Peran | Username | Password | Perangkat daerah |
|---|---|---|---|
| Admin | `admin` | `Admin#2026` | Diskominfo |
| Developer | `dev1` | `Dev#2026` | Diskominfo |
| Developer | `dev2` | `Dev#2026` | Diskominfo |
| Operator | `operator.dinas` | `Operator#2026` | Dinas Kesehatan |
| Operator | `operator.kecamatan` | `Operator#2026` | Kecamatan Kotabumi |

Akun ini hanya untuk pengujian. Ganti password sebelum sistem dipakai dengan data sesungguhnya.

## 6. Alur status dan hak akses

```
Diajukan -> Diverifikasi -> Disetujui -> Dikerjakan -> Selesai
    |
    +--> Ditolak (alasan wajib)
```

| Dari | Ke | Dilakukan oleh | Syarat |
|---|---|---|---|
| Diajukan | Diverifikasi | Admin | - |
| Diajukan | Ditolak | Admin | Alasan penolakan wajib |
| Diverifikasi | Disetujui | Admin | Prioritas dan developer wajib dipilih |
| Disetujui | Dikerjakan | Developer yang ditugaskan | - |
| Dikerjakan | Selesai | Developer yang ditugaskan | Catatan penyelesaian wajib |

Setiap perubahan status tercatat otomatis di riwayat status (siapa, kapan, dari dan ke status apa, catatan).

Cakupan data per peran:

| Peran | Dapat melihat | Dapat melakukan |
|---|---|---|
| Admin | Semua permintaan | Verifikasi, tolak, setujui dan tugaskan |
| Developer | Hanya permintaan yang ditugaskan kepadanya | Mulai dikerjakan, catatan progres, selesai |
| Operator | Hanya permintaan perangkat daerahnya | Mengajukan; mengubah, menghapus, dan mengelola lampiran milik sendiri selama berstatus Diajukan |

Catatan progres hanya dapat ditambahkan oleh developer yang ditugaskan saat status Dikerjakan, dan tidak mengubah status.

## 7. Daftar endpoint API

Autentikasi: header `Authorization: Bearer <token>`. Galat berupa JSON `{"pesan": "...", "galat": {...}}` dengan kode HTTP yang sesuai (401, 403, 404, 422).

| Metode | Path | Peran | Fungsi |
|---|---|---|---|
| POST | `/api/login` | Publik | Login, mengembalikan token dan data user |
| GET | `/api/saya` | Semua | Data user yang sedang login |
| GET | `/api/dashboard` | Semua | Ringkasan jumlah per status (dan per prioritas serta perangkat daerah untuk admin) |
| GET | `/api/opsi` | Semua | Daftar nilai pilihan (jenis permintaan) |
| GET | `/api/permintaan` | Semua | Daftar permintaan sesuai hak akses |
| GET | `/api/permintaan/{id}` | Semua | Detail, riwayat status, catatan progres, lampiran |
| POST | `/api/permintaan` | Operator | Ajukan permintaan |
| PUT | `/api/permintaan/{id}` | Operator | Ubah permintaan (pemohon, status Diajukan) |
| DELETE | `/api/permintaan/{id}` | Operator | Hapus permintaan (pemohon, status Diajukan) |
| POST | `/api/permintaan/{id}/status` | Admin, Developer | Ubah status (aturan lengkap di `StatusService`) |
| POST | `/api/permintaan/{id}/catatan` | Developer | Tambah catatan progres |
| POST | `/api/permintaan/{id}/lampiran` | Operator | Unggah lampiran (multipart, field `berkas`) |
| GET | `/api/lampiran/{id}` | Semua | Unduh lampiran (dicek hak aksesnya) |
| DELETE | `/api/lampiran/{id}` | Operator | Hapus lampiran |

Contoh login:

```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"Admin#2026"}'
```

Contoh memakai token:

```bash
curl http://localhost:8080/api/permintaan \
  -H "Authorization: Bearer <TOKEN_ANDA>"
```

## 8. Keamanan

- **Hak akses di backend.** Filter rute dan pemeriksaan di service. Mengganti ID di URL ke data milik pihak lain menghasilkan 403.
- **Lampiran aman.** Disimpan di `writable/uploads` (di luar `public`) dengan nama acak. Jenis file ditentukan dari isi file (bukan hanya ekstensi): hanya PDF, JPG, PNG, maksimal 2 MB. Nama asli dibersihkan, unduhan melewati pemeriksaan hak akses, dan header `X-Content-Type-Options: nosniff` dikirim.
- **Password** disimpan sebagai hash (`password_hash`).
- **JWT.** Kunci rahasia di `.env`. Setiap permintaan memeriksa ulang ke basis data bahwa user masih aktif dan memakai peran terbaru, sehingga menonaktifkan user langsung memutus aksesnya.
- **Cookie web** berstatus `httpOnly` dan `SameSite=Lax`. Formulir web dilindungi CSRF; endpoint `/api/*` dikecualikan karena memakai Bearer token.
- **Token mobile** disimpan di penyimpanan aman perangkat, bukan penyimpanan biasa.

## 9. Status fitur

### Selesai

- Login dan logout web (JWT di cookie `httpOnly`); login API (Bearer JWT).
- Hak akses tiga peran (Admin, Developer, Operator) ditegakkan di backend.
- Alur status lengkap beserta alasan penolakan dan riwayat status.
- Catatan progres developer.
- Lampiran dengan validasi ketat (PDF/JPG/PNG, maksimal 2 MB).
- Dashboard web dan API.
- Operator: ajukan, ubah, hapus permintaan dan lampiran (web dan mobile).
- Mobile: login, dashboard, daftar, detail (riwayat, catatan progres, lampiran), aksi status sesuai peran, ajukan/ubah/hapus, unggah dan buka lampiran, logout.

### Belum selesai

- Master data web untuk Admin: CRUD Pengguna dan Perangkat Daerah.
- Endpoint `/api/logout` dengan pencabutan token. Saat ini logout pada mobile menghapus token di perangkat, sedangkan token tetap sah di server hingga kedaluwarsa (7 hari) atau user dinonaktifkan.
- Layar pengaturan alamat API di dalam aplikasi mobile (saat ini lewat parameter build `API_URL`).
- Mode offline: membutuhkan sinkronisasi basis data lokal; aplikasi saat ini bergantung pada koneksi langsung ke API agar validasi status tetap akurat.

## 10. Library pihak ketiga

**Backend dan web**

- CodeIgniter 4 (framework PHP)
- `firebase/php-jwt` (JWT)
- Bootstrap 5.3 (CSS)

**Mobile (Flutter)**

- `provider` (state management)
- `http` (komunikasi API)
- `flutter_secure_storage` (penyimpanan token)
- `file_picker` (memilih berkas)
- `path_provider` (folder sementara untuk unduhan)
- `open_filex` (membuka lampiran)
