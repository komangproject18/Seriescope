
# Seriescope

Discover Series Worth Watching.

Seriescope merupakan aplikasi katalog serial televisi berbasis web yang dikembangkan menggunakan Laravel 12 dan Bootstrap 5.3. Aplikasi ini memanfaatkan API publik TVmaze untuk memperoleh informasi serial secara langsung tanpa menggunakan database lokal.

Pengembangan aplikasi ini merupakan bagian dari tugas mandiri mata kuliah Web Service mengenai pemanfaatan API publik.

## Fitur Aplikasi

- Pencarian serial berdasarkan judul.
- Validasi kata kunci minimal 2 karakter.
- Tampilan katalog dengan kartu responsif.
- Informasi poster, judul, genre, bahasa, tahun, dan rating.
- Halaman detail serial dengan tampilan sinematik.
- Filter hasil pencarian berdasarkan genre.
- Cache hasil pencarian selama 5 menit.
- Penanganan hasil pencarian kosong.
- Penanganan kegagalan koneksi API.
- Penanganan ID serial yang tidak tersedia.
- Atribusi sumber data dan lisensi TVmaze.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
| --- | --- |
| Laravel 12 | Framework backend |
| PHP 8.2+ | Bahasa pemrograman |
| Bootstrap 5.3 | Framework antarmuka |
| Blade | Template engine |
| CSS | Kustomisasi tampilan |
| TVmaze API | Sumber data serial |
| Laravel HTTP Client | Komunikasi dengan API |
| Laravel File Cache | Penyimpanan sementara |
| Composer | Dependency manager |


## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat memiliki:

- PHP versi 8.3 atau lebih baru.
- Composer versi 2.4.1
- Browser.
- Ekstensi PHP yang dibutuhkan Laravel.

Aplikasi tidak membutuhkan MySQL, SQLite, Node.js, maupun API key untuk endpoint TVmaze yang digunakan.

## Cara Menjalankan Aplikasi

### 1. Masuk ke folder proyek

Buka terminal pada direktori proyek Seriescope.

### 2. Instal dependency

```bash
composer install
```

### 3. Membuat file environment

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

### 4. Konfigurasi environment

Pastikan konfigurasi berikut tersedia pada file `.env`.

```env
APP_NAME="Seriescope"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### 5. Membuat application key

```bash
php artisan key:generate
```

### 6. Membersihkan cache Laravel

```bash
php artisan optimize:clear
```

### 7. Menjalankan server

```bash
php artisan serve
```

### 8. Membuka aplikasi

Akses alamat berikut melalui browser:

http://127.0.0.1:8000

Tidak diperlukan proses migration karena aplikasi tidak menggunakan database.

## Struktur Proyek

```text
cari-serial/
├── app/
│   └── Http/
│       └── Controllers/
│           └── SerialController.php
├── public/
│   └── css/
│       └── seriescope.css
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── serial/
│           ├── index.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
├── docs/
│   └── screenshots/
├── .env.example
├── composer.json
├── composer.lock
└── README.md
```

## Endpoint API

Aplikasi menggunakan dua endpoint dari TVmaze.

### Pencarian Serial

```http
GET https://api.tvmaze.com/search/shows?q=office
```

Endpoint ini digunakan untuk mencari daftar serial berdasarkan kata kunci yang dimasukkan pengguna.

### Detail Serial

```http
GET https://api.tvmaze.com/shows/526
```

Endpoint ini digunakan untuk memperoleh informasi satu serial berdasarkan ID.

## Route Aplikasi

| Method | URL | Fungsi |
| --- | --- | --- |
| GET | / | Halaman utama |
| GET | /?q=office | Pencarian serial |
| GET | /?q=office&genre=Comedy | Filter genre |
| GET | /serial/526 | Detail serial |

## Alur Kerja Aplikasi

1. Pengguna memasukkan judul serial melalui form pencarian.
2. Laravel menerima dan memvalidasi kata kunci.
3. Controller memeriksa ketersediaan data dalam cache.
4. Jika cache tidak tersedia, Laravel mengirim permintaan GET ke TVmaze.
5. API mengembalikan data dalam format JSON.
6. Controller memproses data dan menyimpannya dalam cache.
7. Blade menampilkan hasil pencarian dalam bentuk kartu.
8. Pengguna dapat menyaring genre atau membuka detail serial.

## Implementasi Filter Genre

Daftar genre diperoleh dari hasil pencarian API TVmaze. Controller menggunakan fungsi array_filter untuk menyaring serial berdasarkan genre yang dipilih pengguna.

Filter diterapkan pada hasil pencarian yang sudah diperoleh sehingga tidak membutuhkan endpoint API tambahan.

## Implementasi Cache

Aplikasi menggunakan Cache::remember dengan durasi penyimpanan selama 300 detik atau 5 menit.

Hasil pencarian disimpan berdasarkan kata kunci. Ketika pengguna mencari kata kunci yang sama sebelum cache kedaluwarsa, Laravel menggunakan data yang sudah tersimpan.

Untuk membersihkan cache, gunakan perintah:

```bash
php artisan cache:clear
```

Cache hanya menyimpan data hasil pencarian, bukan gambar poster atau file CSS dari sumber eksternal.

## Skenario Pengujian

| No. | Pengujian | Hasil yang Diharapkan |
| --- | --- | --- |
| 1 | Halaman awal | Form pencarian tampil |
| 2 | Pencarian serial | Daftar serial tampil |
| 3 | Input satu karakter | Pesan validasi tampil |
| 4 | Kata kunci tanpa kecocokan | Pesan hasil kosong tampil |
| 5 | Detail serial | Informasi serial tampil |
| 6 | Filter genre | Hasil sesuai genre |
| 7 | Reset filter | Seluruh hasil kembali tampil |
| 8 | ID tidak tersedia | Status 404 |
| 9 | ID bukan angka | Status 404 |
| 10 | Cache pencarian | Data tersimpan selama 5 menit |
| 11 | Koneksi API gagal | Pesan gangguan koneksi |
| 12 | Tampilan layar kecil | Layout menyesuaikan ukuran layar |

## Sumber Data dan Lisensi

Seluruh informasi serial diperoleh melalui API publik TVmaze.

- Website: https://www.tvmaze.com/
- Dokumentasi API: https://www.tvmaze.com/api
- Lisensi data: https://creativecommons.org/licenses/by-sa/4.0/

Data TVmaze diolah dan ditampilkan kembali untuk kebutuhan pembelajaran. Aplikasi ini tidak menyediakan layanan streaming atau pemutaran video.

## Referensi

- Laravel 12: https://laravel.com/docs/12.x
- Laravel HTTP Client: https://laravel.com/docs/12.x/http-client
- Laravel Cache: https://laravel.com/docs/12.x/cache
- Bootstrap 5.3: https://getbootstrap.com/docs/5.3/
- TVmaze API: https://www.tvmaze.com/api

## Informasi Proyek

| Keterangan | Informasi |
| --- | --- |
| Nama aplikasi | Seriescope |
| Mata kuliah | Web Service |
| Materi | Mengakses API Publik |
| Jenis proyek | Tugas Mandiri |
| Pengembang | I Komang Darmawan |
| NIM | 2313010 |
| Program studi | Informatika |
| Tahun | 2026 |
