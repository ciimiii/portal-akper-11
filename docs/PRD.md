# PRD Portal Akademi Keperawatan Banua Sehat

## 1. Latar belakang dan tujuan
Portal resmi sebagai pusat informasi akademik serta jadwal pelatihan dan sertifikasi keperawatan. Konten dikelola lewat admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, alumni, perawat, mitra
- Editor: mengelola berita, pengumuman, pelatihan
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan direktur, berita, pengumuman, pelatihan terdekat, testimoni), visi-misi, program studi, fasilitas, daftar, pencarian, dan detail berita, daftar dan detail pelatihan (pencarian, filter jenis dan status), footer tautan sistem informasi.

## 4. Fitur admin
Login, dashboard, CRUD hero slider, sambutan, visi-misi, berita, pengumuman, pelatihan, program studi, fasilitas, testimoni, tautan, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita, pengumuman, pelatihan.

## 6. Data
users, posts (type: berita/pengumuman), pages, study_programs, facilities, hero_slides, testimonials, site_links, trainings

trainings: title, slug (unik), type (pelatihan/sertifikasi), description, organizer, location, start_date, end_date, registration_deadline, quota, fee, certificate_name, contact, image_path, is_published

## 7. Aturan modul pelatihan
- end_date tidak boleh sebelum start_date
- registration_deadline tidak boleh setelah start_date
- quota minimal 1, fee minimal 0
- Status dihitung dari tanggal: akan datang, berlangsung, selesai
- Hanya data is_published yang tampil di publik

## 8. Non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik, gambar maksimal 2 MB.

## 9. Di luar lingkup
Pendaftaran pelatihan online, pembayaran, PMB online, SIAKAD.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Pelatihan draf tidak tampil di publik
- Filter jenis dan status pelatihan menghasilkan data yang sesuai
- Editor ditolak (403) di manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px
