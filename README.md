<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


## Fitur operasional mengikuti prototype SI-Sadap Pinus

Versi ini menekankan fungsi kerja dan struktur data, bukan meniru tampilan gambar secara persis.

### Modul dan perilaku
1. **Dashboard**: kartu ringkasan petak aktif, jumlah pohon, target, realisasi, grafik target vs realisasi per bulan, alur kegiatan sadapan, persediaan, transaksi terbaru, dan agenda quare.
2. **Profil Sadapan**: CRUD data induk petak, penyadap, wilayah, jumlah pohon, luas, dan status aktif.
3. **Lokasi & Data Penyadap**: pengelolaan petak dan penyadap sesuai lingkup wilayah akun.
4. **Peludangan / Pemulungan**: matriks volume per petak dan tanggal, filter bulan/tahun/periode I-II, total harian, total per petak, dan rincian transaksi yang dapat diubah/dihapus.
5. **Jadwal Pembaharuan Quare**: matriks kalender per petak, tanggal, Quare I/II, status terjadwal/terlaksana, serta rincian jadwal.
6. **Mutasi Getah**: rekap saldo awal, penerimaan, pengeluaran, saldo akhir, serta riwayat transaksi.
7. **Rencana & Realisasi**: target bulanan, realisasi Periode I/II, total, persentase capaian, grafik bulanan, dan pengelolaan target.
8. **Monitoring**: catatan/arahan bertanggal, nama petugas, jabatan, tanda tangan teks, serta edit/hapus.
9. **Manajemen Pengguna**: Asper mengelola Mandor; Mandor mengelola Admin Wilayah pada RPH-nya.

### Pembatasan lingkup
- Asper BKPH Banjaran dapat melihat agregat lintas RPH dan mengelola akun Mandor.
- Mandor dibatasi pada satu RPH dan dapat mengelola Admin Wilayah di RPH tersebut.
- Admin Wilayah dibatasi pada wilayah yang ditugaskan. Wilayah akun dipaksakan oleh backend ketika membuat/mengubah data petak.
- Data pemulungan dan jadwal quare dibatasi melalui petak yang berada dalam lingkup akun.
- Target dan mutasi disimpan per RPH, bukan per wilayah, karena keduanya merupakan rekap tingkat RPH.

### Akun demo hasil seeding
- Asper: `asper` / `password`
- Mandor: `mandor` / `password`
- Admin Wilayah: `adminwilayah` / `password`

Ganti kata sandi akun demo sebelum aplikasi dipakai di lingkungan kerja.

### Menjalankan aplikasi
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Migrasi terbaru menambahkan batas unik sesuai lingkup RPH dan memastikan satu nilai pemulungan untuk satu petak/tanggal/periode serta satu jadwal untuk satu petak/tanggal/siklus.

- Modul tabel operasional menyediakan ekspor CSV yang kompatibel dengan Microsoft Excel.
- Target produksi dipisahkan menjadi target NPS dan RO; total target dihitung otomatis.
- Pemulungan menerapkan satu nilai per petak/tanggal/periode agar sel matriks tidak terduplikasi.
- Jadwal quare menerapkan satu catatan per petak/tanggal/siklus.


## Finalisasi tampilan dan profil

- Sidebar kini mendukung scroll vertikal, mode ringkas desktop, dan drawer pada perangkat seluler.
- Halaman **Edit Profil** tersedia dari menu samping, nama pengguna, atau avatar. Nama dan email dapat diperbarui; penggantian kata sandi memerlukan kata sandi saat ini.
- Logo di sidebar ditampilkan tanpa kotak latar tambahan.
- Gaya antarmuka menggunakan font sistem yang netral agar konsisten dan tidak bergantung pada layanan font eksternal.

## Deployment Vercel

Proyek ini sudah disiapkan untuk Vercel Container Runtime menggunakan FrankenPHP. Siapkan database MySQL eksternal yang persisten terlebih dahulu. Jangan memakai SQLite lokal untuk produksi karena filesystem container tidak persisten.

1. Push folder proyek ini ke repository GitHub.
2. Import repository tersebut ke Vercel. Root Directory harus folder proyek Laravel (folder yang berisi `composer.json` dan `vercel.json`).
3. Tambahkan Environment Variables: `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`.
4. Buat key dengan `php artisan key:generate --show`, lalu masukkan hasilnya sebagai `APP_KEY` di Vercel. Jangan commit file `.env`.
5. Jalankan migrasi terhadap database produksi satu kali dari lingkungan rilis yang terhubung ke database: `php artisan migrate --force`. Jangan menjalankan migrasi otomatis saat setiap container start.
6. Deploy dengan `vercel deploy --prod` atau deploy dari dashboard setelah repository terhubung.

Catatan: konfigurasi Vercel telah disiapkan di repository, tetapi deployment langsung memerlukan akun Vercel, repository, dan kredensial database milik pemilik aplikasi. Container Vercel menggunakan filesystem sementara; file upload yang perlu dipertahankan harus dipindahkan ke object storage.
