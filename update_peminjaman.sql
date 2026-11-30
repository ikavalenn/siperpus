ALTER TABLE `peminjaman` MODIFY `status` ENUM('Pending', 'Dipinjam', 'Kembali', 'Ditolak') DEFAULT 'Pending';
ALTER TABLE `peminjaman` ADD `denda` INT DEFAULT 0;
