# 🎓 Aplikasi Penerimaan Mahasiswa Baru - Universitas Nasional Raya

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![SweetAlert](https://img.shields.io/badge/SweetAlert-ff69b4?style=for-the-badge)

Aplikasi manajemen pendaftaran mahasiswa baru berbasis web dengan fitur **multi-role** (Admin dan Calon Mahasiswa), dibangun menggunakan **Laravel 12**, **MySQL**, dan antarmuka modern berbasis **Tabler UI**.

---

## ✨ Fitur Utama

### 👨‍💼 Admin

- ✅ Verifikasi akun calon mahasiswa
- ✅ Verifikasi data pendaftaran
- ✅ Kelola pengumuman (draft & publikasi)
- ✅ Lihat daftar mahasiswa terdaftar
- ✅ Update profil admin

### 🧑‍🎓 Calon Mahasiswa (User)

- 📝 Isi form pendaftaran secara online
- 📁 Upload dokumen persyaratan
- 🔍 Cek status pendaftaran real-time
- 📰 Akses pengumuman
- ✅ Update profil pribadi

---

## 🔧 Teknologi yang Digunakan

| Teknologi      | Keterangan                     |
| -------------- | ------------------------------ |
| Laravel 12     | Framework utama backend        |
| Laravel Breeze | Otentikasi bawaan Laravel      |
| MySQL          | Basis data relasional          |
| Bootstrap 5    | Styling responsif              |
| Tabler.io      | Template dashboard (Modernize) |
| SweetAlert     | Popup notifikasi interaktif    |
| Laravel Policy | Pengaturan hak akses (roles)   |

---

## Spesifikasi yang Disarankan

- **RAM**: 8 GB atau lebih
- **Penyimpanan**: 4 GB atau lebih (untuk performa optimal dan penyimpanan jangka panjang)
- **Prosesor**: 2 vCPU

---

## 🚀 Instalasi

**1. Clone repository**

```bash
git clone https://github.com/Sertifikasi-Web-Developer-LSPP1-UMDP/assessment-batch-4-AdrianSuparto.git
```

**2. Instal dependencies**

```bash
composer install
```

```bash
npm install

```

```bash
npm run build

```

**3. Konfigurasi environment**

```bash
cp .env.example .env
```

Edit file `.env` dengan konfigurasi berikut:

```bash
APP_NAME=Pendaftaran_Mahasiswa_Baru
APP_ENV=local
APP_KEY=    # Jalankan `php artisan key:generate` untuk mengisi nilai ini
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unr
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan key:generate
```

**4. Migrasi dan seed database**

```bash
 php artisan migrate --seed
```

**5. Akun Default Admin**

- Email: `admin@gmail.com`
- Password: `11111111`

---

## 🛡️ Struktur Policy (Hak Akses)

```bash
app/Policies/
├── MahasiswaPolicy.php     # Hak akses fitur pendaftaran
├── PengumumanPolicy.php    # Hak akses pengelolaan pengumuman
└── UserPolicy.php          # Hak akses manajemen user
```

---

## 🖼️ Cuplikan Layar

Berikut adalah beberapa tampilan dari aplikasi:

### 🏠 Landing Page

![Landing Page](LSP/public/screenshots/landingpage.png)

### 🧑‍🎓 Registrasi Mahasiswa

- Form Registrasi  
  ![Form Registrasi](LSP/public/screenshots/register.png)
- Gagal Registrasi  
  ![Register Error](LSP/public/screenshots/registererror.png)
- Registrasi Berhasil  
  ![Register Success](LSP/public/screenshots/registersuccess.png)

### 🔐 Login

- Gagal Login  
  ![Login Error](LSP/public/screenshots/Loginerror.png)

### ✅ Verifikasi Akun (Admin)

- Daftar Akun Belum Diverifikasi  
  ![Verifikasi Akun](LSP/public/screenshots/verifikasiakun.png)
- Konfirmasi Penolakan  
  ![Verifikasi Warning](LSP/public/screenshots/verifikasiakunwarning.png)
- Verifikasi Berhasil  
  ![Verifikasi Sukses](LSP/public/screenshots/verifikasiakunsuccess.png)

### 📢 Pengumuman

- Tampilan Mahasiswa  
  ![Pengumuman Role Mahasiswa](LSP/public/screenshots/pengumumanrolemahasiswa.png)
- Detail Pengumuman  
  ![Detail Pengumuman](LSP/public/screenshots/detailpengumuman.png)
- CRUD Pengumuman  
  ![CRUD Pengumuman](LSP/public/screenshots/CRUDpengumuman.png)

### 🗃️ Pendaftaran Mahasiswa

- Verifikasi Pendaftaran oleh Admin  
  ![Verifikasi Pendaftaran](LSP/public/screenshots/verifikasipendaftaranmahasiswabaru.png)
- Daftar Mahasiswa Terdaftar  
  ![Daftar Mahasiswa](LSP/public/screenshots/daftarmahasiswaterdaftar.png)
- Form Pendaftaran Mahasiswa  
  ![Form Pendaftaran Mahasiswa](LSP/public/screenshots/formpendaftaranmahasiswa.png)
- Status Pendaftaran Mahasiswa  
  ![Status Pendaftaran](LSP/public/screenshots/statuspendaftaranmahasiswa.png)

### 🧑‍💼 Edit Profil

![Edit Profil](LSP/public/screenshots/editprofil.png)

---

## 📦 Detail Template

### 🧭 Dashboard Admin - **Modernize** by Themewagon

**Key Features:**

- 1 Basic Dashboard
- 10+ Halaman Template
- 5+ UI Components
- Bootstrap 5 & SCSS-based CSS
- Tabler Icons
- Basic Form Examples
- Fully Responsive Pages
- Burger Menu
- On-hover Effects
- Developer-Friendly Codebase

**Library & Plugin:**

- jQuery
- Bootstrap 5

**Isi Paket:**

- 10 HTML Pages
- 5 UI Components
- JavaScript Source Files
- CSS/SCSS
- Demo Images

🔗 [Modernize Dashboard - Themewagon](https://themewagon.com/themes/modernize/)

### 🌐 Landing Page - **OnePage** by Themewagon

**Key Features:**

- Bootstrap v5.3.3
- Preloader, Slider, Hero Image
- FAQ, Portfolio, Testimonial Carousel
- Fun-Fact Counters, Pricing Table
- Contact Form UI
- Sticky Top Navigation Bar
- Geolocation, YouTube Video Player
- SEO Friendly & Page-Speed Optimized
- Mobile-First Design, Single Page Layout
- Multilevel Dropdown Menu
- Clean Codebase & Sass Supported

**Library & Plugins:**

- Bootstrap 5
- SwiperJS
- Isotope
- Google Font & Map

**Isi Paket:**

- 1+ HTML Pages
- HTML, CSS, JS Source
- Demo Images
- Library & Plugins

🔗 [OnePage Landing Page - Themewagon](https://themewagon.com/themes/onepage/)

## Kredit

- **Landing Page Template**: [OnePage by Themewagon](https://themewagon.com/themes/onepage/)
- **Dashboard Template**: [Modernize by Themewagon](https://themewagon.com/themes/modernize/)

---

[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/4pjbkw9j)
