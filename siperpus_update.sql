-- ============================================================
-- SIPERPUS - Update: Tambah kolom detail buku
-- Jalankan SQL ini di phpMyAdmin untuk menambahkan
-- kolom sinopsis, tahun_terbit, dan isbn ke tabel buku
-- ============================================================

ALTER TABLE `buku`
  ADD COLUMN `sinopsis` TEXT DEFAULT NULL AFTER `penerbit`,
  ADD COLUMN `tahun_terbit` YEAR DEFAULT NULL AFTER `sinopsis`,
  ADD COLUMN `isbn` VARCHAR(20) DEFAULT NULL AFTER `tahun_terbit`;
