# Penjelasan `routes/web.php` untuk Pemula

File `routes/web.php` adalah daftar **route** aplikasi. Route menghubungkan alamat URL dan jenis permintaan dari browser dengan kode yang harus dijalankan Laravel.

## Konsep Dasar: Input → Proses → Output

```text
Pengguna membuka URL atau mengirim form
        ↓
Laravel mencocokkan URL dan HTTP method dengan route
        ↓
Route menjalankan controller atau fungsi yang ditentukan
        ↓
Controller/fungsi mengembalikan halaman atau data ke browser
```

Contoh sederhana:

```text
GET /login
    ↓
AuthController::showLogin()
    ↓
Halaman login ditampilkan
```

## 1. Import Controller dan Route

```php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
```

Pernyataan `use` membuat class dapat dipakai dengan nama pendek:

- Controller seperti `AuthController`, `MenuController`, dan `CartController` menangani proses aplikasi.
- `Route` menyediakan cara untuk mendaftarkan alamat dan metode HTTP.

Controller-controller lain di bagian awal file dipakai oleh route admin, penjual, dan pembeli.

## 2. Route Beranda

```php
Route::get('/', function () {
    return redirect('/login');
});
```

- `Route::get()` membuat route untuk permintaan GET, biasanya saat pengguna membuka halaman.
- `'/'` adalah alamat beranda.
- Fungsi di dalamnya dijalankan saat alamat tersebut dibuka.
- `redirect('/login')` mengarahkan pengguna ke halaman login.

## 3. Route Login

```php
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
```

Kedua route memiliki URL `/login`, tetapi menangani jenis permintaan yang berbeda:

- `GET /login` memanggil `showLogin()` untuk menampilkan halaman login.
- `POST /login` memanggil `login()` untuk memproses data login.

`AuthController::class` merujuk ke class controller, sedangkan `'showLogin'` atau `'login'` adalah nama method yang akan dijalankan.

`->name('login')` memberi nama route. Route bernama dapat dirujuk dari aplikasi tanpa menulis URL secara langsung.

Route berikut menyediakan alamat lama yang tetap didukung:

```php
Route::get('/login.html', [AuthController::class, 'showLogin']);
Route::post('/login.php', [AuthController::class, 'login']);
```

Ini berguna untuk menjaga kompatibilitas dengan kode lama yang masih memakai akhiran `.html` atau `.php`.

## 4. Prefix dan Group Route Admin

```php
Route::prefix('admin')->group(function () {
    // route admin
});
```

`prefix('admin')` menambahkan `/admin` di depan setiap URL dalam group. Contohnya:

- `Route::get('/users', ...)` menjadi `GET /admin/users`.
- `Route::post('/validasi', ...)` menjadi `POST /admin/validasi`.

Group membantu mengelompokkan route yang berkaitan agar struktur file lebih mudah dibaca.

### Contoh route pengguna admin

```php
Route::post('/users', [UserController::class, 'store']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);
```

- `POST` biasanya digunakan untuk membuat atau menyimpan data.
- `DELETE` digunakan untuk menghapus data.
- `{id}` adalah bagian URL yang nilainya berubah-ubah, misalnya `/admin/users/12`.

Beberapa route `GET` menggunakan fungsi langsung untuk memeriksa parameter `delete_id`. Jika parameter itu ada, route memanggil `destroy()`; jika tidak, route memanggil `index()`.

```php
if ($request->has('delete_id')) {
    return app(UserController::class)->destroy($request);
}
return app(UserController::class)->index();
```

Di sini `$request` berisi informasi permintaan browser, dan `app(...)` meminta Laravel menyediakan instance controller.

## 5. Middleware API Key

```php
Route::middleware('api_key')->group(function () {
    // route API
});
```

Middleware adalah pemeriksaan yang dijalankan sebelum permintaan sampai ke controller. Pada group ini, middleware bernama `api_key` diterapkan ke route-route di dalamnya.

Contohnya, beberapa API admin, penjual, dan pembeli menggunakan group tersebut. Route lain di luar group itu tidak otomatis memakai middleware ini.

## 6. Route Penjual dan Pembeli

Group penjual memakai prefix `penjual`:

```php
Route::prefix('penjual')->group(function () {
    Route::get('/', [PenjualController::class, 'index']);
});
```

Route tersebut menjadi `GET /penjual/` dan menjalankan `PenjualController::index()`.

Group pembeli menggunakan pola yang sama dengan prefix `pembeli`. Di dalamnya terdapat route untuk:

- Menu: `/pembeli/menu`
- Keranjang: `/pembeli/keranjang`
- Ulasan: `/pembeli/ulasan`
- API produk, keranjang, dan ulasan dengan akhiran `.php`

### Method HTTP yang digunakan

- `GET`: meminta halaman atau data.
- `POST`: mengirim data baru atau menjalankan proses.
- `PUT`: memperbarui data.
- `DELETE`: menghapus data.

Contoh API produk menggunakan `Route::match()`:

```php
Route::match(['get', 'post'], '/produk_api.php', [MenuController::class, 'apiGetOrSearch']);
```

Artinya, URL itu menerima `GET` maupun `POST`, lalu keduanya ditangani oleh method `apiGetOrSearch()`.

## 7. Output

File route tidak menentukan isi respons secara langsung untuk sebagian besar alamat. Route meneruskan permintaan ke controller, lalu controller mengembalikan hasil, misalnya:

- halaman HTML,
- data JSON,
- atau pengalihan ke alamat lain.

Contoh:

```text
GET /pembeli/menu
    ↓
MenuController::index()
    ↓
Controller mengembalikan halaman menu
```

## Ringkasan Alur

1. Browser mengirim permintaan dengan URL dan HTTP method.
2. Laravel mencari route yang URL dan method-nya cocok.
3. Jika route berada dalam group dengan prefix, prefix menjadi bagian dari URL.
4. Jika route berada dalam group middleware, middleware dijalankan lebih dulu.
5. Laravel menjalankan controller atau fungsi route.
6. Hasil dari controller/fungsi dikirim kembali ke browser.

## Satu Kelebihan

Route dikelompokkan berdasarkan area aplikasi—admin, penjual, pembeli, dan autentikasi. Penggunaan prefix mengurangi pengulangan URL dan membantu pembaca memahami pengelompokan endpoint.

## Satu Kelemahan

Sebagian route menjalankan logika pemilihan aksi langsung di dalam fungsi route, misalnya memeriksa `delete_id` sebelum memanggil `index()` atau `destroy()`. Hal ini membuat file route tidak hanya memetakan URL, tetapi juga memuat sebagian logika aplikasi yang lebih sulit dipelihara dibandingkan jika ditangani konsisten oleh controller.
