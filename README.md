# SiAkad - Sistem Akademik Kampus 🎓

Selamat datang di SiAkad, sebuah Sistem Informasi Akademik modern yang dibangun dengan cinta dan Laravel! 🚀

SiAkad adalah platform yang dirancang untuk mengelola kegiatan akademik di sebuah institusi pendidikan. Dengan antarmuka yang bersih, modern, dan (sekarang) responsif, SiAkad memudahkan admin dan mahasiswa untuk berinteraksi dengan data akademik.

## ✨ Fitur Keren

-   **Manajemen Mahasiswa**: Admin dapat dengan mudah menambah, mengubah, dan menghapus data mahasiswa.
-   **Manajemen Mata Kuliah**: Kelola daftar mata kuliah yang tersedia, termasuk informasi SKS.
-   **Sistem Pendaftaran**: Mahasiswa dapat mendaftar ke mata kuliah yang tersedia.
-   **Dashboard Interaktif**: Baik admin maupun mahasiswa memiliki dashboard personal yang menampilkan informasi relevan.
-   **Greeting Personal**: Dashboard menyapa pengguna dengan sapaan hangat sesuai waktu (Pagi, Siang, Sore, Malam) dalam zona waktu WIB.
-   **Otentikasi Lengkap**: Sistem otentikasi bawaan Laravel Breeze yang aman dan andal.
-   **Desain Responsif**: Tampilan yang dapat menyesuaikan diri di berbagai ukuran layar, dari desktop hingga mobile.

## 🚀 Pembaruan Fitur Enrollment SiAkad: Implementasi Pendaftaran Mata Kuliah Asinkron (Bulk Enrollment) 🚀

Dokumen ini menyajikan rincian teknis dan fungsional dari pembaruan pada modul pendaftaran mata kuliah (Enrollment) di sistem SiAkad. Pembaruan ini berfokus pada transisi dari interaksi berbasis *page reload* menjadi pengalaman pengguna yang sepenuhnya asinkron dan dinamis, khususnya untuk fungsionalitas pendaftaran mata kuliah secara massal (bulk enrollment).

### Analisis Perubahan Mendalam (Deep Scan)

Pembaruan ini melibatkan modifikasi pada tiga file utama di sisi *frontend* dan konfirmasi bahwa tidak ada perubahan yang diperlukan pada *backend*, memanfaatkan *endpoint* API yang sudah ada.

### 1. Perubahan pada `resources/views/enrollment/index.blade.php`

File ini adalah *view* utama untuk halaman pendaftaran mata kuliah. Modifikasi yang dilakukan bertujuan untuk menyediakan antarmuka yang mendukung interaksi asinkron dan menyediakan *hook* bagi JavaScript.

*   **Sebelumnya:**
    *   Bagian "Available Courses" menggunakan form HTML tradisional dengan atribut `action="{{ route('enroll.store') }}"` dan `method="POST"`, yang akan memicu *page reload* saat disubmit.
    *   Tabel mata kuliah yang tersedia memiliki kolom checkbox (`<input type="checkbox" name="courses[]" ...>`) untuk setiap mata kuliah dan sebuah checkbox "Select All" (`id="selectAllCourses"`) di bagian header tabel.
    *   Tombol pendaftaran massal adalah `type="submit"` dengan teks "Enroll Selected Courses".
    *   Tidak ada elemen `div` khusus yang didedikasikan untuk menampilkan notifikasi dinamis di dalam tab "enrollment_list".
    *   Blok `@push('scripts')` hanya berisi skrip JavaScript untuk fungsionalitas "Select All" tradisional.

*   **Setelah Modifikasi:**
    *   **Form Pendaftaran Massal Asinkron:** Form di bagian "Available Courses" diubah menjadi `<form id="bulk-enroll-form" class="mt-6">`. Atribut `action` dan `method` yang memicu submit tradisional telah dihilangkan, menyerahkan kontrol pengiriman data sepenuhnya kepada JavaScript.
    *   **Struktur Tabel yang Diperbarui:**
        *   Header tabel kini menyertakan checkbox dengan `id="select-all-courses"`, yang akan digunakan oleh JavaScript untuk fungsionalitas "Select All" yang baru.
        *   Setiap baris mata kuliah (`<tr>`) kini dilengkapi dengan `id="course-row-{{ $course->course_id }}"`. Ini memungkinkan JavaScript untuk secara spesifik menargetkan dan memperbarui tampilan baris mata kuliah setelah proses pendaftaran.
        *   Kolom checkbox untuk setiap mata kuliah (`<input type="checkbox" name="courses[]" value="{{ $course->course_id }}" class="course-checkbox" ...>`) tetap dipertahankan, namun kini akan dikelola oleh JavaScript.
        *   Kolom status (`<td>`) kini memiliki `class="status-cell"`, mempermudah JavaScript dalam memperbarui teks atau badge status mata kuliah.
    *   **Tombol Pendaftaran Asinkron:** Tombol di bawah tabel diubah menjadi `<x-primary-button type="button" id="bulk-enroll-button">Enroll Selected Courses</x-primary-button>`. Atribut `type="button"` secara eksplisit mencegah submit form tradisional, mengalihkan penanganan event klik ke JavaScript.
    *   **Kontainer Notifikasi Lokal:** Sebuah `div` kosong dengan `id="enrollment-notifications-container"` ditambahkan di dalam `div x-show="tab === 'enrollment_list'"` untuk menampung notifikasi dinamis yang spesifik untuk tab ini.
    *   **Injeksi Variabel JavaScript:** Blok `@push('scripts')` kini menginjeksikan variabel global `window.STUDENT_ID` (berisi ID mahasiswa yang sedang login) dan `window.CSRF_TOKEN` (token CSRF Laravel) ke dalam lingkungan JavaScript. Ini krusial untuk otentikasi dan keamanan request API.
    *   **Inklusi Skrip Asinkron:** File JavaScript baru, `resources/js/enrollment-ajax.js`, kini di-include menggunakan `<script src="{{ asset('js/enrollment-ajax.js') }}" defer></script>` di dalam blok `@push('scripts')`.

### 2. Perubahan pada `resources/js/enrollment-ajax.js`

File ini adalah komponen inti yang mengimplementasikan logika asinkron untuk pendaftaran mata kuliah massal.

*   **Sebelumnya:** File ini tidak ada.

*   **Setelah Modifikasi (File Baru):**
    *   **Deklarasi Elemen DOM:** Mengambil referensi ke elemen-elemen DOM kunci seperti `notificationArea` (kontainer notifikasi global), `bulkEnrollButton`, `selectAllCoursesCheckbox`, dan `courseCheckboxes`.
    *   **Fungsi Utilitas `showNotification`:** Sebuah fungsi baru yang bertanggung jawab untuk membuat, menampilkan, dan menghilangkan notifikasi (sukses/error) secara dinamis. Notifikasi ini menggunakan styling Tailwind CSS (misalnya, `bg-blue-500` untuk info/sukses, `bg-red-500` untuk error), dilengkapi dengan efek transisi, dan akan hilang secara otomatis setelah 3 detik.
    *   **Logika "Select All / Deselect All":** Event listener `change` ditambahkan pada `selectAllCoursesCheckbox`. Ketika diaktifkan, listener ini akan secara otomatis mengubah status `checked` dari semua `courseCheckboxes` yang tidak dalam keadaan `disabled`.
    *   **Logika Tombol "Enroll Selected Courses" (`bulkEnrollButton`):**
        *   Event listener `click` ditambahkan pada `bulkEnrollButton`.
        *   **Pencegahan Default:** `event.preventDefault()` dipanggil untuk menghentikan perilaku submit form tradisional.
        *   **Pengumpulan Data:** Skrip mengidentifikasi semua checkbox dengan `class="course-checkbox"` yang `checked` dan tidak `disabled`, lalu mengumpulkan `value` (yang merupakan `course_id`) dari checkbox-checkbox tersebut ke dalam array `selectedCourseIds`.
        *   **Validasi Sisi Klien:** Dilakukan pemeriksaan apakah `selectedCourseIds` kosong. Jika ya, notifikasi error akan ditampilkan, dan proses dihentikan.
        *   **Indikator Loading pada Antarmuka:**
            *   Tombol `bulkEnrollButton` dinonaktifkan (`disabled = true`) dan teksnya diubah menjadi "Enrolling...".
            *   Kelas CSS Tailwind (`bg-gray-500`, `cursor-not-allowed`) ditambahkan untuk memberikan visualisasi status loading, sementara kelas styling normal dihapus.
            *   Semua checkbox yang dipilih juga dinonaktifkan (`checkbox.disabled = true`) untuk mencegah perubahan selama proses.
        *   **Permintaan API Asinkron (`fetch`):**
            *   Menggunakan `fetch` API untuk mengirim request `POST` ke endpoint `/api/students/${studentId}/enrollments`.
            *   `headers` mencakup `Content-Type`, `X-CSRF-TOKEN` (diambil dari `window.CSRF_TOKEN`), dan `Accept`.
            *   `body` berisi `JSON.stringify({ course_ids: selectedCourseIds })`.
        *   **Penanganan Respons API:**
            *   **Respons Sukses (HTTP 2xx):**
                *   Notifikasi sukses ditampilkan menggunakan `showNotification`.
                *   Untuk setiap `course_id` yang berhasil didaftarkan, skrip akan mencari baris tabel yang sesuai (`#course-row-${courseId}`).
                *   Checkbox di baris tersebut akan dihapus, dan `innerHTML` dari `status-cell` akan diperbarui untuk menampilkan badge "Enrolled" berwarna hijau.
                *   Checkbox "Select All" diatur ulang menjadi `false`.
            *   **Respons Error (HTTP non-2xx):**
                *   Pesan error dari respons API (jika ada) atau pesan generik akan ditampilkan melalui `showNotification`.
                *   Tombol `bulkEnrollButton` diaktifkan kembali, dan teks serta styling-nya dikembalikan ke kondisi semula.
                *   Checkbox yang sebelumnya dipilih dan mengalami kegagalan pendaftaran akan diaktifkan kembali dan tidak dicentang.
        *   **Blok `finally`:** Memastikan bahwa tombol `bulkEnrollButton` selalu diaktifkan kembali dan styling-nya dikembalikan ke kondisi awal, terlepas dari apakah request berhasil atau gagal.

### 3. Perubahan pada `resources/views/layouts/app.blade.php`

File ini adalah layout utama aplikasi yang digunakan oleh sebagian besar halaman.

*   **Sebelumnya:**
    *   Directive `@vite` di bagian `<head>` tidak menyertakan `resources/js/enrollment-ajax.js`.
    *   Tidak ada `div` notifikasi global yang terdefinisi di luar `div min-h-screen`.

*   **Setelah Modifikasi:**
    *   **Inklusi Skrip Vite:** Directive `@vite` di bagian `<head>` kini menyertakan `resources/js/enrollment-ajax.js` dalam daftar aset yang akan di-compile dan dimuat, memastikan skrip ini tersedia di seluruh aplikasi.
    *   **Kontainer Notifikasi Global:** Sebuah `div` dengan `id="enrollment-notifications"` dan styling `fixed bottom-4 right-4 z-50 space-y-2` telah ditambahkan di dalam `<body>` (di luar `div min-h-screen`). Kontainer ini berfungsi sebagai area standar untuk menampilkan notifikasi dinamis dari `enrollment-ajax.js` atau skrip lainnya.

### 4. Konfirmasi File Backend (Tidak Ada Perubahan)

*   **`app/Http/Controllers/Api/EnrollmentController.php`:**
    *   Setelah deep scan, dikonfirmasi bahwa tidak ada perubahan yang diperlukan pada controller ini. Metode `enrollCourseToStudent` sudah dirancang untuk menerima array `course_ids` dan mengaitkannya dengan `Student` yang terautentikasi, sehingga dapat langsung digunakan oleh fungsionalitas *bulk enrollment* yang baru.
*   **`routes/api.php`:**
    *   Setelah deep scan, dikonfirmasi bahwa tidak ada perubahan yang diperlukan pada definisi rute API. Rute `Route::post('/students/{student}/enrollments', [EnrollmentController::class, 'enrollCourseToStudent']);` sudah ada dan sesuai dengan kebutuhan untuk menerima request pendaftaran massal.

### Dampak Terhadap "Definition of Done" (DoD)

Pembaruan ini secara langsung dan signifikan berkontribusi pada pemenuhan salah satu poin kunci dalam "Definition of Done" proyek, yaitu:

*   **"Semua interaksi berjalan tanpa refresh halaman (JS DOM based)."**
    *   Dengan implementasi `fetch` API untuk komunikasi asinkron dan manipulasi DOM yang ekstensif untuk pembaruan antarmuka, proses pendaftaran mata kuliah massal kini sepenuhnya berjalan di sisi klien tanpa memicu pemuatan ulang halaman. Ini secara drastis meningkatkan responsivitas sistem dan memberikan pengalaman pengguna yang lebih modern dan efisien, sejalan dengan tujuan utama proyek.

Pembaruan ini merupakan langkah maju yang penting dalam meningkatkan kualitas interaksi pengguna di SiAkad, menjadikan proses pendaftaran mata kuliah lebih cepat, intuitif, dan menyenangkan.

### Dokumentasi Screenshot Lengkap

Berikut adalah tangkapan layar yang mendokumentasikan berbagai fitur dan alur kerja dalam sistem SiAkad:

#### Dashboard Admin
Tampilan utama dashboard untuk administrator.
![Dashboard Admin](docs/img/admin_dashboard.png)

#### Manajemen Mahasiswa
Halaman daftar mahasiswa yang dapat dikelola oleh admin.
![Daftar Mahasiswa Admin](docs/img/admin_students.png)

Formulir untuk menambahkan mahasiswa baru.
![Tambah Mahasiswa Admin](docs/img/admin_students_add.png)

Konfirmasi setelah berhasil menambahkan mahasiswa.
![Tambah Mahasiswa Sukses Admin](docs/img/admin_students_add_success.png)

Formulir untuk mengedit data mahasiswa.
![Edit Mahasiswa Admin](docs/img/admin_students_edit.png)

Konfirmasi sebelum menyimpan perubahan data mahasiswa.
![Konfirmasi Edit Mahasiswa Admin](docs/img/admin_students_edit_confirmation.png)

Pesan sukses setelah mengedit data mahasiswa.
![Edit Mahasiswa Sukses Admin](docs/img/admin_students_edit_success.png)

Konfirmasi sebelum menghapus data mahasiswa.
![Hapus Mahasiswa Konfirmasi Admin](docs/img/admin_students_delete_confirmation.png)

Pesan sukses setelah menghapus data mahasiswa.
![Hapus Mahasiswa Sukses Admin](docs/img/admin_students_delete_success.png)

Halaman detail informasi mahasiswa.
![Tampilan Detail Mahasiswa Admin](docs/img/admin_students_show.png)

Tampilan manajemen pendaftaran mata kuliah untuk mahasiswa tertentu.
![Enrollment Mahasiswa Admin](docs/img/admin_students_enrollment.png)

Contoh pesan validasi saat menambahkan mahasiswa (kasus 1).
![Validasi Tambah Mahasiswa 1 Admin](docs/img/admin_student_add_validation1.png)

Contoh pesan validasi saat menambahkan mahasiswa (kasus 2).
![Validasi Tambah Mahasiswa 2 Admin](docs/img/admin_student_add_validation2.png)

#### Manajemen Mata Kuliah
Halaman daftar mata kuliah yang dapat dikelola oleh admin.
![Daftar Mata Kuliah Admin](docs/img/admin_courses.png)

Formulir untuk menambahkan mata kuliah baru.
![Tambah Mata Kuliah Admin](docs/img/admin_courses_add.png)

Konfirmasi setelah berhasil menambahkan mata kuliah.
![Mata Kuliah Sukses Admin](docs/img/admin_courses_success.png)

Formulir untuk mengedit data mata kuliah.
![Edit Mata Kuliah Admin](docs/img/admin_courses_edit.png)

Konfirmasi sebelum menyimpan perubahan data mata kuliah.
![Konfirmasi Edit Mata Kuliah Admin](docs/img/admin_courses_edit_confirmation.png)

Pesan sukses setelah mengedit data mata kuliah.
![Edit Mata Kuliah Sukses Admin](docs/img/admin_courses_edit_success.png)

Halaman detail informasi mata kuliah.
![Tampilan Detail Mata Kuliah Admin](docs/img/admin_courses_show.png)

Tampilan hasil pencarian mata kuliah.
![Pencarian Mata Kuliah Admin](docs/img/admin_courses_search.png)

Konfirmasi sebelum menghapus data mata kuliah.
![Hapus Mata Kuliah Konfirmasi Admin](docs/img/admin_courses_delete_confirm.png)

Pesan sukses setelah menghapus data mata kuliah.
![Hapus Mata Kuliah Sukses Admin](docs/img/admin_courses_delete_success.png)

Tampilan untuk mengelola mahasiswa yang terdaftar pada mata kuliah tertentu.
![Edit Mahasiswa di Mata Kuliah Admin](docs/img/admin_courses_edit_students.png)

#### Alur Mahasiswa
Halaman daftar mata kuliah yang tersedia untuk pendaftaran oleh mahasiswa.
![Daftar Enrollment Mahasiswa](docs/img/students_enroll_list.png)

Pesan sukses setelah mahasiswa berhasil mendaftar mata kuliah.
![Enrollment Mahasiswa Sukses](docs/img/students_add_enrollment_success.png)

Tampilan setelah mahasiswa berhasil logout.
![Logout Mahasiswa](docs/img/students_logout.png)

Tampilan konfirmasi logout untuk mahasiswa.
![Konfirmasi Logout Mahasiswa](docs/img/admin_logout.png)

#### Logout Admin

## 🛠️ Teknologi yang Digunakan

-   **Backend**: Laravel 12
-   **Frontend**: Blade, Tailwind CSS, Alpine.js
-   **Build Tool**: Vite
-   **Database**: PostgreSQL (atau database lain yang didukung Laravel)

## 🚀 Instalasi & Setup

Tertarik untuk menjalankan SiAkad di mesin lokal Anda? Ikuti langkah-langkah mudah berikut:

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/riefproject/25IF2116-WebApp-SiAkad
    cd 25IF2116-WebApp-SiAkad
    ```

2.  **Instalasi Dependensi**
    Pastikan Anda memiliki Composer dan Node.js terinstal.

    ```bash
    composer install
    npm install
    ```

3.  **Konfigurasi Lingkungan**
    Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database Anda.

    ```bash
    cp .env.example .env
    ```

    Setelah itu, buka file `.env` dan atur koneksi database Anda:
    ```
    DB_CONNECTION=postgres
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=sismik
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Migrasi & Seeding Database**
    Jalankan migrasi untuk membuat tabel database dan seeder untuk mengisi data awal (termasuk akun admin).

    ```bash
    php artisan migrate --seed
    ```

6.  **Jalankan Server**
    Buka dua terminal. Di terminal pertama, jalankan server Vite untuk kompilasi aset frontend. Di terminal kedua, jalankan server Laravel.

    ```bash
    # Terminal 1
    npm run dev

    # Terminal 2
    php artisan serve
    ```

    Voila! 🎉 Aplikasi SiAkad sekarang berjalan di `http://localhost:8000`.

## 👨‍💻 Penggunaan

Setelah instalasi selesai, Anda dapat login menggunakan akun admin default:

-   **Email**: `admin@example.com`
-   **Password**: `password`

Anda juga dapat mendaftarkan akun mahasiswa baru melalui halaman registrasi.

## 🤝 Berkontribusi

Kami sangat terbuka untuk kontribusi! Jika Anda memiliki ide untuk fitur baru, perbaikan bug, atau peningkatan lainnya, jangan ragu untuk:

1.  Fork repositori ini.
2.  Buat branch fitur baru (`git checkout -b fitur/nama-fitur-keren`).
3.  Commit perubahan Anda (`git commit -m 'Menambahkan fitur keren'`).
4.  Push ke branch (`git push origin fitur/nama-fitur-keren`).
5.  Buka Pull Request.

Setiap kontribusi, sekecil apapun, sangat kami hargai!

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE.md).

---

Terima kasih telah mengunjungi SiAkad! Semoga harimu menyenangkan. 😊