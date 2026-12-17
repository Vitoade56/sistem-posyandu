# Sistem Posyandu
 
Aplikasi web untuk membantu kegiatan Posyandu: pendataan balita, pencatatan imunisasi, monitoring status gizi, dan konsultasi antara kader dengan bidan. Dibangun dengan Laravel 12.
 
## Anggota Kelompok
 
**Nama Kelompok:** [isi nama kelompok]
 
| No | Nama | NIM | Bagian yang dikerjakan |
|---|---|---|---|
| 1 | [Vito Ade C] | [2513020056] | [Tabel Children/Balita] |
| 2 | [M. Firman] | [2513020059] | [Tabel Gizi dan Pemeriksaan ] |
| 3 | [Luqy Isanul A'yan] | [2513020004] | [Tabel Imunisasi] |
| 4 | [M. Radia  Wirayudha] | [2513020001] | [tabel Konsultasi] |
 
## Fitur
 
**Data Balita**
- Tambah, lihat, ubah, dan hapus data balita (NIK 16 digit dan unik).
- Pencarian berdasarkan nama atau NIK.
 
**Imunisasi**
- Pencatatan jadwal dan realisasi imunisasi dengan status `scheduled`, `completed`, atau `missed`.
- Ringkasan jumlah selesai, terjadwal, dan terlambat.
- Daftar imunisasi yang jatuh tempo dalam 7 hari ke depan.
- Pencarian, filter status, dan riwayat imunisasi per balita.
 
**Monitoring Gizi**
- Pencatatan berat badan, tinggi badan, dan lingkar kepala (opsional).
- Status gizi dihitung otomatis dari Z-score BB/U. Halaman detail juga menampilkan TB/U.
- Dashboard ringkasan, riwayat pertumbuhan, dan grafik per balita.
- Pencarian nama/NIK dan filter tanggal.
 
**Konsultasi Bidan**
- Kader mengajukan pertanyaan, bidan memberi jawaban.
- Status konsultasi: `Menunggu`, `Diproses`, `Selesai`.
 
## Hak Akses
 
| Aksi konsultasi | Admin | Bidan | Kader |
|---|---|---|---|
| Melihat | Semua | Semua | Milik sendiri |
| Mengajukan | Ya | Tidak | Ya |
| Menjawab dan mengubah status | Ya | Ya | Tidak |
| Mengubah pertanyaan | Ya | Tidak | Milik sendiri, selama `Menunggu` |
| Menghapus | Ya | Tidak | Milik sendiri |
 
Modul Data Balita, Imunisasi, dan Monitoring Gizi dapat diakses semua pengguna yang sudah login, tanpa pembatasan role.
 
## Teknologi
 
- PHP 8.2+ dan Laravel 12
- SQLite (bawaan) atau MySQL
- Blade, Bootstrap 5.3, dan Chart.js (dimuat dari CDN, sehingga perlu koneksi internet)
 
## Instalasi
 
### Prasyarat
- PHP 8.2 atau lebih baru beserta ekstensi SQLite
- Composer
 
Node.js tidak diperlukan untuk menjalankan halaman aplikasi.
 
### Perbaiki migrasi tabel balita (wajib)
 
File `database/migrations/2026_12_09_172235_create_children_table.php` saat ini membuat tabel `immunizations`, bukan `children`. Akibatnya `php artisan migrate` akan gagal. Ganti seluruh isinya dengan:
 
```php
<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('name');
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->decimal('birth_weight', 4, 2);
            $table->text('address');
            $table->string('mother_name');
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
```
 
### Langkah-langkah
 
Jalankan dari folder proyek:
 
```bash
composer install
cp .env.example .env          # Windows (CMD): copy .env.example .env
php artisan key:generate
php artisan migrate           # jawab "yes" jika diminta membuat database SQLite
php artisan db:seed
php artisan serve
```
 
Buka <http://localhost:8000>.
 
Data demo riwayat pertumbuhan (opsional):
 
```bash
php artisan db:seed --class=GrowthDemoSeeder
```
 
### Menggunakan MySQL
 
Buat database kosong, lalu sesuaikan `.env` sebelum menjalankan migrasi:
 
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=posyandu
DB_USERNAME=root
DB_PASSWORD=
```
 
## Akun Login
 
`php artisan db:seed` membuat satu akun berperan **kader**:
 
| Email | Password |
|---|---|
| `test@example.com` | `password` |
 
Belum ada halaman registrasi. Untuk membuat akun bidan atau admin, jalankan `php artisan tinker`, lalu:
 
```php
App\Models\User::create([
    'name' => 'Bidan Demo',
    'email' => 'bidan@example.com',
    'password' => 'password',
    'role' => 'bidan', // atau 'admin'
]);
```
 
Akun di atas hanya untuk pengembangan. Jangan dipakai di server produksi.
 
## Struktur Utama
 
```
app/
├── Http/Controllers/    # Auth, Child, Immunization, GrowthRecord, Consultation
├── Http/Requests/       # Validasi pemeriksaan gizi
├── Models/              # User, Child, Immunization, GrowthRecord, Consultation
└── Services/            # NutritionStatusService (perhitungan Z-score)
config/growth_standards.php   # Tabel referensi antropometri
database/                     # Migrasi dan seeder
resources/views/              # Tampilan Blade
routes/web.php                # Daftar rute
tests/                        # Unit dan feature test
```
 
## Catatan Status Gizi
 
> **Penting:** nilai di `config/growth_standards.php` adalah ringkasan perkiraan untuk keperluan tugas/demo, berlaku untuk usia 0–60 bulan. Hasilnya tidak boleh dipakai untuk keputusan medis. Untuk penggunaan nyata, ganti dengan tabel resmi Permenkes No. 2 Tahun 2020 / WHO Child Growth Standards.
 
| Z-score | BB/U | TB/U |
|---|---|---|
| < -3 | Berat badan sangat kurang | Sangat pendek |
| -3 sampai < -2 | Berat badan kurang | Pendek |
| -2 sampai +1 | Berat badan normal | Normal |
| > +1 sampai +3 | Risiko berat badan lebih | Normal |
| > +3 | Risiko berat badan lebih | Tinggi |
 
## Pengujian
 
```bash
php artisan test
```
 
Keterbatasan saat ini: `tests/Feature/GrowthRecordTest.php` belum melakukan login (`actingAs`), dan `tests/Feature/ExampleTest.php` masih mengharapkan status 200 di `/`. Karena rute tersebut dilindungi autentikasi, sebagian feature test diperkirakan gagal sampai disesuaikan.
 