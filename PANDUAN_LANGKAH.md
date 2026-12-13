# Panduan UAS Rekayasa Web - Data Hewan Peliharaan (NIM akhir 0)

Ganti `NIM` di bawah dengan NIM kamu (contoh: `crud_uas_4120100`).

## 1. Buat project Laravel
```bash
composer create-project laravel/laravel crud_uas_NIM
cd crud_uas_NIM
composer require barryvdh/laravel-dompdf
```

## 2. Buat database
Nyalakan Laragon/XAMPP (Apache + MySQL), buka phpMyAdmin, buat database bernama `db_uas_NIM`.

## 3. Atur file `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_NIM
DB_USERNAME=root
DB_PASSWORD=
```

## 4. Salin file dari ZIP ini
Salin folder `app`, `database`, `resources`, `routes` ke dalam folder project,
lalu pilih **Replace / timpa** jika ditanya.

## 5. Jalankan perintah
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Buka http://127.0.0.1:8000

## 6. Akun login (dibuat otomatis oleh seeder)
- Username: `admin`
- Password: `admin123`
Login di http://127.0.0.1:8000/login

## 7. Testing (wajib dicoba)
- Tambah data (isi semua + upload gambar), lihat, edit, hapus.
- Kosongkan form lalu simpan: error validasi harus muncul.
- Klik Export PDF.
- Setelah upload gambar hewan, halaman depan jadi lebih bagus.

## 8. Upload ke GitHub (public)
```bash
git init
git add .
git commit -m "UAS Rekayasa Web"
git branch -M main
git remote add origin https://github.com/USERNAME/crud_uas_NIM.git
git push -u origin main
```
(Buat repository kosong dulu di github.com, set Public.)

## 9. Screenshot untuk PDF (satu tampilan per halaman)
1. Halaman depan  2. Login  3. Daftar data  4. Tambah  5. Error validasi
6. Edit  7. Detail  8. Hasil export PDF  9. Halaman depan setelah data lengkap

PDF berisi: Nama, NIM, Kelas, Judul Project, link GitHub, link Deploy,
username + password login, lalu screenshot.
Nama file: UAS_RekayasaWeb_NIM_Nama.pdf
Email ke afif@unpam.ac.id, subject: UAS Rekayasa Web - KODE KELAS

## 10. Biar beda dari teman (NIM sama)
Ubah nama brand "PetCare", warna gradient di `welcome.blade.php`,
teks hero, dan isi data hewan dengan data milikmu sendiri.
