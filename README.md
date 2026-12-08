# Sistem Pakar Diagnosis Gangguan Jaringan WiFi
Metode: **Certainty Factor** · PHP + MySQL (XAMPP)

## Cara Menjalankan
1. Salin folder `sp-wifi` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor file `database/db_sp_wifi.sql`.
   (Database `db_sp_wifi` beserta seluruh datanya akan dibuat otomatis.)
4. Buka `http://localhost/sp-wifi/`.

Login admin: `http://localhost/sp-wifi/admin/login.php`
- Username: `admin`
- Password: `admin123`

Jika nama folder bukan `sp-wifi`, ubah `BASE_URL` di `config/koneksi.php`.

## Struktur Folder
```
sp-wifi/
├── index.php              Beranda
├── diagnosa.php           Form gejala + tingkat keyakinan
├── hasil.php              Hasil diagnosa, peringkat CF, detail perhitungan
├── informasi.php          Daftar gangguan & solusi
├── config/koneksi.php     Koneksi database
├── includes/
│   ├── certainty_factor.php  Mesin inferensi Certainty Factor
│   ├── header.php / footer.php
├── admin/                 Login, dashboard, CRUD gejala, gangguan,
│                          basis pengetahuan (MB/MD), riwayat
├── assets/style.css
└── database/db_sp_wifi.sql
```

## Rumus Certainty Factor
- CF pakar = MB − MD
- CF[H,E] = CF pakar × CF user
- CF kombinasi = CF lama + CF[H,E] × (1 − CF lama)

Nilai CF user: Tidak = 0 · Tidak Tahu = 0,2 · Sedikit Yakin = 0,4 · Cukup Yakin = 0,6 · Yakin = 0,8 · Sangat Yakin = 1,0
