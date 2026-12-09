# Penjelasan AuthController untuk Pemula

File `app/Http/Controllers/AuthController.php` digunakan untuk menangani proses login pada aplikasi Laravel JoyBite.

## Konsep Dasar: Input → Proses → Output

```text
Input form login
       ↓
JavaScript mengirim username dan password
       ↓
AuthController memproses dan memeriksa data
       ↓
Database mencari pengguna yang cocok
       ↓
Server mengirim JSON sebagai hasil
       ↓
Browser menampilkan pesan atau membuka halaman sesuai role
```

## 1. Input

Input berasal dari form login pada file `resources/views/auth/login.blade.php`.

```javascript
const dataLogin = {
    username: document.getElementById('username').value,
    password: document.getElementById('password').value
};
```

Bagian tersebut mengambil:

- Nilai username dari kotak input username.
- Nilai password dari kotak input password.

Data kemudian dikirim ke server menggunakan HTTP method `POST`:

```javascript
fetch(`${baseURL}/login.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(dataLogin)
})
```

Dalam `routes/web.php`, endpoint tersebut dipetakan ke controller:

```php
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login.php', [AuthController::class, 'login']);
```

Artinya, baik `/login` maupun `/login.php` akan menjalankan method `login()` pada `AuthController`.

## 2. Proses

### Namespace

```php
namespace App\Http\Controllers;
```

`namespace` adalah lokasi atau nama ruang kelas. Baris ini menunjukkan bahwa `AuthController` berada dalam namespace `App\Http\Controllers`.

### Penggunaan Class

```php
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
```

Baris `use` memanggil class yang digunakan:

- `User` digunakan untuk mengakses data pengguna melalui Eloquent.
- `JsonResponse` digunakan sebagai tipe balikan data JSON.
- `Request` digunakan untuk membaca data yang dikirim pengguna.
- `View` digunakan sebagai tipe balikan halaman HTML.

### Menampilkan Halaman Login

```php
public function showLogin(): View
{
    return view('auth.login');
}
```

Fungsi `showLogin()` menjalankan proses berikut:

1. Dipanggil saat pengguna membuka halaman `/login`.
2. Mencari file tampilan `resources/views/auth/login.blade.php`.
3. Mengembalikan tampilan tersebut ke browser.

`View` menyatakan bahwa method ini mengembalikan sebuah tampilan.

### Memproses Login

```php
public function login(Request $request): JsonResponse
```

Bagian ini memiliki arti:

- `login` adalah nama method atau fungsi.
- `$request` berisi data yang dikirim dari form.
- `JsonResponse` menyatakan bahwa hasil method harus berupa JSON.

### Mengambil Username dan Password

```php
$username = $request->input('username');
$password = $request->input('password');
```

Method `input()` mengambil nilai dari request berdasarkan nama field.

- `$username` berisi username yang dikirim pengguna.
- `$password` berisi password yang dikirim pengguna.

### Memeriksa Input Kosong

```php
if (empty($username) || empty($password)) {
```

`empty()` memeriksa apakah sebuah nilai kosong.

Tanda `||` berarti **atau**, sehingga kondisi tersebut terpenuhi jika:

- Username kosong, atau
- Password kosong.

Jika salah satu kosong, server mengembalikan JSON berikut:

```php
return response()->json([
    'status' => 'error',
    'message' => 'Username dan password harus diisi!',
]);
```

`response()->json()` mengubah array PHP menjadi respons JSON.

### Mencari Pengguna di Database

```php
$user = User::where('username', $username)
    ->where('password', $password)
    ->first();
```

Bagian ini menggunakan Eloquent, yaitu fitur Laravel untuk berinteraksi dengan database.

Alurnya:

1. `User` menunjuk ke model pengguna pada `app/Models/User.php`.
2. Model `User` terhubung ke tabel `users`.
3. `where('username', $username)` mencari baris dengan username yang cocok.
4. `where('password', $password)` mencari baris dengan password yang cocok.
5. `first()` mengambil satu pengguna pertama yang memenuhi kedua kondisi.

### Memeriksa Apakah Pengguna Ditemukan

```php
if ($user) {
```

Jika pengguna ditemukan, variabel `$user` berisi data pengguna.

Jika tidak ditemukan, proses berlanjut ke respons login gagal:

```php
return response()->json([
    'status' => 'error',
    'message' => 'Username atau password salah!',
]);
```

## 3. Output

### Output Saat Login Berhasil

Jika pengguna ditemukan, server mengirim JSON:

```json
{
  "status": "success",
  "message": "Login berhasil!",
  "data": {
    "id_user": 1,
    "username": "admin",
    "role": "admin"
  }
}
```

Browser membaca JSON tersebut pada JavaScript:

```javascript
if (hasil.status === "success") {
```

Kemudian browser menyimpan data login:

```javascript
localStorage.setItem("isLoggedIn", "true");
localStorage.setItem("role", hasil.data.role);
localStorage.setItem("id_user", hasil.data.id_user);
localStorage.setItem("username", hasil.data.username);
```

Selanjutnya, browser membuka halaman berdasarkan role:

- `admin` membuka halaman validasi admin.
- `penjual` membuka halaman penjual.
- `pembeli` membuka halaman menu pembeli.

### Output Saat Login Gagal

Jika input kosong atau pengguna tidak ditemukan, JavaScript menampilkan pesan:

```javascript
pesanError.innerText = hasil.message;
pesanError.style.display = "block";
```

Pesan yang mungkin ditampilkan adalah:

- `Username dan password harus diisi!`
- `Username atau password salah!`

## Ringkasan Alur Lengkap

```text
1. Pengguna mengisi form login.
2. JavaScript mengambil username dan password.
3. JavaScript mengirim data ke /login.php dengan method POST.
4. Route mengarahkan request ke AuthController::login().
5. Controller mengambil username dan password dari Request.
6. Controller memeriksa apakah input tidak kosong.
7. Model User mencari pengguna yang mempunyai username dan password cocok.
8. Jika ditemukan:
   - Server mengirim status success.
   - Browser menyimpan data pengguna.
   - Browser membuka halaman sesuai role.
9. Jika tidak ditemukan:
   - Server mengirim status error.
   - Browser menampilkan pesan kesalahan.
```

## 1 Kelebihan

Cara penulisan kode ini memiliki **pemisahan tugas yang jelas**:

- Controller mengatur proses login.
- Model `User` mengatur akses data pengguna.
- Route menghubungkan URL dengan controller.
- View menampilkan halaman login.

Pemisahan ini membuat alur aplikasi mudah dipelajari oleh pemula.

## 1 Kelemahan

Cara penulisan kode ini **belum aman untuk autentikasi yang sebenarnya** karena password dibandingkan secara langsung:

```php
->where('password', $password)
```

Password sebaiknya disimpan dalam bentuk hash, bukan teks biasa.

Untuk implementasi yang lebih aman, Laravel menyediakan:

- `Hash::make()` untuk mengenkripsi password saat disimpan.
- `Hash::check()` untuk memeriksa password saat login.
- Session atau autentikasi bawaan Laravel untuk mengelola status login.
