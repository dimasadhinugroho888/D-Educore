# D-EduCore — Smart Learning & Online Examination Platform

Sistem manajemen sekolah berbasis web yang mencakup **sistem ujian online**, **manajemen kelas dan jadwal**, **enrollment**, **absensi**, **lesson/syllabus**, **pengumuman**, dan **laporan**. Dibangun ulang dari sistem lama (`cictportal`) menggunakan **Laravel 13**, **MySQL/MariaDB**, **Tailwind CSS v4** (offline), dan **Alpine.js**.

---

## Fitur Utama

### Autentikasi & Hak Akses
- Login/register/reset password (Laravel Breeze)
- 4 role: `super_admin`, `clerk`, `instructor`, `student`
- Redirect otomatis ke dashboard sesuai role
- Verifikasi email, middleware `RoleMiddleware`, cek status akun aktif/suspended
- **Emergency Lockdown** — admin bisa memblokir sementara akses seluruh pengguna non-admin

### Super Admin
- Dashboard statistik sistem (users, schedules, enrollments, dll.)
- Manajemen pengguna (CRUD, import CSV, template import, suspend/aktifkan)
- Manajemen program studi, mata pelajaran, jadwal, enrollment
- Persetujuan/penolakan pending enrollment
- Pengumuman sistem
- **Laporan (Reports)**: performa per subjek, top students, ringkasan absensi, statistik enrollment + export
- **System Settings**: nama sekolah, tahun akademik, semester, atur pendaftaran, passing score default, maintenance mode
- **Purge tools**: bersihkan data exam/absensi/enrollment

### Clerk
- Dashboard ringkasan (statistik + pending enrollments + pengumuman)
- Manajemen mata pelajaran, jadwal, program studi
- Enrollment: setujui/tolak aplikasi pendaftaran
- Pengumuman

### Instructor
- Dashboard + kelas saya (My Classes), roster per kelas
- **Manajemen Exam**: buat/edit/hapus, toggle status, lihat hasil ujian per siswa dengan statistik
- **Question Bank**: soal MCQ (4–5 opsi), true/false, multiple-correct, essay
- **Lesson/Syllabus**: buat lesson berbasis slide, edit, upload
- **Absensi**: buka sesi absensi (generate kode), mark/update/close, lihat riwayat
- **Class Files**: upload materi kelas
- **Assessments**

### Student
- Dashboard + My Subjects (kelas yang diikuti)
- **Daftar ujian** aktif dengan countdown
- **Halaman mengerjakan ujian**: timer auto-submit, anti-cheating (blokir tab-switch dengan warning counter, blokir copy/paste/context menu)
- **Hasil ujian** per ujian (score, percentage, pass/fail)
- Absensi via kode verifikasi
- Lesson viewer (navigasi slide), pengumuman, download class files
- Profil: avatar, telepon, gender, alamat, kata sandi

---

## Teknologi

| Lapisan | Teknologi |
|---------|-----------|
| Backend | Laravel 13 (PHP 8.3+), Eloquent ORM |
| Database | MySQL / MariaDB |
| Frontend | Tailwind CSS v4 (offline), Alpine.js, Vite |
| Font | Inter (lokal, tanpa CDN) |
| Auth | Laravel Breeze (session-based) |

Semua asset (CSS, JS, font) dibuild lokal — **tidak ada dependensi CDN**, bisa berjalan offline.

---

## Persyaratan

- Laragon (atau environment PHP lain)
- PHP 8.3+
- Composer
- Node.js 20+ & npm
- MySQL/MariaDB 10.4+

---

## Instalasi

```bash
# 1. Clone / pindahkan project
cd C:\laragon\www

# 2. Install dependensi PHP
composer install

# 3. Install dependensi frontend
npm install

# 4. Setup environment
cp .env.example .env
php artisan key:generate

# 5. Konfigurasi database di .env
#    DB_DATABASE=d_educore
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Buat database "d_educore" di phpMyAdmin / MySQL

# 7. Jalankan migrasi + seeder (data demo)
php artisan migrate --seed

# 8. Link storage (untuk upload file)
php artisan storage:link

# 9. Build asset
npm run build
#    atau untuk development: npm run dev

# 10. Jalankan server
php artisan serve
#    akses: http://localhost:8000
```

> **Di Laragon**: arahkan document root ke `C:\laragon\www\D-Educore\public` (atau buat virtual host `deducore.test`).

---

## Akun Demo (password semua: `password`)

| Role | Email |
|------|-------|
| Super Admin | `admin@deducore.com` |
| Clerk | `clerk@deducore.com` |
| Instructor | `instructor@deducore.com` / `instructor2@deducore.com` |
| Student | `student@deducore.com` / `student2@deducore.com` / `student3@deducore.com` |

Data demo yang di-seed: 2 program studi (BSIT, BSED), 3 subjek (CS101, WEB101, DB101), 3 jadwal kelas BSIT-1A, enrollment approved, 2 ujian aktif dengan soal contoh, pengumuman, dan lesson syllabus.

---

## Struktur Database

18 tabel (migrasi Laravel):

`course_programs`, `users`, `cache`, `jobs`, `subjects`, `schedules`, `enrollments`, `exams`, `questions`, `student_answers`, `exam_results`, `assessments`, `attendance`, `attendance_logs`, `announcements`, `syllabi`, `class_files`, `settings`

Alur utama:
- **Enrollment**: `users` (student) → `enrollments` → `schedules` (berisi `subject_id`, `instructor_id`, kelas)
- **Exam**: `exams` → `questions` → `student_answers` → `exam_results`
- **Absensi**: `attendance` (sesi, berisi kode) → `attendance_logs` (per siswa, time-in/out)
- **Lesson**: `syllabi` (lesson_data JSON untuk slide), `class_files` untuk file upload

---

## Cara Penggunaan

### Alur Admin
1. Login sebagai `admin@deducore.com`.
2. **System Settings** → atur nama sekolah, tahun akademik, semester; aktifkan lockdown/maintenance bila perlu.
3. **Users** → tambah pengguna atau **Import CSV** (gunakan template yang disediakan).
4. **Programs / Subjects / Schedules** → siapkan kurikulum dan jadwal.
5. **Enrollments** → setujui/tolak pendaftaran mahasiswa.
6. **Reports** → lihat dan export laporan.
7. **Announcements** → buat pengumuman (semua atau per kelas).

### Alur Clerk
1. Login sebagai `clerk@deducore.com`.
2. Kelola subjek, jadwal, program studi; setujui/tolak enrollment dari dashboard.

### Alur Instructor
1. Login sebagai `instructor@deducore.com`.
2. **My Classes** → pilih kelas → lihat **roster** siswa.
3. **Exams** → buat ujian (judul, durasi, passing score, jadwal) → buka **Questions** untuk menambah soal → **toggle** status jadi active.
4. **Results** (per ujian) → lihat statistik dan skor per siswa.
5. **Attendance** → *Open Session* (pilih kelas + tanggal, sistem generate kode) → **Mark** untuk menandai kehadiran siswa → **Close** sesi.
6. **Lessons** → buat lesson slide-based. **Class Files** → upload materi.

### Alur Student
1. Login sebagai `student@deducore.com`.
2. **My Subjects** → lihat kelas yang diikuti.
3. **Exams** → buka ujian aktif → **Take** untuk mengerjakan (timer berjalan, **jangan pindah tab** — akan terhitung warning, 3 warning = auto-submit).
4. **Results** → lihat skor, percentage, dan status lulus/gagal.
5. **Attendance** → masukkan kode sesi yang diberikan instructor untuk menandai kehadiran.
6. **Lessons** → baca materi; **Files** → unduh file kelas; **Announcements** → baca pengumuman.

---

## Struktur Folder Penting

```
app/Http/Controllers/Admin       → super_admin + clerk (management)
app/Http/Controllers/Instructor  → kelas, exam, soal, lesson, absensi, file
app/Http/Controllers/Student     → portal mahasiswa
app/Http/Middleware/RoleMiddleware.php → proteksi role + lockdown
app/Models/                      → model Eloquent + relasi
app/View/Composers/NavComposer   → menu sidebar per role
database/migrations/             → 18 migration
database/seeders/DatabaseSeeder  → akun + data demo
resources/views/admin|instructor|student|layouts
resources/css/app.css            → Tailwind v4 + custom utility (card, btn, badge, dll.)
routes/admin.php, instructor.php, student.php, web.php
public/fonts/Inter/              → font lokal (offline)
```

---

## Command Berguna

| Perintah | Fungsi |
|----------|--------|
| `php artisan migrate:fresh --seed` | Reset DB + isi data demo |
| `php artisan tinker` | Console interaktif |
| `npm run build` | Build asset produksi |
| `npm run dev` | Build asset development (hot reload) |
| `php artisan storage:link` | Link folder upload |

---

## Keamanan

- CSRF protection, escape output Blade (anti-XSS)
- Middleware role + status akun + lockdown
- Anti-cheating ujian (tab-switch warning, blokir copy/paste/contextmenu)
- Validasi input di server (Form Request)
- Timezone Asia/Manila, session database

---

## Dukung Pengembang

Proyek ini dikembangkan secara mandiri. Jika aplikasi ini bermanfaat dan kamu ingin mendukung pengembangannya, kamu bisa berdonasi melalui:

🔗 **https://saweria.co/dimasnugroho888**

Dukungan kamu sangat berarti untuk pengembangan dan perbaikan fitur ke depannya. Terima kasih!
