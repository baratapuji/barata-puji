## Pernyataan Penggunaan AI

**Nama peserta:** Puji Barata
**Alat AI yang dipakai:** Claude (Anthropic) 

| Bagian / berkas | Bentuk bantuan AI | Cara saya memverifikasi |
| --- | --- | --- |
| `backend/app/Views/` (Web UI) | Membantu merombak desain antarmuka dari Tailwind ke Bootstrap 5, membuat komponen Modal (CRUD Pengguna & PD), dan merapikan styling CSS. | Mengecek tampilan di browser (Chrome), mencoba *resize* layar untuk responsivitas, dan memastikan form modal bisa terbuka serta menyimpan data dengan benar. |
| `backend/app/Services/` & `Controllers/` | Membantu membuat *Service Pattern* untuk CRUD Pengguna & Perangkat Daerah, serta validasi form backend. | Menguji langsung di web dengan menambah/mengedit data, memastikan password ter-*hash* di database, dan memastikan role (admin) hanya bisa diakses oleh admin. |
| `backend/app/Config/Routes.php` & API | Membantu menambahkan route baru untuk API Master Data yang akan dikonsumsi mobile. | Menguji endpoint via Postman/Web untuk memastikan JSON response sesuai dengan format standar API. |
| `mobile/lib/` (Flutter) | Membantu memisahkan *layer* (Service, State, UI), membuat tema aplikasi (`app_theme.dart`), merancang layar Settings API dinamis, dan layouting UI mobile. | Menjalankan aplikasi di Emulator Android, melakukan *Hot Restart*, dan menguji ganti URL API langsung dari HP fisik untuk memastikan koneksi dinamis berhasil. |

Saya menyatakan memahami seluruh kode yang saya serahkan dan sanggup menjelaskan serta mengubahnya tanpa bantuan AI.

Tanggal: 10 Desember 2026

Tanda tangan / nama: Puji Barata