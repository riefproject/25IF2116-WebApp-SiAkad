# RANCANGAN APLIKASI SISTEM AKADEMIK

Studi Kasus: Sistem Akademik Sederhana
Fitur: Login, Pengelolaan Mata Kuliah, Pengelolaan Pengguna

## Studi Kasus
Sistem Akademik dengan ruang lingkup yang sederhana, meliputi:
1. Register
2. Login
3. Navigasi yang dapat diakses berdasarkan Role
4. Manajemen Pengguna
    - Admin/ Operator: Full access.
    - Mahasiswa: Mengambil mata kuliah.

## Rancangan Basis Data (Conceptual Data Model)

**INGAT UNTUK TIDAK MENAMBAHKAN TABEL SELAIN TABEL INI DAN TABEL DEFAULT DARI LARAVEL YANG BERHUBUNGAN DENGAN JALANNYA APLIKASI**
### 1. Tabel `students`
Tabel ini menyimpan informasi dasar mengenai mahasiswa.

| Nama Kolom   | Tipe Data  | Keterangan                             |
|--------------|------------|----------------------------------------|
| **student_id** | `INTEGER`  | **Primary Key**. ID unik untuk setiap mahasiswa. |
| `entry_year` | `YEAR`     | Tahun masuk mahasiswa.                 |

### 2. Tabel `users`
Tabel ini berfungsi untuk menyimpan data akun pengguna yang dapat login ke sistem, dalam hal ini adalah mahasiswa.

| Nama Kolom  | Tipe Data     | Keterangan                           |
|-------------|---------------|--------------------------------------|
| **user_id** | `INTEGER`     | **Primary Key**. ID unik untuk setiap pengguna. |
| `username`  | `VARCHAR`     | Nama pengguna untuk login.           |
| `password`  | `VARCHAR`     | Kata sandi pengguna (sebaiknya di-hash). |
| `role`      | `VARCHAR`     | Peran pengguna (misalnya, 'student'). |
| `full_name` | `VARCHAR`     | Nama lengkap pengguna.               |

### 3. Tabel `courses`
Tabel ini berisi daftar semua mata kuliah yang tersedia.

| Nama Kolom     | Tipe Data  | Keterangan                             |
|----------------|------------|----------------------------------------|
| **course_id** | `INTEGER`  | **Primary Key**. ID unik untuk setiap mata kuliah. |
| `course_name`  | `VARCHAR`  | Nama mata kuliah.                      |
| `credits`      | `INTEGER`  | Jumlah SKS (Satuan Kredit Semester) dari mata kuliah. |

### 4. Tabel `takes`
Ini adalah tabel penghubung (*junction table*) yang mencatat mahasiswa mana yang mengambil mata kuliah apa.

| Nama Kolom     | Tipe Data  | Keterangan                             |
|----------------|------------|----------------------------------------|
| **student_id** | `INTEGER`  | **Foreign Key** yang merujuk ke `students(student_id)`. |
| **course_id** | `INTEGER`  | **Foreign Key** yang merujuk ke `courses(course_id)`. |
| `enroll_date`  | `DATE`     | Tanggal mahasiswa mendaftar untuk mata kuliah tersebut. |
*Catatan: `student_id` dan `course_id` bersama-sama membentuk **Composite Primary Key**.*

---

## Relasi Antar Tabel

Relasi antar tabel mendefinisikan bagaimana data saling terhubung.

### 1. `students` dan `users` (Relasi *One-to-One*)
- **Keterangan**: Setiap record di tabel `students` berelasi dengan satu record di tabel `users`. Ini menyiratkan bahwa setiap mahasiswa memiliki satu akun pengguna yang unik.
- **Implementasi**: Tabel `students` kemungkinan memiliki sebuah *foreign key* (misalnya `user_id`) yang merujuk ke `user_id` di tabel `users`. Pada diagram, ini ditandai dengan relasi "as".

### 2. `students`, `takes`, dan `courses` (Relasi *Many-to-Many*)
- **Keterangan**: Relasi antara mahasiswa (`students`) dan mata kuliah (`courses`) adalah *many-to-many*. Artinya:
    - Satu mahasiswa dapat mengambil banyak mata kuliah.
    - Satu mata kuliah dapat diambil oleh banyak mahasiswa.
- **Implementasi**: Relasi ini diimplementasikan melalui tabel perantara, yaitu tabel `takes`.
    - **`students` ke `takes`**: Relasi *one-to-many*. Satu mahasiswa (`student_id`) bisa muncul berkali-kali di tabel `takes`.
    - **`courses` ke `takes`**: Relasi *one-to-many*. Satu mata kuliah (`course_id`) bisa muncul berkali-kali di tabel `takes`.

## Alur Kerja
1. Register: Simpan user ke database
2. Login: Proses autentikasi dengan verifikasi kredensial (hashed password)
3. Session/ JWT: Menyimpan sesi pengguna untuk berinteraksi dengan sistem
4. Middleware: Proteksi route berdasarkan role
5. Navigasi Dinamis: Menampilkan menu sesuai dengan role

## Aspek Teknis
1. Operasi CRUD yang melibatkan dua tabel yang berelasi
2. Penerapan Session/ JWT untuk Autentikasi
3. Pengaturan Routing & Middleware untuk proteksi halaman
4. JavaScript Dasar
    - DOM Manipulation
    - Event Handler (sebagai contoh untuk tombol logout)

## Teknologi yang Digunakan
- Backend: Laravel
- Database: PostgreSQL
- Frontend: Tailwind CSS
- Library: Laravel Breeze
- Library JWT: Firebase/JWT (pilih salah satu)

## Tugas Praktikum
1. Tentukan tipe data yang tepat pada setiap kolom tabel!
2. Diperkenankan untuk menambah kolom pada tabel sesuai dengan kebutuhan! **(Tidak boleh menambah tabel!)**
3. Membuat Form Login
4. Students bisa melihat daftar courses, dan enroll courses.
5. Admin bisa mengelola courses, mengelola students
6. Membuat navigasi (menu) yang dinamis berdasarkan role
7. Gunakan session untuk memproteksi halaman sesuai role
8. Uji coba penggunaan sebagai admin dan students
9. Deliverable dalam bentuk program dan screenshot uji coba aplikasi








