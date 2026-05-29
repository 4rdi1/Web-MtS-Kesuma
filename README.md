# Website PPDB Online MTs Kesuma Sumbersari

Versi final ini sudah sesuai permintaan:
- Tampilan website dan admin modern.
- Kartu pendaftaran menarik tanpa QR.
- Dashboard admin interaktif.
- CRUD pendaftar.
- CRUD prestasi.
- CRUD landing page.
- Pesan kontak.
- Export pendaftar ke Excel, Word, dan PDF.
- Admin bisa mengubah jadwal PPDB langsung dari dashboard.
- Menu Jadwal PPDB tersedia di sidebar admin.
- Jadwal PPDB tidak memakai tabel database baru, tetapi disimpan di file `config/ppdb_jadwal.php`.

## Penting
Database TIDAK diubah dari versi sebelumnya.
Tidak perlu import SQL tambahan untuk fitur jadwal PPDB.

## Login Admin
Email: admin@mtskesuma.sch.id  
Password: admin123

## Cara menjalankan di XAMPP
1. Ekstrak folder project.
2. Pindahkan ke `C:\xampp\htdocs\`.
3. Jalankan Apache dan MySQL.
4. Import database awal jika belum pernah:
   `database/db_mts_kesuma.sql`
5. Buka:
   `http://localhost/nama_folder_project/`
6. Admin:
   `http://localhost/nama_folder_project/login.php`

## Jadwal PPDB
Bisa diubah melalui:
- Dashboard Admin, bagian "Pengaturan Jadwal PPDB"
- Menu admin "Jadwal PPDB"

Pengaturan disimpan di:
`config/ppdb_jadwal.php`
