-- Jalankan file ini pada database db_ppdb yang sudah kamu buat.
-- Tabel dibuat hanya jika belum ada; data yang sudah tersimpan tidak dihapus.

USE `db_ppdb`;

CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `nisn` VARCHAR(10) NOT NULL,
  `tempat_lahir` VARCHAR(50) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` VARCHAR(20) NOT NULL,
  `alamat` TEXT NOT NULL,
  `asal_sekolah` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `jurusan` VARCHAR(10) NOT NULL,
  `tanggal_daftar` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nisn` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
