# Penjelasan Halaman Ulasan untuk Pemula

File `resources/views/pembeli/ulasan.blade.php` adalah halaman untuk melihat, menambah, mengedit, dan menghapus ulasan produk. File ini menggabungkan HTML untuk struktur halaman, CSS untuk tampilan, Blade untuk URL Laravel, dan JavaScript untuk berkomunikasi dengan API.

## Konsep Dasar: Input → Proses → Output

```text
Pengguna mengisi form atau memilih Edit/Hapus
        ↓
JavaScript mengirim permintaan ke API ulasan
        ↓
Server memproses permintaan dan membaca/mengubah database
        ↓
Halaman menampilkan daftar ulasan atau pesan hasil proses
```

## 1. Struktur Halaman: HTML

Halaman dimulai dengan struktur HTML:

```html
<!DOCTYPE html>
<html lang="id">
```

- `<!DOCTYPE html>` menyatakan bahwa dokumen menggunakan HTML modern.
- `lang="id"` memberi tahu browser bahwa bahasa halaman adalah bahasa Indonesia.
- Bagian `<head>` berisi informasi halaman dan CSS.
- Bagian `<body>` berisi elemen yang terlihat oleh pengguna.

Tombol kembali menggunakan helper Blade:

```html
<a href="{{ url('/pembeli/menu.php') }}" class="btn-kembali">Kembali ke Menu</a>
```

`url()` membuat URL aplikasi melalui Laravel. Blade mengganti `{{ ... }}` dengan hasil URL tersebut saat halaman dibuat.

## 2. Tampilan: CSS

Aturan CSS di dalam `<style>` mengatur warna, jarak, ukuran, dan tata letak halaman.

```css
:root {
    --primary-bg: #FFFBE9;
    --accent-orange: #F28B2A;
}
```

`--primary-bg` dan `--accent-orange` adalah variabel CSS. Nilainya digunakan kembali, misalnya untuk warna latar dan tombol.

Class seperti `.card`, `.ulasan-item`, dan `.rating` mengatur tampilan form dan setiap ulasan. File tema tambahan dimuat melalui:

```html
<link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
```

`asset()` adalah helper Laravel untuk membuat URL file aset di folder publik.

## 3. Input: Form Ulasan

Form memiliki beberapa input:

```html
<input type="hidden" id="edit_id">
<input type="number" id="id_produk" required>
<select id="rating" required>...</select>
<textarea id="komentar" rows="3" required></textarea>
```

- `edit_id` menyimpan ID ulasan yang sedang diedit. Input ini tidak terlihat.
- `id_produk` menampung ID produk.
- `rating` menyediakan pilihan rating 1 sampai 5.
- `komentar` menampung teks ulasan.
- `required` meminta browser memastikan input terisi sebelum form dikirim.

## 4. Persiapan Login dan URL API

```javascript
if(localStorage.getItem("isLoggedIn") !== "true") {
    window.location.href = "{{ url('/login.html') }}";
}
```

JavaScript memeriksa nilai `isLoggedIn` di penyimpanan browser. Jika nilainya bukan `"true"`, browser diarahkan ke halaman login.

```javascript
const namaPembeli = localStorage.getItem("username");
const API_URL = "{{ url('/pembeli/ulasan_api.php?api_key=joybite123') }}";
```

- `namaPembeli` mengambil username yang disimpan di browser.
- `API_URL` menyimpan alamat endpoint API ulasan.
- `const` membuat variabel yang tidak ditugaskan ulang.

## 5. `muatUlasan()`: Mengambil dan Menampilkan Daftar

```javascript
function muatUlasan() {
    fetch(API_URL)
```

`fetch()` mengirim permintaan ke API. Karena tidak ditentukan method-nya, permintaan ini menggunakan `GET`.

```javascript
.then(res => res.json())
.then(hasil => {
```

Balasan server dibaca sebagai JSON. Kode kemudian mengosongkan elemen daftar dan memeriksa apakah API mengembalikan status sukses serta data ulasan:

```javascript
if(hasil.status === 'success' && hasil.data.length > 0) {
```

Jika ada ulasan, `forEach()` memproses setiap ulasan dan membentuk kartu berisi rating, komentar, nama, dan ID produk. Tombol Edit dan Hapus ditampilkan hanya jika nama ulasan sama dengan username yang tersimpan di browser.

Jika tidak ada ulasan, halaman menampilkan teks “Belum ada ulasan.”

## 6. Mengirim Form: Menambah atau Mengedit

```javascript
document.getElementById('formUlasan').addEventListener('submit', function(e){
    e.preventDefault();
```

Saat form dikirim, `preventDefault()` mencegah browser memuat ulang halaman.

JavaScript mengambil nilai dari form dan membuat objek `payload`:

```javascript
const payload = {
    id: idEdit,
    nama_pembeli: namaPembeli,
    id_produk: document.getElementById('id_produk').value,
    rating: document.getElementById('rating').value,
    komentar: document.getElementById('komentar').value
};
```

Jenis permintaan dipilih berdasarkan ada atau tidaknya `edit_id`:

```javascript
const method = idEdit ? 'PUT' : 'POST';
```

- Jika `idEdit` terisi, berarti sedang mengedit, sehingga menggunakan `PUT`.
- Jika kosong, berarti menambah ulasan baru, sehingga menggunakan `POST`.

Permintaan dikirim sebagai JSON:

```javascript
fetch(API_URL, {
    method: method,
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
})
```

`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON agar bisa dikirim ke server.

Setelah balasan diterima, halaman menampilkan pesan dengan `alert()`. Jika sukses, form direset dan daftar ulasan dimuat ulang.

## 7. `editUlasan()`: Mengisi Form untuk Edit

```javascript
function editUlasan(id, id_produk, rating, komentar) {
```

Fungsi ini memasukkan data ulasan terpilih ke form:

- Judul form berubah menjadi “Edit Ulasan”.
- ID ulasan disimpan di `edit_id`.
- Produk, rating, dan komentar dimasukkan ke input.
- Input produk dinonaktifkan selama edit.
- Tombol Batal ditampilkan.
- Halaman digulir ke atas agar form terlihat.

## 8. `batalEdit()`: Membatalkan atau Mereset Form

```javascript
function batalEdit() {
```

Fungsi ini mengembalikan form ke keadaan awal: judul berubah kembali, nilai form direset, ID edit dikosongkan, input produk diaktifkan, dan tombol Batal disembunyikan.

## 9. `hapusUlasan()`: Menghapus Ulasan

```javascript
function hapusUlasan(id) {
    if(confirm("Yakin menghapus ulasan ini?")) {
```

`confirm()` meminta pengguna mengonfirmasi penghapusan. Jika pengguna setuju, JavaScript mengirim permintaan `DELETE` ke API dengan ID ulasan.

Setelah menerima balasan, halaman menampilkan pesan dan memuat ulang daftar ulasan.

## 10. Memuat Ulasan Saat Halaman Dibuka

```javascript
muatUlasan();
```

Pemanggilan ini menjalankan fungsi pemuatan daftar segera setelah JavaScript dijalankan, sehingga ulasan bisa langsung ditampilkan.

## Ringkasan Alur

1. Halaman memeriksa status login di `localStorage`.
2. Halaman memanggil API untuk mengambil dan menampilkan ulasan.
3. Pengguna mengisi form; JavaScript mengirim `POST` untuk ulasan baru.
4. Saat edit, form diisi kembali dan JavaScript mengirim `PUT`.
5. Saat hapus, pengguna mengonfirmasi dan JavaScript mengirim `DELETE`.
6. Setelah perubahan berhasil, halaman memuat ulang daftar ulasan.

## Satu Kelebihan

Halaman menyediakan alur tambah, lihat, edit, dan hapus tanpa perlu memuat ulang halaman sepenuhnya. Form dan fungsi JavaScript dipisahkan berdasarkan tugasnya, sehingga alurnya relatif mudah dipelajari.

## Satu Kelemahan

Data ulasan dari API dimasukkan ke halaman menggunakan `innerHTML`. Jika teks komentar atau nama berisi konten HTML yang tidak tepercaya dan tidak di-escape, browser dapat memperlakukannya sebagai markup, bukan sekadar teks. Untuk data pengguna, penggunaan `textContent` atau proses escaping yang tepat lebih aman.
