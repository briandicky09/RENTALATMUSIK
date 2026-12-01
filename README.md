<div align="center">

<h3>Sistem Rental Alat Musik — Aplikasi Manajemen Sewa Inventaris Studio &amp; Peralatan Musik</h3>

[![PHP](https://img.shields.io/badge/PHP-PDO_MySQL-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-2563EB?style=for-the-badge)](LICENSE)

<p>
  <a href="#fitur-utama">Fitur Utama</a> •
  <a href="#alur-transaksi">Alur Transaksi</a> •
  <a href="#tech-stack--struktur">Tech Stack</a> •
  <a href="#cara-menjalankan">Cara Menjalankan</a>
</p>

</div>

---

## Tentang Sistem Rental Alat Musik

**Sistem Rental Alat Musik** adalah aplikasi web administrasi penyewaan peralatan musik berbasis **PHP Native (PDO MySQL)** dan **Bootstrap 5**.  
Aplikasi ini mengelola inventaris alat musik (Gitar, Bass, Drum, Keyboard, Sound System), data pelanggan, transaksi peminjaman &amp; pengembalian dalam transaksi database (`PDO::beginTransaction()`), perhitungan denda keterlambatan, pencarian cepat, serta dashboard statistik pendapatan bulanan.

---

## Fitur Utama

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>Dashboard &amp; Master Data</h3>
      <ul>
        <li><b>Dashboard Statistik (<code>index.php</code>)</b>: Ringkasan total pendapatan selesai, jumlah alat sedang disewa, total inventaris, peringatan sewa terlambat/jatuh tempo hari ini, grafik tren 6 bulan, dan aktivitas terkini.</li>
        <li><b>Manajemen Alat Musik (<code>alat.php</code>)</b>: CRUD inventaris lengkap (kode alat, nama, kategori <i>Gitar/Bass/Drum/Keyboard/Sound System</i>, tarif sewa harian, dan status <i>Tersedia / Sedang Disewa</i>).</li>
        <li><b>Data Pelanggan &amp; Pencarian</b>: Pengelolaan daftar penyewa (<code>pelanggan.php</code>) serta pencarian lintas data (<code>search.php</code>).</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>Transaksi Sewa, Laporan &amp; Keamanan</h3>
      <ul>
        <li><b>Transaksi Rental Atomik (<code>transaksi.php</code>)</b>: Validasi ketersediaan alat, kalkulasi otomatis durasi sewa &times; harga harian, pencatatan jaminan, dan pemrosesan dalam <code>beginTransaction()</code>.</li>
        <li><b>Laporan &amp; Profil Admin</b>: Rekapitulasi transaksi &amp; denda (<code>laporan.php</code>) serta manajemen profil pengguna (<code>profile.php</code>).</li>
        <li><b>Autentikasi Sesi &amp; PDO Prepared Statements</b>: Proteksi halaman berbasis sesi (<code>require_login()</code>), hashing password, dan helper sanitasi HTML (<code>e()</code>).</li>
      </ul>
    </td>
  </tr>
</table>

---

## Alur Transaksi

```mermaid
flowchart LR
    A["Login Admin\nlogin.php"] --> B["Dashboard Statistik\nindex.php · Cek Jatuh Tempo"]
    B --> C["Kelola Inventaris &amp; Pelanggan\nalat.php · pelanggan.php"]
    C --> D["Catat Transaksi Rental\ntransaksi.php (beginTransaction)"]
    D --> E["Pengembalian &amp; Denda\nRekapitulasi laporan.php"]
```

---

## Tech Stack &amp; Struktur

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend &amp; Database** | PHP Native (`session` auth, `password_verify`, PDO Prepared Statements) • MySQL (`utf8mb4`) |
| **Frontend &amp; Layout** | Bootstrap 5 • Custom CSS (`assets/css/style.css`) • Vanilla JS (`assets/js/app.js`) |
| **Konfigurasi DB Default** | Host `localhost`, DB `rental_alat_musik`, User `root` ([config/database.php](config/database.php)) |

<details>
<summary><b>Struktur Berkas Proyek</b></summary>

```text
RENTALATMUSIK/
├── config/database.php          # Koneksi PDO MySQL, session, helper rupiah() & require_login()
├── includes/                    # header.php, sidebar.php, topbar.php, footer.php
├── assets/                      # css/style.css & js/app.js
├── index.php                    # Dashboard statistik & tren pendapatan 6 bulan
├── alat.php                     # CRUD master alat musik
├── pelanggan.php                # Manajemen data penyewa
├── transaksi.php                # Transaksi sewa & pengembalian
├── laporan.php                  # Rekapitulasi laporan rental
├── search.php                   # Pencarian data
├── login.php · logout.php · profile.php
└── LICENSE                      # MIT License
```

</details>

---

## Cara Menjalankan

1. Clone repositori ke web root server PHP/Laragon/XAMPP/Herd Anda:
   ```powershell
   git clone https://github.com/briandicky09/RENTALATMUSIK.git
   ```
2. Buat database MySQL bernama **`rental_alat_musik`** beserta tabel `users`, `alat_musik`, `pelanggan`, dan `rental` (sesuaikan kredensial di [config/database.php](config/database.php) jika perlu).
3. Jalankan PHP server lokal dan buka `http://localhost:8000`:
   ```powershell
   cd RENTALATMUSIK
   php -S localhost:8000
   ```

> **Kredensial Fallback Login Lokal:** Username `admin` | Password `admin123` (lihat [login.php](login.php); gunakan tabel `users` dengan password hash di produksi).

<div align="center">
  <br />
  <sub>Built with PHP PDO, MySQL &amp; Bootstrap 5 — Sistem Rental Alat Musik</sub>
</div>
