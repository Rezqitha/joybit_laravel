# Penjelasan `ReviewController` untuk Pemula

File `app/Http/Controllers/Pembeli/ReviewController.php` mengatur halaman ulasan dan API untuk membaca, menambah, mengubah, serta menghapus ulasan produk.

## Konsep Dasar: Input → Proses → Output

```text
Browser atau aplikasi mengirim permintaan dan data
        ↓
Controller memeriksa permintaan dan mengakses database lewat model
        ↓
Controller mengirim halaman atau respons JSON
```

## Bagian Awal File

```php
namespace App\Http\Controllers\Pembeli;
```

`namespace` menunjukkan lokasi controller dalam aplikasi. Class ini berada di bagian controller untuk pembeli.

```php
use App\Http\Controllers\Controller;
use App\Models\UlasanProduk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
```

Pernyataan `use` mengimpor class yang diperlukan:

- `Controller`: class dasar controller Laravel.
- `UlasanProduk`: model untuk mengakses data ulasan di database.
- `JsonResponse`: tipe respons JSON.
- `Request`: membaca data dari permintaan pengguna.
- `View`: tipe respons berupa halaman.

## `index()`: Menampilkan Halaman Ulasan

```php
public function index(): View
{
    return view('pembeli.ulasan');
}
```

Method ini menampilkan file `resources/views/pembeli/ulasan.blade.php`.

- `public` berarti method dapat dipanggil oleh Laravel.
- `: View` menunjukkan bahwa method mengembalikan sebuah halaman.
- `view('pembeli.ulasan')` meminta Laravel menampilkan view ulasan pembeli.

Method ini hanya menampilkan halaman. Data ulasan diambil melalui method API yang dijelaskan berikutnya.

## `apiGet()`: Mengambil Ulasan

```php
public function apiGet(Request $request): JsonResponse
```

Method menerima `Request` dan mengembalikan JSON.

### Input

```php
$idProduk = $request->query('id_produk');
```

Controller membaca parameter `id_produk` dari query URL. Contoh URL:

```text
/pembeli/ulasan_api.php?id_produk=12
```

### Proses

Jika `id_produk` diberikan, controller hanya mengambil ulasan untuk produk tersebut:

```php
UlasanProduk::where('id_produk', $idProduk)
    ->orderBy('id', 'desc')
    ->get();
```

Jika tidak diberikan, controller mengambil semua ulasan:

```php
UlasanProduk::orderBy('id', 'desc')->get();
```

- `where()` menyaring data berdasarkan kondisi.
- `orderBy('id', 'desc')` mengurutkan berdasarkan ID dari terbesar ke terkecil.
- `get()` mengambil hasil dari database lebih dari satu.

### Output

```php
return response()->json([
    'status' => 'success',
    'data' => $reviews,
]);
```

Server mengembalikan JSON yang berisi status dan daftar ulasan.

## `apiStore()`: Menambahkan Ulasan

### Input

```php
$nama = $request->input('nama_pembeli');
$idProduk = $request->input('id_produk');
$komentar = $request->input('komentar');
$rating = $request->input('rating', 5);
```

Controller mengambil nama pembeli, ID produk, komentar, dan rating dari request. Jika nilai `rating` tidak dikirim, nilai default-nya adalah `5`.

### Proses

```php
if (!empty($nama) && !empty($idProduk) && !empty($komentar)) {
```

`empty()` memeriksa apakah nilai kosong. Tanda `&&` berarti **dan**, jadi ketiga nilai tersebut harus terisi.

Jika data lengkap, method berikut menyimpan ulasan:

```php
UlasanProduk::create([
    'nama_pembeli' => $nama,
    'id_produk' => $idProduk,
    'komentar' => $komentar,
    'rating' => $rating,
]);
```

`create()` membuat baris baru menggunakan model `UlasanProduk`. Model tersebut mengatur nama tabel dan daftar kolom yang boleh diisi.

### Output

Jika data wajib tersedia, server mengembalikan status `success`. Jika tidak lengkap, server mengembalikan status `error` dengan pesan `Data tidak lengkap`.

## `apiUpdate()`: Mengubah Ulasan

### Input

```php
$id = $request->input('id');
$komentar = $request->input('komentar');
$rating = $request->input('rating');
```

Controller menerima ID ulasan, komentar baru, dan rating baru.

### Proses

Method meminta ID dan komentar tidak kosong. Komentar selalu dimasukkan ke data perubahan; rating hanya dimasukkan jika nilainya tidak kosong:

```php
$updateData = ['komentar' => $komentar];
if (!empty($rating)) {
    $updateData['rating'] = $rating;
}
```

Kemudian, data dengan ID tersebut diperbarui:

```php
$updated = UlasanProduk::where('id', $id)->update($updateData);
```

### Output

Controller mengembalikan JSON yang menyatakan apakah operasi pembaruan berhasil. Jika ID atau komentar kosong, respons berisi pesan `ID atau komentar kosong`.

## `apiDestroy()`: Menghapus Ulasan

### Input

```php
$delId = $id ?? $request->query('id') ?? $request->input('id');
```

Operator `??` memilih nilai pertama yang tidak `null`. ID dicari dari:

1. Parameter `$id` pada method.
2. Parameter query URL bernama `id`.
3. Isi request bernama `id`.

### Proses

Jika ID tersedia, controller mencari dan menghapus ulasan:

```php
$deleted = UlasanProduk::where('id', $delId)->delete();
```

### Output

Respons JSON menyatakan operasi berhasil atau gagal. Jika ID tidak tersedia, server mengembalikan pesan `ID diperlukan`.

## Ringkasan Alur

1. Browser atau aplikasi mengirim request ke API ulasan.
2. Controller membaca parameter atau data dari request.
3. Controller memakai model `UlasanProduk` untuk mengambil atau mengubah database.
4. Controller mengirim hasil dalam bentuk JSON.

Method `index()` merupakan pengecualian: method tersebut mengembalikan halaman HTML, bukan JSON.

## Satu Kelebihan

Method untuk membaca, menambah, mengubah, dan menghapus ulasan dipisahkan dengan jelas, sehingga tujuan tiap method mudah dipahami.

## Satu Kelemahan

Pemeriksaan input masih sederhana, terutama hanya mengecek kosong atau tidak. Format dan batas nilai, seperti rentang `rating`, belum divalidasi secara khusus.
