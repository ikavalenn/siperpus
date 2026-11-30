-- ============================================================
-- SIPERPUS - Sistem Informasi Perpustakaan
-- Database: siperpus
-- ============================================================

-- CREATE DATABASE IF NOT EXISTS `siperpus` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
-- USE `siperpus`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `transaksi`;
DROP TABLE IF EXISTS `peminjaman`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `buku`;
DROP TABLE IF EXISTS `rak`;
DROP TABLE IF EXISTS `user`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL AUTO_INCREMENT,
  `id_rak` int(11) DEFAULT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `genre` varchar(50) DEFAULT 'Lainnya',
  `penerbit` varchar(100) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `status_buku` enum('Tersedia','Dipinjam') DEFAULT 'Tersedia',
  PRIMARY KEY (`id_buku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `id_rak`, `judul_buku`, `penulis`, `genre`, `penerbit`, `stok`, `status_buku`) VALUES
(4, 5, 'Percepatan Rezeki Dalam 40 Hari Dengan Otak Kanan', 'Ippho Santoso', 'Islami', NULL, 1, 'Tersedia'),
(7, 5, 'Almost Broken', 'Inesia Pratiwi', 'Romance', NULL, 1, 'Tersedia'),
(8, 4, 'Menjawab Dakwah Kaum Salafi', 'Prof. Dr. Ali Jum\'ah', 'Lainnya', NULL, 1, 'Tersedia'),
(9, 4, 'Kerja Itu Ibadah', 'Syamril', 'Lainnya', NULL, 1, 'Tersedia'),
(11, 5, 'Kawat Gigi ', 'Vied D Utami', 'Lainnya', NULL, 1, 'Tersedia'),
(12, 5, 'Cinta Tanpa Akhir', 'Oh Soo Yeon', 'Romance', NULL, 1, 'Tersedia'),
(13, 5, 'Salah Asuhan ', 'Abdoel Moeis', 'Romance', NULL, 1, 'Tersedia'),
(14, 5, 'Ken Aron Ken Dedes', 'Wawan Susetya', 'Sejarah', NULL, 1, 'Tersedia'),
(15, 5, 'Misteri Wajah Monalisa ', 'Tara Zagita', 'Romance', NULL, 1, 'Tersedia'),
(16, 5, 'The Crus', 'Sandra Brown', 'Romance', NULL, 1, 'Tersedia'),
(17, 4, 'Buku Pintar Para NU', 'Ir. KH. Salahuddin Wahid', 'Lainnya', NULL, 1, 'Tersedia'),
(18, 5, 'Pergilah Kemana Hati Membawamu', 'Susana Tamaro', 'Romance', NULL, 1, 'Tersedia'),
(19, 5, 'Diriku Bagaimana Kabarmu', 'Muhammad Lili Nur Aulia', 'Romance', NULL, 1, 'Tersedia'),
(20, 5, 'Ummi Izinkan Aku Menangis', 'Imam Abu Hanifah Rahimullah', 'Islami', NULL, 1, 'Tersedia'),
(21, 5, 'Dalam Derai Hujan', 'Sandra Brown', 'Romance', NULL, 1, 'Tersedia'),
(22, 5, 'Aku Akan Menggeser Gunung', 'Rahmi Khalida', 'Lainnya', NULL, 1, 'Tersedia'),
(25, 5, 'Perlawanan Terakhir Diponegoro', 'Abdul Rohim', 'Sejarah', NULL, 1, 'Tersedia'),
(26, 8, 'Sistem Ekonomi Indonesia ', 'Drs. Subandi., M., M', 'Lainnya', NULL, 1, 'Tersedia'),
(27, 4, 'Metode Mumtaz', 'Dr. Alamin., M.Ag', 'Lainnya', NULL, 1, 'Tersedia'),
(29, 5, 'Mentari Esok Pagi', 'Arum Kartika', 'Lainnya', NULL, 1, 'Tersedia'),
(30, 4, 'Usia Ideal Untuk Kawin', 'H. Andi Syamsu Alam', 'Lainnya', NULL, 1, 'Tersedia'),
(31, 4, 'Bila Hati Rindu Menikah', 'Mas Udik Abdullah', 'Lainnya', NULL, 1, 'Tersedia'),
(32, 4, 'Rahasia Rumah Tangga Bahagia', 'I\'timad Abdul Hamid', 'Lainnya', NULL, 1, 'Tersedia'),
(33, 6, 'Sekolah Yang Menumbuhkan', 'Muhammad Dhofier', 'Lainnya', NULL, 1, 'Tersedia'),
(34, 4, 'Ibnu Sina', 'Ahmad Ridho SU', 'Lainnya', NULL, 1, 'Tersedia'),
(35, 8, 'Mereka Bicara Tentang ICMI', 'Dr. Yusril Izha Mahendra', 'Lainnya', NULL, 1, 'Tersedia'),
(36, 7, 'Siaga TKA', 'Miftahudin ', 'Lainnya', NULL, 1, 'Tersedia'),
(37, 4, 'Sejarah Kebudayaan islam', 'H. Syarifuddin Juhri., S.Ag', 'Lainnya', NULL, 1, 'Tersedia'),
(38, 5, 'The Summons ', 'John Grisham', 'Romance', NULL, 1, 'Tersedia'),
(39, 4, 'Top Ten Amal', 'Anwar Anshary', 'Lainnya', NULL, 1, 'Tersedia'),
(40, 5, 'Hari-Hari Senin Sial', 'Kristin Gabriel', 'Romance', NULL, 1, 'Tersedia'),
(41, 5, 'Kasih Bulan Desember', 'Suzzane Brockman', 'Romance', NULL, 1, 'Tersedia'),
(42, 5, 'Rencana Paling Sempurna', 'Sydney Sheldon', 'Romance', NULL, 1, 'Tersedia'),
(43, 7, 'Kamus Arab-Indonesia Indonesia-Arab', 'Muhammad Rizka Sabilla', 'Lainnya', NULL, 1, 'Tersedia'),
(44, 5, 'On Leaving Charlestan', 'Alexandra Ripley', 'Romance', NULL, 1, 'Tersedia'),
(46, 5, 'On The Street Where you Live', 'Marry Higgins Clark', 'Lainnya', NULL, 1, 'Tersedia'),
(47, 5, 'Menebar Damai Di Bumi Darat', 'Imam Shamsi  Ali', 'Islami', NULL, 1, 'Tersedia'),
(49, 7, 'Rumus Rumus Fisika Kimia', 'Effendi Hakim., S.Pd', 'Lainnya', NULL, 1, 'Tersedia'),
(51, 7, 'Kamus Sejarah Lengkap', 'Drs. Aditya Wijaya', 'Lainnya', NULL, 1, 'Tersedia'),
(52, 7, 'Kamus Sejarah Lengkap', 'Sam S Wartib', 'Lainnya', NULL, 1, 'Tersedia'),
(53, 7, 'Kamus Sejarah Lengkap', 'Andre Wicaksono', 'Lainnya', NULL, 1, 'Tersedia'),
(55, 6, 'Pemeliharaan Ikan Bandeng', 'M. Ghufran', 'Lainnya', NULL, 1, 'Tersedia'),
(56, 5, 'Kiat Jitu Bahagia Bermutu', 'Muniasari., SE', 'Lainnya', NULL, 1, 'Tersedia'),
(57, 5, 'Salah Pilih ', 'N. St Iskandar', 'Romance', NULL, 1, 'Tersedia'),
(58, 5, 'Kamu Bisa Jadi Ilmuan', 'Sutrio Hadi', 'Lainnya', NULL, 1, 'Tersedia'),
(59, 5, 'Sabuk Kiai ', 'Dandang A Dahlan', 'Lainnya', NULL, 1, 'Tersedia'),
(60, 5, 'Jangan Lukai Hati Ibumu', 'S. Tabrani', 'Romance', NULL, 1, 'Tersedia'),
(61, 4, 'Dibahwah Lindungan Ka\'Bah', 'Hamka', 'Lainnya', NULL, 1, 'Tersedia'),
(62, 4, 'Shalat Wudhu Dan Berhadas', 'Ahmad Harjani', 'Lainnya', NULL, 1, 'Tersedia'),
(63, 5, 'Supernova Akar', 'Dee Lestari', 'Romance', NULL, 1, 'Tersedia'),
(64, 5, 'Moga Bunda Disayang ALLAH', 'Tere Liye', 'Islami', NULL, 1, 'Tersedia'),
(65, 5, 'SALMA', 'Fadia Fakir', 'Romance', NULL, 1, 'Tersedia'),
(66, 7, 'Kamus Arab Indonesia', 'Prof. Dr. H. Mahmud Yunus', 'Lainnya', NULL, 1, 'Tersedia'),
(67, 5, 'Three Women Looking For love', 'Netti Virgiantini', 'Romance', NULL, 1, 'Tersedia'),
(68, 5, 'Tutur Hati', 'Halimah Alaydrus', 'Lainnya', NULL, 1, 'Tersedia'),
(69, 7, 'To The Point Tuntaskan Ssoal Kimia SMP Gak Pake Lama', 'Lina Kurniawati., S.Si', 'Lainnya', NULL, 1, 'Tersedia'),
(70, 8, 'Pengantar Sejarah Indonesia Baru= 1500-1900 Dari Emporium Sampai Imperium', 'Sartono Kartodirjo', 'Lainnya', NULL, 1, 'Tersedia'),
(71, 5, 'Aku Belajar Berkata Baik', 'Ayyashiyahya Abinaya', 'Lainnya', NULL, 1, 'Tersedia'),
(72, 5, 'Come (Connected Meaningfull Excelent)', 'Wahifuddin Sakam, S.E., M.B.A', 'Lainnya', NULL, 1, 'Tersedia'),
(73, 5, 'Hanya 5 Menit Anda Tau Potensi Rezeki Anda', 'Ippho \"Right\" Santosa', 'Lainnya', NULL, 1, 'Tersedia'),
(74, 6, 'Ekonomi Pembangunan', 'Drs. Subandi, M.M', 'Lainnya', NULL, 1, 'Tersedia'),
(76, 6, 'Menjadi Guru Inspiratif  Mengenai Bibit Bangsa', 'A. Fuadi, dkk', 'Lainnya', NULL, 1, 'Tersedia'),
(77, 7, 'Kamus Arab Indonesia (Istilah Hubungan Internasional)', 'Ibnu Burdah', 'Lainnya', NULL, 1, 'Tersedia'),
(78, 7, 'Kamus Lengkap Biologi', 'Tim Pustaka Gama', 'Lainnya', NULL, 1, 'Tersedia'),
(79, 5, 'Azab Dan Sengsara ', 'Merari Siregar', 'Romance', NULL, 1, 'Tersedia'),
(80, 4, 'Jangan Pernah Menyerah Sebab Allah Bersama Kita', 'Aldilla Dharma', 'Lainnya', NULL, 1, 'Tersedia'),
(81, 4, 'Haji Sasak (Sebuah Potret Dialektika haji dan kebudayaan Lokal', 'Lalu Muhammad Ariandi', 'Lainnya', NULL, 1, 'Tersedia'),
(82, 7, 'Kamus Arab ', 'Apollo lestari', 'Lainnya', NULL, 1, 'Tersedia'),
(84, 7, 'Kamus Lengkap 1 Miliard', 'Desy Anwar', 'Lainnya', NULL, 1, 'Tersedia'),
(85, 8, 'Siapa Menghianati Pak Harto?', 'A. Makmur Makka', 'Lainnya', NULL, 1, 'Tersedia'),
(86, 5, 'Jalan Masih Panjang', 'Djawasti Hasugian', 'Lainnya', NULL, 1, 'Tersedia'),
(87, 5, 'Sammy Hill\'s Dunia Sammy', 'Kristin Gone', 'Romance', NULL, 1, 'Tersedia'),
(88, 5, 'Guruku Sababatku', 'Ryan Angga Pratama', 'Romance', NULL, 1, 'Tersedia'),
(90, 6, 'The 10 Minute Coach Mewujudkan Citrra Baru Diri Anda', 'Fionna Harrold', 'Lainnya', NULL, 1, 'Tersedia'),
(91, 7, 'Intosari Rumus Matematika', 'Mohammad Jauhar., S.Pd', 'Lainnya', NULL, 1, 'Tersedia'),
(92, 7, 'Kamus Lengkap 700 Miliar', 'Drs. P. Handoka', 'Lainnya', NULL, 1, 'Tersedia'),
(93, 7, 'Aneka Berhitung Cepat', 'Drs. Hendra, Bc', 'Lainnya', NULL, 1, 'Tersedia'),
(94, 6, 'Budidaya Jamur', 'Yuliadi Sukardi', 'Lainnya', NULL, 1, 'Tersedia'),
(95, 9, 'Menyusun Program Aplikasi Dengan Microsoft Visual FoxPro', 'Dadang Sudrajat', 'Lainnya', NULL, 1, 'Tersedia'),
(97, 6, 'Pahlawan Muda ', 'Lestari', 'Lainnya', NULL, 1, 'Tersedia'),
(98, 6, 'Membuat Gula Semut', 'Suwardo', 'Lainnya', NULL, 1, 'Tersedia'),
(99, 6, 'Bawang Merah Bawang Putih', 'MB. Rahimsyah. AR', 'Lainnya', NULL, 1, 'Tersedia'),
(100, 6, 'Semenit Menyelesaikan Rubik', 'Wira Ananta Rudhiro', 'Lainnya', NULL, 1, 'Tersedia'),
(101, 4, 'Kunci Ibadah ', 'S.A. Zainal Abidin', 'Lainnya', NULL, 1, 'Tersedia'),
(103, 5, 'Reach Your Dreams (Yakinlah Bahwa ALLAH Itu ada)', 'Wirda Mansur', 'Islami', NULL, 1, 'Tersedia'),
(104, 5, 'Be Calm Be Strong Be Grateful (Karena ALLAH Selalu Tau Apa Yang Terbaik Untuk Kita)', 'Wirda Mansur', 'Islami', NULL, 1, 'Tersedia'),
(105, 5, 'La Tahzan For Hijabers', 'Humaira El Rahmi', 'Islami', NULL, 1, 'Tersedia'),
(106, 5, 'Solusi Galau Dengan Keluarga', 'Ave Ry', 'Islami', NULL, 1, 'Tersedia'),
(107, 4, 'Kunci Ibadah ', 'Ust. Abdurrahim', 'Lainnya', NULL, 1, 'Tersedia'),
(108, 6, 'Temukan Fakta Penting Luar Angkasa', 'Sue Becklake', 'Lainnya', NULL, 1, 'Tersedia'),
(109, 5, 'Krat-Krat Mencari Keadilan', 'Iwan Soekri Munat', 'Lainnya', NULL, 1, 'Tersedia'),
(110, 5, 'Membuat Gula Semut', 'Suwardono', 'Lainnya', NULL, 1, 'Tersedia'),
(111, 5, 'Belajar Kepada Orang Yang Pantang Menyerah', 'A. Ruhimat', 'Lainnya', NULL, 1, 'Tersedia'),
(112, 5, 'Membuat Boneka Kayu', 'Tina Dan Dini', 'Lainnya', NULL, 1, 'Tersedia'),
(113, 5, 'Imaji Terindah ', 'Sita Karina ', 'Romance', NULL, 1, 'Tersedia'),
(115, 5, 'Azzamine', 'Sophie Aulia ', 'Romance', NULL, 1, 'Tersedia'),
(118, 5, 'Conversations on Love ', 'Natasha Lunn', 'Romance', NULL, 1, 'Tersedia'),
(119, 10, 'The Book of Imaginary Beliefs', 'Lala Bohang', 'Lainnya', NULL, 1, 'Tersedia'),
(120, 8, 'Pasukan Berseragam Putih', 'H. Muhammad Yusuf bin Abdurrahman', 'Lainnya', NULL, 1, 'Tersedia'),
(121, 10, 'Belajar Deket Sama ALLAH', '#HambaAllah', 'Lainnya', NULL, 1, 'Tersedia'),
(122, 5, 'Dompet Ayah Sepatu Ibu ', 'JS. Khairen', 'Motivasi', NULL, 1, 'Tersedia'),
(123, 5, 'Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 'Motivasi', NULL, 1, 'Tersedia'),
(124, 5, 'La Tahzan For True Love Muslimah', 'Elfaira Shaifiyah', 'Motivasi', NULL, 1, 'Tersedia'),
(125, 5, 'Lovediction ', 'Naluri Bella Wati, Harninda Syahfitri, dkk', 'Motivasi', NULL, 1, 'Tersedia'),
(126, 5, 'Dikta & Hukum', 'Dhia\'an Farah', 'Romance', NULL, 1, 'Tersedia'),
(127, 5, '7 Prajurit Bapak', 'Wulan Nuramalia', 'Fiksi', NULL, 1, 'Tersedia'),
(128, 5, 'Ibuku (Tidak) Gila', 'Anggie D. Widowati', 'Fiksi', NULL, 1, 'Tersedia'),
(129, 5, 'Zizi: Seleksi Alam ', 'Lusiwulan', 'Fiksi', NULL, 1, 'Tersedia'),
(130, 5, 'SELFIE Potret 2 Sahabat dan Cerita-cerita Ngawur Lainnya', 'Andari Karina Anom & Tjut Riana Adhani', 'Fiksi', NULL, 1, 'Tersedia'),
(131, 5, 'Kisah-kisah Paling Horor di Karnaval #2', 'Naiva Urfi dkk', 'Thriller', NULL, 1, 'Tersedia'),
(132, 5, 'Setelah Kamu Pergi', 'Dwitasari', 'Fiksi', NULL, 1, 'Tersedia'),
(133, 6, 'MommyciLicious: Catatan Dua Mama, Beda Cerita, Kaya Rasa', 'Mutiyarini & Rina Susanti', 'Lainnya', NULL, 1, 'Tersedia'),
(134, 4, 'MUHAMMAD ', 'Hesham Al-Auradi', 'Lainnya', NULL, 1, 'Tersedia'),
(135, 11, 'Kantongi Sang Gajah', 'Stave Kaplan', 'Lainnya', NULL, 1, 'Tersedia'),
(137, 11, 'Burung-burung Kecil', 'Kembangmanggis', 'Lainnya', NULL, 1, 'Tersedia'),
(138, 11, 'Si Anak Singkong', 'Khairul Tanjung', 'Lainnya', NULL, 1, 'Tersedia'),
(139, 11, 'Budiman Anak Yang Jujur', 'A. Setiawan', 'Lainnya', NULL, 1, 'Tersedia'),
(140, 11, 'The Wonderful Wizard Of Oz', 'L. Frank Baum', 'Lainnya', NULL, 1, 'Tersedia'),
(143, 7, 'New Student\'s Webster Directionary', 'Elvin Saputra', 'Lainnya', NULL, 1, 'Tersedia'),
(144, 10, 'Yuk Nulis Puisi', 'Tjahjono Widarmanto', 'Lainnya', NULL, 1, 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `rak`
--

CREATE TABLE `rak` (
  `id_rak` int(11) NOT NULL AUTO_INCREMENT,
  `nama_rak` varchar(100) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  PRIMARY KEY (`id_rak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rak`
--

INSERT INTO `rak` (`id_rak`, `nama_rak`, `lokasi`) VALUES
(4, 'Agama', 'RK-01'),
(5, 'Novel', 'RK-02'),
(6, 'Edukasi', 'RK-03'),
(7, 'Referensi', 'RK-05'),
(8, 'Sejarah', 'RK-06'),
(9, 'Teknologi', 'RK-07'),
(10, 'Sastra', 'RK-08'),
(11, 'Dongeng', 'RK-09');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') DEFAULT 'siswa',
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.jpg',
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`, `nama_lengkap`, `kelas`, `foto_profil`) VALUES
(1, 'siswa01', 'siswa123', 'siswa', 'Ika valen', 'XI Informatika', 'default.jpg'),
(2, 'admin', 'admin123', 'admin', 'Admin SIPERPUS', NULL, 'default.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_user` int(11) DEFAULT NULL,
  `id_pinjam` int(11) NOT NULL AUTO_INCREMENT,
  `nama_siswa` varchar(100) NOT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `id_buku` int(11) NOT NULL,
  `status` enum('Dipinjam','Kembali') DEFAULT 'Dipinjam',
  `tgl_pinjam` date DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `tgl_realisasi` date DEFAULT NULL,
  PRIMARY KEY (`id_pinjam`),
  KEY `id_buku` (`id_buku`),
  CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  PRIMARY KEY (`id_siswa`),
  UNIQUE KEY `nis` (`nis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL AUTO_INCREMENT,
  `id_buku` int(11) DEFAULT NULL,
  `id_siswa` int(11) DEFAULT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `tgl_dikembalikan` date DEFAULT NULL,
  `denda` int(11) DEFAULT 0,
  `status_transaksi` enum('Proses','Selesai') DEFAULT 'Proses',
  PRIMARY KEY (`id_transaksi`),
  KEY `id_buku` (`id_buku`),
  KEY `id_siswa` (`id_siswa`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_rak`) REFERENCES `rak` (`id_rak`) ON DELETE SET NULL ON UPDATE CASCADE;

COMMIT;
