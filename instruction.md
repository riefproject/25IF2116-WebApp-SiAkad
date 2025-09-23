# Refactor SiAkad (Sistem Akademik)
## Tujuan tugas
- Menerapkan DOM Manipulation & Event Handling dalam studi kasus sistem akademik sederhana.
- Melakukan validasi input, konfirmasi aksi, dan update UI secara dinamis.

## 📝 Materi dan Langkah Pengerjaan
1. Scope, Array, Object
- Buat array of objects untuk menyimpan data mahasiswa & courses.
2. DOM Selector & Manipulation
- Gunakan getElementById / querySelector untuk akses elemen.
- Tambahkan elemen baru dengan createElement.
3. Event Handling
- Gunakan addEventListener untuk aksi klik & submit.
- Buat validasi form (jika field kosong → pesan error).
- Tampilkan daftar mata kuliah dalam form. Mahasiswa bisa memilih lebih dari satu course dengan checklist. Di bawah daftar, tampilkan total jumlah SKS dari course yang dipilih. Saat tombol Submit ditekan, course yang tercentang harus tersimpan
4. Common Use Cases
- Menu aktif: ubah style ketika dipilih. (Aria)
- Form validation: pesan error + border merah.
- Delete confirmation: tampilkan dialog yang memuat pesan/informasi mata kuliah dan SKS sebelum data dihapus.
5. Sync vs Async
- Perlihatkan contoh setTimeout (async).
- Siapkan untuk materi REST API di pertemuan berikutnya.
## ✅ Definition of Done (DoD)
Mission dianggap selesai jika:
- Sistem mendukung student enroll course dengan validasi (tidak bisa double enroll).
- Admin dapat create student & course dengan validasi input.
- UI memiliki:
    - Menu aktif saat dipilih.
    - Validasi form dengan error message & border merah.
    - Konfirmasi sebelum delete.

● Semua interaksi berjalan tanpa refresh halaman (JS DOM based).