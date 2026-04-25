# TODO - Perbaikan Alur Sistem Kost

## Target Alur
Register/Login → Landing Page (Calon) → Ajukan Kamar → Admin Terima → Auto jadi Penghuni

## Checklist Alur (Selesai)

- [x] 1. Analisis file & identifikasi bug
- [x] 2. auth/register.php - Auto-login setelah daftar
- [x] 3. auth/daftar.php - Redirect ke register.php
- [x] 4. auth/proses_daftar.php - Redirect ke register.php
- [x] 5. auth/logout.php - Perbaiki redirect path
- [x] 6. calon/ajukan.php - Rewrite: session-based, pakai akun_id, cek duplikat
- [x] 7. calon/lihat_kamar.php - Fix HTML, add session check
- [x] 8. components/navbar.php - Tambah menu untuk role calon
- [x] 9. index.php - Tambah section status pengajuan untuk calon
- [x] 10. admin/pengajuan.php - Safety check jika akun_id kosong + perbaiki query interpolation
- [x] 11. Final testing - verifikasi alur end-to-end

## Checklist Tema Modern Kontras (Sedang Dikerjakan)

- [ ] 1. components/head.php - Update CSS tema gelap modern kontras
- [ ] 2. index.php - Update landing page dengan tema baru
- [ ] 3. auth/login.php - Update halaman login
- [ ] 4. auth/register.php - Update halaman register
- [ ] 5. user/dashboard_user.php - Update dashboard penghuni
- [ ] 6. admin/dashboard_admin.php - Update dashboard admin
- [ ] 7. admin/admin-modern.css - Update tema admin
- [ ] 8. admin/kamar.php - Update kelola kamar
- [ ] 9. admin/laporan.php - Update laporan
- [ ] 10. admin/pengajuan.php - Update pengajuan
- [ ] 11. components/navbar.php & footer.php - Update navigasi

