ALTER TABLE `user` MODIFY `role` ENUM('admin', 'siswa', 'kepsek') DEFAULT 'siswa';
INSERT INTO `user` (`username`, `password`, `role`, `nama_lengkap`, `foto_profil`) VALUES ('kepala', 'kepala123', 'kepsek', 'Kepala Sekolah', 'default.jpg');
