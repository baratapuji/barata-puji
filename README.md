Sistem Pengelolaan Permintaan Pengembangan Aplikasi
Prototipe Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah (Diskominfo Kabupaten Lampung Utara). Proyek ini terdiri dari Web Backend/API, Frontend Web, dan Aplikasi Mobile (Android).

Kode HASH : ac6bc5a0e191033a6f87aabb5ae2f9075334bdb2

1. Identitas
Nama Peserta: Puji Barata

Backend & Web: CodeIgniter 4 (PHP 8.2) & Bootstrap 5.3

Mobile: Flutter 3.x (Stable Channel) & Dart 3.x

Database: MySQL 8 / MariaDB

2. Gambaran Arsitektur
Aplikasi ini menggunakan arsitektur Client-Server terpusat:

Backend & API (CodeIgniter 4): Menangani logika bisnis, keamanan, validasi, role-based access control (RBAC), dan penyimpanan data ke database MySQL. Menggunakan pola Service Pattern agar Controller tetap tipis.

Web Frontend (Bootstrap 5): Antarmuka web untuk Admin, Developer, dan Operator yang berkomunikasi ke backend melalui Session/Cookie.

Mobile App (Flutter): Aplikasi Android untuk Operator melihat status dan Developer melihat tugas. Berkomunikasi dengan Backend menggunakan REST API (Bearer Token).

3. Kebutuhan Sistem & Instalasi
A. Backend & Web (CodeIgniter 4)
Pastikan PHP 8.2+, Composer, dan MySQL terinstal.

Clone repositori ini dan masuk ke folder backend.

Jalankan composer install.

Salin file env menjadi .env (cp env .env).

Buka .env dan atur koneksi database:

env
database.default.hostname = localhost
database.default.database = aplikasi_permintaan
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
Buat database kosong bernama aplikasi_permintaan di phpMyAdmin/MySQL.

Jalankan migrasi dan seeder:

bash
php spark migrate
php spark db:seed DatabaseSeeder
Jalankan server lokal:

bash
php spark serve --host 0.0.0.0 --port 8080
(Gunakan IP lokal komputer Anda untuk diakses oleh HP, misal http://192.168.1.50:8080)

B. Mobile (Flutter)
Pastikan Flutter SDK terinstal.

Masuk ke folder mobile.

Jalankan flutter pub get.

Buka Emulator atau sambungkan HP Android via USB.

Jalankan aplikasi: flutter run.

4. Cara Mengatur API Mobile & Memasang APK
A. Mengatur Alamat Server API (Tanpa Ubah Kode)
Aplikasi mobile telah dilengkapi dengan fitur layar pengaturan:

Buka aplikasi mobile.

Di halaman Login, klik ikon Gear (⚙️) di pojok kanan atas.

Ubah URL API sesuai dengan IP komputer server lokal Anda (contoh: http://192.168.1.50:8080/api).

Klik Simpan Pengaturan, lalu login.

B. Memasang APK
Ambil file app-release.apk di folder /release.

Kirim file ke HP Android (via kabel data, Google Drive, atau WhatsApp).

Buka file APK di HP, izinkan "Install from Unknown Sources" jika diminta.

APK dapat berjalan di Android 10 ke atas.

5. Daftar Akun Uji
Peran	Username	Password	Perangkat Daerah
Admin Diskominfo	admin	Admin#2026	DISKOMINFO
Developer	dev1	Dev#2026	DISKOMINFO
Developer	dev2	Dev#2026	DISKOMINFO
Operator	operator.dinas	Operator#2026	Dinas Kesehatan
Operator	operator.kecamatan	Operator#2026	Kecamatan Kotabumi
6. Daftar Endpoint API (Wajib)
Semua respons API menggunakan format JSON {"success": boolean, "message": string, "data": mixed}.
Autentikasi menggunakan Bearer Token (JWT) untuk endpoint yang dilindungi.

Metode	Path	Autentikasi	Fungsi
POST	/api/login	Tidak	Login, mengembalikan token dan data user
POST	/api/logout	Bearer Token	Logout, mencabut token
GET	/api/me	Bearer Token	Mendapatkan data user yang sedang login
GET	/api/permintaan	Bearer Token	List permintaan sesuai hak akses role (Opsional: ?status=diajukan)
GET	/api/permintaan/{id}	Bearer Token	Detail permintaan beserta riwayat status
Contoh Pemakaian (GET /api/permintaan):

bash
curl -X GET http://localhost:8080/api/permintaan \
-H "Authorization: Bearer <TOKEN_ANDA>"
Endpoint Tambahan: GET /api/pengguna & GET /api/perangkat-daerah (khusus admin untuk mobile).

7. Fitur Selesai & Belum Selesai
✅ Fitur yang Selesai:
Autentikasi: Login/Logout Web (Session) & Mobile (JWT Token).

Role-Based Access Control (RBAC): Admin, Developer, Operator (ditegakkan di backend).

Alur Bisnis Permintaan: Dari Diajukan -> Diverifikasi -> Disetujui -> Dikerjakan -> Selesai (beserta alasan penolakan).

Unggah Lampiran: Validasi ketat PDF/JPG/PNG maksimal 2MB.

Riwayat Status & Catatan Progres: Tercatat otomatis setiap ada perubahan.

Master Data (Web): CRUD Pengguna dan Perangkat Daerah oleh Admin (menggunakan Modal).

Dashboard Web: Ringkasan statistik berdasarkan status dan perangkat daerah.

Mobile App: Login, List Permintaan, Detail Permintaan (dengan timeline), Ganti URL API, dan Logout.

Offline Mode: Memerlukan sinkronisasi database lokal yang kompleks; saat ini mengandalkan koneksi langsung ke API untuk memastikan validasi status tetap real-time.

8. Library & Template Pihak Ketiga
Web (Backend & Frontend):

CodeIgniter 4 (Framework PHP)

Bootstrap 5.3 (CSS Framework)

Bootstrap Icons

DataTables (Tabel interaktif)

jQuery

Google Fonts (Plus Jakarta Sans)

Mobile (Flutter):

provider (State Management)

http (Komunikasi API)

flutter_secure_storage (Penyimpanan token aman)

shared_preferences (Penyimpanan URL API)

google_fonts (Tipografi)

file_picker & open_filex (Manajemen berkas lampiran)
