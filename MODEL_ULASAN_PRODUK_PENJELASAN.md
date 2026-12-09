# Penjelasan Model `UlasanProduk` untuk Pemula

File `app/Models/UlasanProduk.php` adalah **model Laravel**. Model menjadi penghubung antara kode PHP dan tabel di database. File ini memberi tahu Laravel bagaimana tabel ulasan produk disusun.

## Konsep Dasar: Input → Proses → Output

Model ini tidak menerima input dari form atau mengirim respons ke browser secara langsung. Bagian aplikasi lain, seperti controller, menggunakan model ini untuk meminta atau menyimpan data.

```text
Controller atau bagian aplikasi lain memberikan data / meminta data
        ↓
Model UlasanProduk mengarahkan Eloquent ke tabel dan kolom yang sesuai
        ↓
Laravel membaca atau mengubah data di database
        ↓
Hasil operasi dikembalikan ke bagian aplikasi yang meminta
```

## Bedah Bagian Penting

### Namespace

```php
namespace App\Models;
```

`namespace` menunjukkan lokasi class ini dalam struktur aplikasi. Laravel mengenali model ini sebagai `App\Models\UlasanProduk`.

### Import Model Dasar Laravel

```php
use Illuminate\Database\Eloquent\Model;
```

Baris `use` mengimpor class `Model` dari Laravel. Class tersebut menyediakan kemampuan Eloquent untuk berinteraksi dengan database.

### Deklarasi Class

```php
class UlasanProduk extends Model
```

`UlasanProduk` adalah nama model. `extends Model` berarti model ini mewarisi fungsi dasar Eloquent, sehingga dapat digunakan untuk melakukan operasi database.

### Nama Tabel

```php
protected $table = 'ulasan_produk';
```

Baris ini memberi tahu Laravel bahwa model `UlasanProduk` menggunakan tabel bernama `ulasan_produk`.

### Primary Key

```php
protected $primaryKey = 'id';
```

Primary key adalah kolom yang mengidentifikasi setiap baris secara unik. Di tabel ini, kolom tersebut bernama `id`.

### Pengaturan Timestamp

```php
public $timestamps = false;
```

Secara default, Eloquent mengharapkan tabel memiliki kolom `created_at` dan `updated_at`. Nilai `false` memberi tahu Laravel bahwa model ini tidak menggunakan pengelolaan timestamp otomatis tersebut.

### Kolom yang Bisa Diisi

```php
protected $fillable = [
    'nama_pembeli',
    'id_produk',
    'komentar',
    'rating',
];
```

`$fillable` adalah daftar kolom yang boleh diisi sekaligus melalui Eloquent (*mass assignment*). Pada model ini, kolom yang diizinkan adalah:

- `nama_pembeli`: nama pembeli yang menulis ulasan.
- `id_produk`: ID produk yang diulas.
- `komentar`: isi ulasan.
- `rating`: nilai rating.

Daftar ini juga membantu membatasi kolom yang boleh diisi melalui cara tersebut.

## Contoh Alur Penggunaan

Controller dapat memakai model ini untuk mengambil ulasan. Secara konsep:

```text
Controller meminta data ulasan
        ↓
Eloquent menggunakan model UlasanProduk
        ↓
Model menunjuk ke tabel ulasan_produk
        ↓
Data dari database dikembalikan ke controller
```

File model ini sendiri tidak menentukan data apa yang harus ditampilkan atau bagaimana input divalidasi; itu biasanya menjadi tanggung jawab bagian aplikasi lain.

## Satu Kelebihan

Model ini secara eksplisit mencocokkan Eloquent dengan struktur database proyek, seperti nama tabel, primary key, dan kolom yang dapat diisi. Hal itu membantu Laravel mengakses tabel ulasan dengan benar.

## Satu Kelemahan

Model ini belum mendefinisikan relasi dengan model produk, misalnya hubungan bahwa satu ulasan dimiliki oleh satu produk. Akibatnya, bagian aplikasi lain mungkin perlu mengatur hubungan data tersebut secara manual.
