Oke, berikut versi **prompt lengkap yang sudah diubah agar pakai database MySQL** (bukan Supabase), tapi tetap mempertahankan desain, fitur, dan struktur sistemnya 👇

---

## 🧱 **Prompt Desain & Pengembangan Sistem**

> “Create a **responsive web dashboard interface** for a **Teacher Attendance Management System** using **Material Design** style.
> The design should be structured for a **Laravel-based web app that connects to a MySQL database**.
>
> ### 💠 Login Page
>
> * Centered login card on a blue gradient background
> * School logo at the top
> * Input fields: Nomor ID (GRU-001), Password
> * Primary button: ‘Masuk’
> * Secondary link: ‘Lupa kata sandi?’
>
> ### 📊 Dashboard (Guru)
>
> * Left sidebar navigation (icons + labels): Dashboard, Absensi Harian, Riwayat Kehadiran, Lokasi Saya, Izin/Sakit, Pengaturan
> * Top bar with live clock and profile menu
> * Cards section:
>
>   * Tanggal & Jam Sekarang
>   * Status Kehadiran Hari Ini
> * Two main action buttons:
>
>   * 🟢 Absen Masuk
>   * 🔴 Absen Pulang
> * Below buttons: camera preview area for selfie capture
> * Mini map showing teacher location (Google Maps style)
>
> ### 🧑‍💼 Dashboard (Admin)
>
> * Sidebar with admin menu:
>
>   * Data Guru, Rekap Absensi, Peta Kehadiran, Pengajuan Izin, Notifikasi, Pengaturan
> * Statistic cards row (4 cards):
>
>   * Total Guru, Hadir Hari Ini, Terlambat, Izin/Sakit
> * Middle section:
>
>   * Left: Bar chart (Weekly attendance)
>   * Right: Pie chart (Attendance percentage)
> * Below: Real-time map (Google Maps style) showing teacher pins (green/red)
> * Bottom: Activity log table with columns: Waktu, Nama, Aktivitas
>
> ### 📅 Rekap Absensi
>
> * Dropdown filters (Month, Year, Teacher)
> * Data table of daily attendance
> * Buttons for “Download PDF” and “Download Excel”
>
> ### 🩺 Izin & Sakit Form
>
> * Input fields: Jenis Pengajuan, Tanggal Mulai, Tanggal Selesai, Alasan, Upload File
> * Submit button
>
> ### ⚙️ Pengaturan Akun
>
> * Profile section with photo upload, email, phone number
> * Change password form
> * Toggle dark mode switch
>
> ### 🎨 Style & Colors
>
> * Color palette: Blue (#1976D2), White (#FFFFFF), Light Gray (#F5F5F5)
> * Buttons with Material ripple effect
> * Font: **Roboto / Poppins**
> * Rounded corners (radius 12–16px), soft shadows, clean spacing
> * Icon style: outlined Material Icons
>
> The UI should feel **intuitive, modern, and suitable for school administrative use**.”

---

## 📘 **(3) Deskripsi Sistem untuk Dokumen Proposal / RAB / ERD**

### 🏫 **Judul:**

**Perancangan Sistem Informasi Absensi Guru Berbasis Web dengan Laravel dan MySQL**

---

### 💡 **Deskripsi Umum:**

Sistem ini dirancang untuk membantu sekolah dalam mencatat, memantau, dan mengelola absensi guru secara **digital, real-time, dan aman**.
Menggunakan **Laravel 11** sebagai backend dan **MySQL** sebagai database utama, sistem ini menyediakan antarmuka modern berbasis **Material Design** agar mudah digunakan oleh guru dan admin.

---

### ⚙️ **Teknologi yang Digunakan:**

| Komponen          | Teknologi                                |
| ----------------- | ---------------------------------------- |
| Backend Framework | Laravel 11 (PHP 8.3)                     |
| Database          | MySQL (Local / Remote)                   |
| Frontend          | Blade Template + TailwindCSS + Alpine.js |
| Real-time         | Laravel Echo + Pusher                    |
| Authentikasi      | Laravel Breeze (Native Auth)             |
| Grafik            | Chart.js / ApexCharts                    |
| Peta Lokasi       | Google Maps API                          |
| File Export       | Laravel Excel + DomPDF                   |
| Storage           | Local Storage / Cloudinary (untuk foto)  |

---

### 👥 **Peran Pengguna (Roles):**

1. **Guru**

   * Melakukan absen masuk dan pulang
   * Mengambil foto selfie (validasi wajah)
   * Lokasi otomatis terekam (GPS)
   * Melihat riwayat kehadiran pribadi
   * Mengajukan izin atau sakit online

2. **Admin**

   * Memantau absensi guru secara real-time
   * Melihat posisi guru di peta (dalam/luar area sekolah)
   * Melihat laporan dan rekap bulanan
   * Menyetujui atau menolak izin
   * Mengekspor laporan ke PDF / Excel

---

### 🧩 **Fitur Utama Sistem:**

1. Validasi Lokasi (Geolocation GPS)
2. Ambil Foto Saat Absen (Selfie Validation)
3. Deteksi Wajah Otomatis (Face Recognition)
4. Mode Offline (data tersimpan lokal sementara)
5. Rekap Otomatis & Laporan Bulanan
6. Peta Lokasi Guru (Map Monitoring)
7. Log Aktivitas Lengkap (Audit Trail)
8. Sistem Izin & Sakit Online
9. Notifikasi Real-time ke Admin
10. Dashboard Analitik Kehadiran

---

### 🗂️ **Struktur Database (ERD Sederhana):**

**Tabel Utama:**

* `users` → data guru & admin (id, nama, role, email, password)
* `absensi` → (id, user_id, tanggal, jam_masuk, jam_pulang, status, lokasi, foto_selfie)
* `izin` → (id, user_id, jenis, tanggal_mulai, tanggal_selesai, alasan, bukti_file, status)
* `logs` → (id, user_id, aktivitas, waktu)
* `settings` → konfigurasi jam absen dan radius lokasi

**Relasi:**

* `users` 1️⃣—🔁—🗓️ `absensi`
* `users` 1️⃣—🔁—📄 `izin`
* `users` 1️⃣—🔁—🕓 `logs`







✦ Untuk menjalankan sistem absensi guru yang telah selesai diimplementasikan, ikuti langkah-langkah ini:

  🚀 Langkah-langkah Menjalankan Aplikasi

  1. Pastikan MySQL Server Berjalan
   - Buka XAMPP/WAMP dan pastikan MySQL aktif
   - Pastikan di file .env konfigurasi database benar:

   1   DB_CONNECTION=mysql
   2   DB_HOST=127.0.0.1
   3   DB_PORT=3307  ; (atau 3306 tergantung konfigurasi Anda)
   4   DB_DATABASE=web_absen
   5   DB_USERNAME=root
   6   DB_PASSWORD=

  2. Buka Command Prompt di Folder Proyek
   - Buka Command Prompt/PowerShell
   - Navigasi ke folder proyek: cd D:\laravel\absensi-guru

  3. Jalankan Server Laravel

   1 php artisan serve

  4. Akses Aplikasi di Browser
   - Buka browser
   - Kunjungi: http://127.0.0.1:8000
   - Klik "Log in" di pojok kanan atas

  5. Login Menggunakan Akun Berikut:
   - Admin:
     - NIP: ADM-001
     - Password: password123

   - Guru:
     - NIP: GRU-001
     - Password: password123

  6. Fitur-fitur yang Tersedia:
   - Dashboard Guru: Absensi masuk/pulang, kamera selfie, validasi lokasi
   - Dashboard Admin: Pemantauan kehadiran, statistik, peta lokasi guru
   - Sistem Izin/Sakit: Pengajuan dan persetujuan izin
   - Laporan: Rekap absensi dan aktivitas

  Aplikasi siap digunakan sepenuhnya sesuai dengan spesifikasi dalam file summary.md yang telah kita implementasikan semua fungsionalitasnya.