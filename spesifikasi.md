# Spesifikasi Sistem Magang

Dokumen ini berisi spesifikasi teknis dan fitur dari aplikasi Sistem Magang berdasarkan struktur proyek saat ini.

## 1. Spesifikasi Teknologi (Tech Stack)

*   **Framework Backend:** Laravel v10
*   **Bahasa Pemrograman:** PHP v8.1+
*   **Database & ORM:** Eloquent ORM (bawaan Laravel)
*   **Autentikasi:** Laravel Sanctum
*   **Templating Engine:** Laravel Blade
*   **Frontend Build Tool:** Vite v5
*   **HTTP Client (Frontend):** Axios v1.6+
*   **Testing:** PHPUnit v10.1

## 2. Struktur Fitur Utama
Berdasarkan struktur antarmuka (views) yang tersedia di dalam sistem, aplikasi ini memiliki beberapa fitur utama:

*   **Pendaftaran Magang**
    *   Formulir pendaftaran untuk calon peserta magang (`pendaftaran/form.blade.php`).
    *   Halaman pengecekan status pendaftaran (`pendaftaran/status.blade.php`).
*   **Manajemen Kuota**
    *   Halaman untuk melihat informasi dan ketersediaan kuota magang (`kuota.blade.php`).
*   **Dashboard / Panel Kontrol**
    *   Dashboard untuk pengguna biasa/pendaftar (`dasbor/index.blade.php`).
    *   Dashboard khusus untuk administrator untuk mengelola data magang (`admin/dasbor.blade.php`).

## 3. Direktori Penting
*   `app/` - Berisi logika utama aplikasi (Controller, Model, Middleware).
*   `resources/views/` - Berisi semua file antarmuka (Blade templates).
*   `routes/` - Berisi definisi rute URL aplikasi web dan API.
*   `public/` - Direktori utama yang dapat diakses publik (berisi aset hasil build dari Vite).

## 4. Estimasi Biaya Pembuatan & Infrastruktur

Berikut adalah rincian estimasi biaya pasaran untuk pengembangan aplikasi dengan spesifikasi dan fitur di atas.

### A. Biaya Pengembangan (Jasa Pembuatan)
Biaya ini dibayarkan satu kali (*one-time payment*) di awal project.
*   **Kategori Freelancer (Profesional):** Rp 5.000.000 – Rp 10.000.000
    *   *Termasuk:* Desain UI/UX standar, testing fitur, deploy ke server.
*   **Kategori Software House / IT Agency:** Rp 15.000.000 – Rp 35.000.000+
    *   *Termasuk:* Tim lengkap (PM, Analyst, UI/UX, QA, Programmer), dokumentasi sistem lengkap (UAT, Manual Book), dan garansi/maintenance berjangka.

### B. Biaya Infrastruktur (Domain & Hosting/Server)
Biaya ini dibayarkan secara rutin setiap tahun (*recurring/tahunan*).

1.  **Domain (Tingkat Instansi/Perusahaan)**
    *   Domain `.id` atau `.co.id`: ~Rp 250.000 - Rp 300.000 / tahun
    *   Domain `.com`: ~Rp 150.000 - Rp 200.000 / tahun
    *   Domain instansi (`.go.id` / `.ac.id`): Biasanya gratis atau di bawah Rp 100.000 (mengikuti regulasi pemerintah/kampus, butuh syarat surat-menyurat).
2.  **Hosting / Cloud VPS (Sesuai Skala Pendaftar)**
    *   **Shared Hosting (Skala Kecil):** ~Rp 500.000 - Rp 1.000.000 / tahun
        *   *Kapasitas:* Cocok untuk pendaftar kurang dari 500-1000 orang per bulan. Spesifikasi standar.
    *   **Cloud VPS (Skala Menengah - Direkomendasikan):** ~Rp 1.500.000 - Rp 3.500.000 / tahun
        *   *Kapasitas:* Mampu menampung ribuan hit saat *rush hour* / hari penutupan pendaftaran. Performa jauh lebih stabil untuk sistem berbasis Laravel (Spesifikasi ideal: 2-4 CPU Core, 4-8 GB RAM).
3.  **Layanan Pihak Ketiga (Opsional)**
    *   **Layanan Email / SMTP (misal: Mailtrap/Sendgrid):** Biasanya gratis untuk kuota kecil, ~Rp 150.000/bulan jika email notifikasi kelulusan mencapai ribuan per hari.

### Total Estimasi Kasar Tahun Pertama
Jika menggunakan rekomendasi opsi menengah yang ideal (Jasa Freelancer Profesional + VPS Menengah + Domain `.id`):
*   **Total Estimasi Tahun 1:** ~ Rp 6.750.000 – Rp 13.800.000
*   **Perpanjangan Tahun Berikutnya:** ~ Rp 1.750.000 – Rp 3.800.000 / tahun (hanya bayar domain & server).

---
*Catatan: Dokumen ini dapat terus diperbarui seiring dengan berjalannya pengembangan aplikasi.*
