# Folder Map & Penjelasan

Berikut adalah penjelasan singkat tentang fungsi beberapa folder utama di Laravel yang kita gunakan:

### 1. `app/Http/Controllers`
Fungsinya adalah tempat menyimpan file Controller. Controller bertugas menerima *request* (permintaan) dari URL, memproses logika aplikasi (termasuk menyiapkan data), dan meneruskan (*return*) data tersebut untuk ditampilkan ke dalam View.

### 2. `resources/views`
Fungsinya adalah tempat menyimpan file tampilan antarmuka (UI) dalam format Blade templat (`.blade.php`). View bertanggung jawab murni pada sisi presentasi dan menggunakan data yang diberikan oleh Controller untuk dirender ke dalam struktur HTML.

### 3. `routes`
Fungsinya adalah tempat mendefinisikan seluruh rute URL dari aplikasi. Khususnya `routes/web.php`, di sini kita mencocokkan alamat URL yang diakses oleh pengguna dengan Controller dan metode (fungsi) spesifik yang harus dieksekusi.

### 4. `public`
Fungsinya adalah sebagai satu-satunya *document root* yang dapat diakses langsung secara publik via browser. Folder ini berisi file `index.php` (titik awal masuk aplikasi) dan tempat kita menyimpan aset-aset statis publik seperti *file* CSS, gambar (`img/`), JavaScript, dan ikon.

---

## File yang Diubah dan Dibuat pada Percobaan-1

Pada **Percobaan-1** (Proyek CV Pribadi tanpa database dan *Mobile First*), kita telah bekerja dengan file-file berikut:

1. **`routes/web.php`**
   - *Diubah* untuk mengarahkan rute utama (`/`) ke `CVProfileController@index`.
2. **`app/Http/Controllers/CVProfileController.php`**
   - *Dibuat* untuk menginisialisasi dan menampung data riwayat hidup (profil, keahlian, riwayat pendidikan, dsb.) secara terstruktur *hardcoded* (non-database) lalu dikirimkan ke dalam `view('welcome')`.
3. **`resources/views/layouts/app.blade.php`**
   - *Dibuat* sebagai *blueprint* atau kerangka struktur HTML utama (*master layout*) yang berisi konfigurasi _viewport_ penunjang _mobile first_ dan terhubung ke CDN Bootstrap 5.3. 
4. **`resources/views/welcome.blade.php`**
   - *Diubah* secara ekstensif menjadi halaman utama CV kita. Halaman ini menggunakan (extends) layout dari `app.blade.php` dan menampilkan data profil dinamis yang dikirim dari `CVProfileController` dengan menerapkan gaya (styling) kelas Bootstrap 5.3.
