# Service Booking System

Sistem reservasi layanan berbasis web yang memungkinkan pengguna melakukan booking jadwal secara online untuk menghindari antrean fisik. Project ini dibangun menggunakan Laravel dan dirancang dengan alur yang sederhana, cepat, dan mudah digunakan baik oleh pelanggan maupun admin.

---

## 📌 Overview

Service Booking System membantu bisnis layanan seperti:

- Barbershop
- Cuci mobil
- Klinik / dokter
- Konsultasi
- Service lainnya berbasis jadwal

Dengan sistem ini, pelanggan dapat melihat slot waktu yang tersedia secara real-time dan melakukan booking tanpa harus menelepon atau datang langsung.

---

## 🎯 Goals

### Product Goals

- Membuat aplikasi booking sederhana dan ringan.
- Menghindari double booking.
- Mempermudah admin dalam mengelola jadwal reservasi.

### User Goals

- ✅ Melihat slot waktu yang tersedia.
- ✅ Booking layanan dengan cepat.
- ✅ Mengurangi waktu tunggu di lokasi.

### Success Metrics

- Booking selesai kurang dari 1 menit.
- Tidak ada booking bentrok pada jam yang sama.

---

# 🛠️ Tech Stack

| Technology              | Description          |
| ----------------------- | -------------------- |
| Laravel 10/11/12        | Backend Framework    |
| PHP                     | Programming Language |
| MySQL                   | Database             |
| Blade                   | Templating Engine    |
| Bootstrap / TailwindCSS | Frontend Styling     |

---

# ✨ Features

## 👤 User Features

- Melihat slot booking berdasarkan tanggal.
- Memilih jam yang tersedia.
- Mengisi form booking:
  - Nama
  - Nomor HP
  - Jam Booking
- Mendapatkan konfirmasi booking.
- Slot yang sudah dibooking otomatis tidak bisa dipilih.

## 🔐 Admin Features

- Login admin.
- Melihat daftar booking hari ini.
- Membatalkan booking.
- Mengelola data reservasi.

## ⚙️ System Features

- Validasi input form.
- Pencegahan double booking.
- Real-time slot availability.
- Alert sukses setelah booking berhasil.

---

# 📖 User Flow

```text
Buka Website
   ↓
Pilih Tanggal
   ↓
Pilih Jam Tersedia
   ↓
Isi Form Booking
   ↓
Submit Booking
   ↓
Booking Confirmation
```

---

# 🧩 User Stories

## P0 - Must Have (MVP)

- User dapat melihat slot waktu tersedia.
- User dapat melakukan booking.
- Admin dapat melihat daftar booking.
- Sistem menolak slot yang sudah terisi.

## P1 - Nice to Have

- Email / WhatsApp notification.
- Dashboard statistik pengunjung.
- Member account system.

---

# 🎨 UI/UX Reference

Inspirasi desain:

- Traveloka Xperience
- Calendly

Target tampilan:

- Bersih
- Modern
- Responsive
- Mudah digunakan

---

# 📂 Database Structure

## Admin Table

| Field    | Type   |
| -------- | ------ |
| id       | bigint |
| name     | string |
| email    | string |
| password | string |

## Bookings Table

| Field         | Type   |
| ------------- | ------ |
| id            | bigint |
| booking_code  | string |
| customer_name | string |
| phone_number  | string |
| booking_date  | date   |
| booking_time  | time   |
| status        | string |

---

# 🚀 Installation

## 1. Clone Repository

```bash
git clone https://github.com/your-username/service-booking-system.git
```

## 2. Masuk ke Folder Project

```bash
cd service-booking-system
```

## 3. Install Dependency

```bash
composer install
```

## 4. Copy Environment File

```bash
cp .env.example .env
```

## 5. Generate Application Key

```bash
php artisan key:generate
```

## 6. Setup Database

Buat database baru di MySQL lalu sesuaikan konfigurasi `.env`

```env
DB_DATABASE=booking_system
DB_USERNAME=root
DB_PASSWORD=
```

## 7. Run Migration

```bash
php artisan migrate
```

## 8. Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di:

```bash
http://127.0.0.1:8000
```

---

# 📷 Main Pages

## 🏠 Homepage

- Deskripsi layanan
- Tombol Book Now

## 📅 Booking Page

- Pilih tanggal
- Pilih slot waktu
- Form booking

## 🛡️ Admin Dashboard

- Tabel reservasi
- Cancel booking
- Monitoring jadwal

---

# 🔒 Validation Rules

Sistem akan:

- Menolak input kosong.
- Menolak slot yang sudah dibooking.
- Menyimpan booking dengan kode unik.

---

# 🎯 Definition of Done

- ✅ User dapat melakukan booking.
- ✅ Data booking tersimpan di database.
- ✅ Tidak ada double booking.
- ✅ Admin dapat melihat booking.
- ✅ Validasi berjalan dengan baik.

---

# 📈 Future Improvements

- Email notification
- WhatsApp integration
- Payment gateway
- Multi-service booking
- Calendar integration

---

# 👨‍💻 Author

Developed by **Alif Sufi Muhsinin**

---
