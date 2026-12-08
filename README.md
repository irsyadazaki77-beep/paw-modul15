# Praktikum PAW Modul 15 — Third Party Packages di Laravel 13

- **Nama:** Zaki Irsyada Putra
- **NIM:** 108052500069
- **Kelas:** IS-08-03
- **Program Studi:** S1 Sistem Informasi · Telkom University Surabaya

## Ringkasan Implementasi
1. **DataTables (Server-Side):** `yajra/laravel-datatables-oracle` + `datatables.net-bs5` untuk 203 data karyawan dengan pencarian relasi posisi, pengurutan, dan paginasi AJAX (`/getEmployees`), dipisahkan ke `resources/js/employee.js`.
2. **SweetAlert2:** `realrashid/sweet-alert` untuk popup sukses CRUD, dialog konfirmasi hapus (`data-confirm-delete`), serta `Alert::toast()` ucapan selamat datang saat login berhasil.
3. **Export Excel:** `maatwebsite/excel` (`EmployeesExport` dengan `FromView`, `WithStyles`, `ShouldAutoSize`) pada `/exportExcel`.
4. **Export PDF:** `barryvdh/laravel-dompdf` (`employee/export_pdf.blade.php`) pada `/exportPdf`.
5. **Grafik Chart.js:** Grafik batang jumlah karyawan per posisi dan grafik doughnut jumlah karyawan per kelompok umur (`20-29`, `30-39`, `40-50` tahun) pada halaman `/home`.

## Cara Menjalankan Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```
Login default: `admin@admin` / `adminadmin`
