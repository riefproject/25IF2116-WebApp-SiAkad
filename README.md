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