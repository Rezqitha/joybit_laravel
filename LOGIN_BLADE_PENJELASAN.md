# Penjelasan Halaman Login untuk Pemula

File `resources/views/auth/login.blade.php` adalah halaman login JoyBite. File ini menggabungkan HTML untuk struktur halaman, CSS untuk tampilannya, Blade untuk membuat URL Laravel, dan JavaScript untuk mengirim data login.

## Konsep Dasar: Input → Proses → Output

```text
Pengguna mengetik username dan password
        ↓
JavaScript mengirim data ke server
        ↓
Server memeriksa data dan mengirim hasil
        ↓
Browser menampilkan pesan atau mengarahkan pengguna
```

## 1. Struktur Halaman: HTML

```html
<!DOCTYPE html>
<html lang="id">
```

- `<!DOCTYPE html>` menyatakan bahwa dokumen menggunakan HTML modern.
- `lang="id"` menyatakan bahasa utama halaman adalah bahasa Indonesia.
- `<head>` berisi informasi halaman dan CSS.
- `<body>` berisi elemen yang terlihat oleh pengguna.

Form login berada di dalam elemen:

```html
<form id="formLogin">
```

Form berisi input username dan password, tombol Masuk, serta tempat untuk menampilkan pesan kesalahan.

```html
<input type="text" id="username" placeholder="Username" required>
<input type="password" id="password" placeholder="Password" required>
```

- `type="text"` digunakan untuk memasukkan username.
- `type="password"` menyamarkan karakter password saat diketik.
- `id` menjadi penanda agar JavaScript dapat mengambil nilai input.
- `required` meminta browser memastikan input terisi sebelum form dikirim.

## 2. Tampilan: CSS

Aturan CSS di dalam `<style>` mengatur warna, ukuran, jarak, dan tata letak halaman.

- `body` mengatur latar, warna teks, dan posisi konten.
- `.login-wrapper` menyusun judul dan kartu login dalam dua kolom.
- `.login-card` memberi tampilan kartu putih dengan sudut membulat dan bayangan.
- `input:focus` mengubah tampilan input saat sedang dipilih.
- `button:hover` mengubah warna tombol saat kursor berada di atasnya.

Aturan `@media (max-width: 768px)` menyesuaikan layout untuk layar kecil dengan mengubah susunan menjadi satu kolom.

CSS tambahan dimuat menggunakan helper Laravel:

```html
<link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
```

`asset()` membantu membuat URL untuk file aset yang tersedia di aplikasi.

## 3. Blade: URL dari Laravel

```javascript
const baseURL = "{{ url('/') }}";
```

Blade mengganti `{{ url('/') }}` dengan URL dasar aplikasi ketika halaman dirender oleh Laravel. `const` membuat variabel JavaScript yang nilainya tidak ditugaskan ulang.

## 4. Input: Mengambil Data Form

Saat form dikirim, JavaScript menangani event `submit`:

```javascript
document.getElementById('formLogin').addEventListener('submit', function(e) {
    e.preventDefault();
```

- `getElementById()` mencari elemen berdasarkan ID.
- `addEventListener('submit', ...)` menjalankan fungsi saat form dikirim.
- `e.preventDefault()` mencegah browser memuat ulang halaman secara otomatis.

Nilai input kemudian disimpan ke dalam objek:

```javascript
const dataLogin = {
    username: document.getElementById('username').value,
    password: document.getElementById('password').value
};
```

Objek tersebut berisi username dan password yang diketik pengguna.

## 5. Proses: Mengirim Data ke Server

```javascript
fetch(`${baseURL}/login.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(dataLogin)
})
```

- `fetch()` mengirim permintaan dari browser ke server.
- `POST` menunjukkan bahwa browser mengirim data untuk diproses.
- `Content-Type` menyatakan bahwa isi permintaan berupa JSON.
- `JSON.stringify()` mengubah objek JavaScript menjadi teks JSON.
- Endpoint `/login.php` diarahkan oleh Laravel ke proses login.

## 6. Output: Membaca Hasil Server

```javascript
.then(response => response.json())
.then(hasil => {
```

Pertama, balasan server dibaca sebagai JSON. Selanjutnya, kode memeriksa `hasil.status`.

### Jika login berhasil

```javascript
if(hasil.status === "success") {
```

Browser menyimpan status login, role, ID pengguna, dan username di `localStorage`:

```javascript
localStorage.setItem("isLoggedIn", "true");
localStorage.setItem("role", hasil.data.role);
localStorage.setItem("id_user", hasil.data.id_user);
localStorage.setItem("username", hasil.data.username);
```

Setelah itu, pengguna diarahkan sesuai role:

- `admin` menuju halaman validasi admin.
- `penjual` menuju halaman penjual.
- `pembeli` menuju halaman menu pembeli.

### Jika login gagal

```javascript
pesanError.innerText = hasil.message;
pesanError.style.display = "block";
```

Pesan dari server dimasukkan ke elemen `pesanError` dan ditampilkan kepada pengguna.

### Jika terjadi kesalahan komunikasi

```javascript
.catch(error => console.error('Error:', error));
```

Jika permintaan gagal atau balasan tidak dapat dibaca sebagai JSON, kesalahan dicatat di console browser.

## 7. Pengalihan Jika Sudah Login

Saat halaman dibuka, kode memeriksa `isLoggedIn` di `localStorage`. Jika nilainya `"true"`, browser membaca role dan mengarahkan pengguna ke halaman yang sesuai. Jika role tidak dikenali, data `localStorage` dibersihkan dengan `localStorage.clear()`.

## Ringkasan Alur

1. Browser menampilkan form login.
2. Pengguna memasukkan username dan password.
3. JavaScript mengambil nilai input dan mengirimnya sebagai JSON ke server.
4. Server memeriksa data lalu mengembalikan status dan pesan.
5. Jika berhasil, browser menyimpan informasi login dan mengarahkan pengguna sesuai role.
6. Jika gagal, browser menampilkan pesan kesalahan.

## Satu Kelebihan

Halaman memberi respons tanpa memuat ulang seluruh halaman, dan pengguna langsung diarahkan ke halaman sesuai role setelah login berhasil.

## Satu Kelemahan

Status login dan informasi pengguna disimpan di `localStorage`, yang dapat dibaca atau diubah di browser. Karena itu, `localStorage` saja tidak membuktikan bahwa pengguna benar-benar terautentikasi; server tetap perlu memeriksa autentikasi, misalnya dengan session Laravel.
