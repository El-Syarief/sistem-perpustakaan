

CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  PRIMARY KEY (`id_anggota`),
  UNIQUE KEY `nim` (`nim`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('1','45454545','Aditiya Saputra','Sistem Informasi','putra@gmail.com','088290164576','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('2','12121212','Adinda diha','Teknik Komputer','diha@gmail.com','089898989898','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('3','87654321','Badong','Teknik Informatika','badong@gmail.com','010101010101','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('39','23123456','Budi','Teknologi Informasi','budi@gmail.com','08123456789','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('40','11111111','Aziz','Teknologi Informasi','aziz@kampus.ac.id','81111111111','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('41','22222222','Yudha','Sistem Informasi','yudha@kampus.ac.id','81222222222','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('42','33333333','Pahlawi','Teknik Informatika','pahlawi@kampus.ac.id','81233333333','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('43','44444444','Wijayanto','Rekayasa Perangkat Lunak','wijayanto@kampus.ac.id','81234444444','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('44','55555555','Juliana','Teknologi Informasi','juliana@kampus.ac.id','81234555555','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('45','23230006','Eka Prasetya','Teknologi Informasi','eka@kampus.ac.id','81234567806','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('46','23230007','Fajar Nugraha','Sistem Informasi','fajar@kampus.ac.id','81234567807','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('47','23230008','Gita Gutawa','Teknik Informatika','gita@kampus.ac.id','81234567808','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('48','23230009','Hendra Wijaya','Rekayasa Perangkat Lunak','hendra@kampus.ac.id','81234567809','Aktif');
INSERT INTO `anggota` (id_anggota`, `nim`, `nama`, `prodi`, `email`, `telepon`, `status`) VALUES ('49','23230010','Indah Permata','Teknologi Informasi','indah@kampus.ac.id','81234567810','Aktif');




CREATE TABLE `buku` (
  `id_buku` int NOT NULL AUTO_INCREMENT,
  `id_kategori` int NOT NULL,
  `isbn` varchar(30) DEFAULT NULL,
  `judul` varchar(200) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `stok` int DEFAULT '0',
  PRIMARY KEY (`id_buku`),
  UNIQUE KEY `isbn` (`isbn`),
  KEY `fk_buku_kategori` (`id_kategori`),
  CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_buku` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `buku` (id_buku`, `id_kategori`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`) VALUES ('1','1','9781111111111','Dasar Pemrograman','Abdul Kadir','Informatika','2022','16');
INSERT INTO `buku` (id_buku`, `id_kategori`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`) VALUES ('2','2','9782222222222','Sistem Basis Data','Rosa A.S','Informatika','2023','10');
INSERT INTO `buku` (id_buku`, `id_kategori`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`) VALUES ('3','3','9783333333333','Belajar PHP dan MySQL','Jubilee Enterprise','Elex Media','2021','19');
INSERT INTO `buku` (id_buku`, `id_kategori`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`) VALUES ('4','4','9784444444444','Jaringan Komputer','Andrew S. Tanenbaum','Pearson','2020','6');
INSERT INTO `buku` (id_buku`, `id_kategori`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`) VALUES ('11','4','11111111111111','Virtual Augmented','Saputra, S.Kom','UBSI','2019','10');
INSERT INTO `buku` (id_buku`, `id_kategori`, `isbn`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`) VALUES ('12','2','222222222222222','Network','Aziz','Gramedia','2019','21');




CREATE TABLE `detail_peminjaman` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int NOT NULL,
  `id_buku` int NOT NULL,
  `jumlah` int DEFAULT '1',
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_pinjam` (`id_peminjaman`),
  KEY `fk_detail_buku` (`id_buku`),
  CONSTRAINT `fk_detail_buku` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  CONSTRAINT `fk_detail_pinjam` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `detail_peminjaman` (id_detail`, `id_peminjaman`, `id_buku`, `jumlah`) VALUES ('2','2','12','1');
INSERT INTO `detail_peminjaman` (id_detail`, `id_peminjaman`, `id_buku`, `jumlah`) VALUES ('14','13','3','1');
INSERT INTO `detail_peminjaman` (id_detail`, `id_peminjaman`, `id_buku`, `jumlah`) VALUES ('15','14','3','1');




CREATE TABLE `dokumen` (
  `id_dokumen` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) DEFAULT NULL,
  `nama_file` varchar(200) DEFAULT NULL,
  `jenis_file` varchar(50) DEFAULT NULL,
  `lokasi_file` varchar(255) DEFAULT NULL,
  `versi` varchar(20) DEFAULT NULL,
  `tanggal_upload` date DEFAULT NULL,
  PRIMARY KEY (`id_dokumen`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `dokumen` (id_dokumen`, `judul`, `nama_file`, `jenis_file`, `lokasi_file`, `versi`, `tanggal_upload`) VALUES ('1','Panduan Perpustakaan','panduan.pdf','PDF','/dokumen/panduan.pdf','1.0','2026-07-01');
INSERT INTO `dokumen` (id_dokumen`, `judul`, `nama_file`, `jenis_file`, `lokasi_file`, `versi`, `tanggal_upload`) VALUES ('2','Daftar Buku','buku.xlsx','Excel','/dokumen/buku.xlsx','1.2','2026-07-05');
INSERT INTO `dokumen` (id_dokumen`, `judul`, `nama_file`, `jenis_file`, `lokasi_file`, `versi`, `tanggal_upload`) VALUES ('3','Peraturan Peminjaman','aturan.docx','Word','/dokumen/aturan.docx','2.0','2026-07-10');




CREATE TABLE `kategori_buku` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `kategori_buku` (id_kategori`, `nama_kategori`) VALUES ('1','Teknologi Informasi');
INSERT INTO `kategori_buku` (id_kategori`, `nama_kategori`) VALUES ('2','Basis Data');
INSERT INTO `kategori_buku` (id_kategori`, `nama_kategori`) VALUES ('3','Pemrograman');
INSERT INTO `kategori_buku` (id_kategori`, `nama_kategori`) VALUES ('4','Jaringan Komputer');
INSERT INTO `kategori_buku` (id_kategori`, `nama_kategori`) VALUES ('5','RPL');




CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL AUTO_INCREMENT,
  `id_anggota` int NOT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam',
  PRIMARY KEY (`id_peminjaman`),
  KEY `fk_pinjam_anggota` (`id_anggota`),
  CONSTRAINT `fk_pinjam_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `peminjaman` (id_peminjaman`, `id_anggota`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`) VALUES ('2','2','2026-07-02','2026-07-15','Dikembalikan');
INSERT INTO `peminjaman` (id_peminjaman`, `id_anggota`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`) VALUES ('13','40','2026-07-01','2026-07-31','Dikembalikan');
INSERT INTO `peminjaman` (id_peminjaman`, `id_anggota`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`) VALUES ('14','1','2026-07-28','2026-07-30','Dipinjam');




CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `denda` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id_pengembalian`),
  KEY `fk_pengembalian` (`id_peminjaman`),
  CONSTRAINT `fk_pengembalian` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `pengembalian` (id_pengembalian`, `id_peminjaman`, `tanggal_kembali`, `denda`) VALUES ('9','13','2026-07-27','0.00');
INSERT INTO `pengembalian` (id_pengembalian`, `id_peminjaman`, `tanggal_kembali`, `denda`) VALUES ('11','2','2026-07-27','60000.00');




CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Administrator','Petugas') NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (id_user`, `nama`, `email`, `password`, `role`) VALUES ('1','Administrator','admin@perpustakaan.com','admin123','Administrator');
INSERT INTO `users` (id_user`, `nama`, `email`, `password`, `role`) VALUES ('3','Aditiya Saputra','adit@gmail.com','adit123','Petugas');
INSERT INTO `users` (id_user`, `nama`, `email`, `password`, `role`) VALUES ('5','idris','idris@gmail.com','idris123','Petugas');


