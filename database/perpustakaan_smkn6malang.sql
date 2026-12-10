-- Database: perpustakaan_smkn6malang
-- Proyek Sistem Informasi GLAM - Perpustakaan SMK Negeri 6 Malang (Tugas Terstruktur 15)
-- Lembaga: SMK Negeri 6 Malang (NPSN 20533818), Jl. Ki Ageng Gribig No. 28,
-- Madyopuro, Kedungkandang, Kota Malang, Jawa Timur 65138.
-- Telepon (0341) 722216, Email info@smkn6malang.sch.id, Web smkn6malang.sch.id
-- Koleksi: 50 buku dataset_perpustakaan_smkn6 (INV-001 s.d. INV-050), 7 kategori dataset.
-- Cover: uploads/book_001.jpg s.d. book_050.jpg.
-- Fitur peminjaman: tgl_jatuh_tempo, tgl_kembali_aktual, status, dan id_user_fk.
--
-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: perpustakaan_smkn6malang
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anggota`
--

DROP TABLE IF EXISTS `anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `anggota` (
  `nim` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`nim`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggota`
--

LOCK TABLES `anggota` WRITE;
/*!40000 ALTER TABLE `anggota` DISABLE KEYS */;
INSERT INTO `anggota` VALUES ('20240001','Aditya Pratama','aditya.pratama@smkn6malang.sch.id'),('20240002','Bunga Ayu Lestari','bunga.lestari@smkn6malang.sch.id'),('20240003','Citra Dewi Anggraini','citra.dewi@smkn6malang.sch.id'),('20240004','Dimas Aryo Wibowo','dimas.aryo@smkn6malang.sch.id'),('20240005','Eka Nur Fadilah','eka.fadilah@smkn6malang.sch.id'),('20240006','Fajar Ramadhan','fajar.ramadhan@smkn6malang.sch.id'),('20240007','Gita Permata Sari','gita.permata@smkn6malang.sch.id'),('20240008','Hendra Kusuma','hendra.kusuma@smkn6malang.sch.id');
/*!40000 ALTER TABLE `anggota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_peminjaman`
--

DROP TABLE IF EXISTS `detail_peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detail_peminjaman` (
  `no_tx_fk` int(11) NOT NULL,
  `nomor_inventaris_fk` varchar(20) NOT NULL,
  PRIMARY KEY (`no_tx_fk`,`nomor_inventaris_fk`),
  KEY `fk_detail_koleksi` (`nomor_inventaris_fk`),
  CONSTRAINT `fk_detail_koleksi` FOREIGN KEY (`nomor_inventaris_fk`) REFERENCES `koleksi` (`nomor_inventaris`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`no_tx_fk`) REFERENCES `peminjaman` (`no_tx`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_peminjaman`
--

LOCK TABLES `detail_peminjaman` WRITE;
/*!40000 ALTER TABLE `detail_peminjaman` DISABLE KEYS */;
INSERT INTO `detail_peminjaman` VALUES (1,'INV-001'),(1,'INV-003'),(2,'INV-004'),(2,'INV-008'),(2,'INV-012'),(3,'INV-003'),(3,'INV-009'),(4,'INV-001'),(4,'INV-010'),(5,'INV-002'),(5,'INV-003'),(5,'INV-014'),(6,'INV-008'),(6,'INV-012'),(7,'INV-004'),(7,'INV-011'),(8,'INV-001'),(8,'INV-014'),(9,'INV-002'),(9,'INV-005'),(10,'INV-003'),(10,'INV-009'),(11,'INV-050');
/*!40000 ALTER TABLE `detail_peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  `tarif_denda` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `nama_kategori` (`nama_kategori`),
  CONSTRAINT `chk_tarif_denda` CHECK (`tarif_denda` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Teknik Otomotif & Alat Berat',1000.00),(2,'Teknologi Informasi & Pemrograman',1000.00),(3,'Teknik Ketenagalistrikan & Elektronika',1000.00),(4,'Teknik Sipil, Arsitektur & Konstruksi',1000.00),(5,'Mata Pelajaran Umum & Ujian',1000.00),(6,'Fiksi, Sastra & Pengembangan Diri',1000.00),(7,'Referensi & Kamus',1000.00);
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `koleksi`
--

DROP TABLE IF EXISTS `koleksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `koleksi` (
  `nomor_inventaris` varchar(20) NOT NULL,
  `judul_koleksi` varchar(150) NOT NULL,
  `tahun_perolehan` smallint(5) unsigned NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_gambar` varchar(255) DEFAULT NULL,
  `id_kategori_fk` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`nomor_inventaris`),
  KEY `fk_koleksi_kategori` (`id_kategori_fk`),
  KEY `idx_koleksi_tahun` (`tahun_perolehan`),
  CONSTRAINT `fk_koleksi_kategori` FOREIGN KEY (`id_kategori_fk`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE,
  CONSTRAINT `chk_tahun_perolehan` CHECK (`tahun_perolehan` between 1900 and 2100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `koleksi`
--

LOCK TABLES `koleksi` WRITE;
/*!40000 ALTER TABLE `koleksi` DISABLE KEYS */;
INSERT INTO `koleksi` VALUES ('INV-001','Pekerjaan Dasar Teknik Otomotif SMK/MAK Kelas X',2021,'Buku pelajaran SMK/MAK Kelas X ini membahas dasar-dasar teknik otomotif, termasuk alat kerja, keselamatan kerja, serta pengenalan komponen dan sistem kendaraan. Penulis: Z. Furqon, S.T., Drs. Joko Pramono. Penerbit: Penerbit Andi (2021). ISBN 9789792970173; 210 halaman; Bahasa id; stok eksemplar 5.','book_001.jpg',1,'2026-01-01 01:00:00'),('INV-002','Pemeliharaan Mesin Kendaraan Ringan SMK/MAK Kelas XI',2021,'Membahas pemeliharaan mesin kendaraan ringan untuk siswa Kelas XI, mencakup prosedur pemeriksaan, perawatan, dan diagnosis gangguan mesin. Penulis: Z. Furqon, S.T., Drs. Joko Pramono. Penerbit: Penerbit Andi (2021). ISBN 9789792972382; 258 halaman; Bahasa id; stok eksemplar 5.','book_002.jpg',1,'2026-01-02 01:00:00'),('INV-003','Pemeliharaan Kelistrikan Kendaraan Ringan Kelas XI',2021,'Membahas sistem kelistrikan kendaraan ringan, mulai dari baterai, sistem pengisian, starter, penerangan, hingga prosedur perawatan dan perbaikan. Penulis: Z. Furqon, S.T., Drs. Joko Pramono. Penerbit: Penerbit Andi (2021). ISBN 9789792999907; 242 halaman; Bahasa id; stok eksemplar 5.','book_003.jpg',1,'2026-01-03 01:00:00'),('INV-004','Pemeliharaan Mesin Sepeda Motor SMK/MAK Kelas XI',2021,'Panduan pemeliharaan mesin sepeda motor untuk SMK, mencakup konstruksi mesin, sistem bahan bakar, pelumasan, pendinginan, dan troubleshooting. Penulis: Saryanto, S.Pd.T., M.Pd., Gr.. Penerbit: Gramedia Widiasarana Indonesia (2021). ISBN 9786020515755; 244 halaman; Bahasa id; stok eksemplar 5.','book_004.jpg',1,'2026-01-04 01:00:00'),('INV-005','Pemeliharaan Sasis Sepeda Motor SMK/MAK Kelas XI',2021,'Membahas pemeliharaan sasis sepeda motor, termasuk rangka, suspensi, rem, roda, dan sistem transmisi. Penulis: Z. Furqon, S.T., Drs. Joko Pramono. Penerbit: Penerbit Andi (2021). ISBN 9789792971231; 210 halaman; Bahasa id; stok eksemplar 5.','book_005.jpg',1,'2026-01-05 01:00:00'),('INV-006','Servis Transmisi Otomatis (CVT) Sepeda Motor',2023,'Panduan servis transmisi otomatis tipe CVT sepeda motor, mulai dari prinsip kerja, pemeriksaan komponen, hingga perawatan berkala. Penulis: Sena Mahendra, Fahmy Fatra, Toni Setiawan, Mohammad Rizal Jalil Puja Kesuma. Penerbit: Penerbit NEM (2023). ISBN 9786231151919; 77 halaman; Bahasa id; stok eksemplar 5.','book_006.jpg',1,'2026-01-06 01:00:00'),('INV-007','Perawatan Alat Berat',2026,'Membahas perawatan alat berat, mencakup pemeriksaan harian, perawatan komponen, pelumasan, serta keselamatan kerja di lokasi. Penulis: Erik Tri Mahyudi, Luki Indratmoko. Penerbit: PT Kimhsafi Alung Cipta (2026). ISBN 9786347320865; 96 halaman; Bahasa id; stok eksemplar 5.','book_007.jpg',1,'2026-01-07 01:00:00'),('INV-008','Pneumatik dan Hidraulik',2026,'Menguraikan dasar-dasar pneumatik dan hidraulik, komponen sistem, rangkaian, serta penerapannya pada mesin dan peralatan industri. Penulis: Zhou Yuyin, Zhu Liqing, Liu Meizhen, Wu Jing, Gun Gun Ramdlan Gunadi, S.T., M.T., Dr., Jia Mengmeng, Shen Ruifang, Xu Suling, Liu Yonggang, Cecep Slamet Abadi, S.T., M.T., Rahmat Subarkah, S.T., M.T., Sonki Prasetya, S.T., M.Sc., Dr., Wahyu Widyasari Sandhy, B.A., LL.M.. Penerbit: PT Nas Media Indonesia (2026). ISBN 9786342054185; 496 halaman; Bahasa id; stok eksemplar 5.','book_008.jpg',1,'2026-01-08 01:00:00'),('INV-009','Pengantar Jaringan Komputer',2020,'Pengantar jaringan komputer yang membahas topologi, protokol, perangkat jaringan, pengalamatan IP, dan dasar-dasar konfigurasi jaringan. Penulis: Melwin Syafrizal. Penerbit: Penerbit Andi (2020). ISBN 9789797630034; 294 halaman; Bahasa id; stok eksemplar 5.','book_009.jpg',2,'2026-01-09 01:00:00'),('INV-010','Administrasi Sistem Jaringan',2018,'Buku administrasi sistem jaringan untuk SMK yang membahas pengelolaan server, layanan jaringan, akun pengguna, dan pemeliharaan sistem. Penulis: Nikmah Daulae, S.Pd. MTA. Penerbit: Excellent Publishing (2018). ISBN 9786025838439; 134 halaman; Bahasa id; stok eksemplar 5.','book_010.jpg',2,'2026-01-10 01:00:00'),('INV-011','Administrasi Sistem Server Berbasis Linux',2019,'Membahas administrasi server berbasis Linux, termasuk instalasi, konfigurasi layanan, manajemen pengguna, dan pemeliharaan server. Penulis: Widhi Yahya, Adhitya Bhawiyuga, Eko Sakti Pramukantoro. Penerbit: Universitas Brawijaya Press (2019). ISBN 9786024326258; 270 halaman; Bahasa id; stok eksemplar 5.','book_011.jpg',2,'2026-01-11 01:00:00'),('INV-012','Pengantar Basis Data SQL dan Non SQL',2026,'Membahas konsep dan implementasi basis data, mulai dari pemodelan data, SQL, normalisasi, hingga pengenalan basis data nonrelasional. Penulis: Neny Rosmawarni, M.Kom., Dr. Arrahmah Aprilia, ST, MT, Siti Madinah Ladjamuddin, S.Kom., M.Kom, Ravie Kurnia Laday, M.Kom, Ismasari Nawangsih, S.Kom., M.Kom, Herly Nurrahmi, S.Si, M.Kom, Pariyadi, S.Kom., M.Kom, Annisa Maulana Majid, S.Kom., M.Kom, Kurnia Gusti Ayu, S.Kom., M.Kom, Hermanto, M.T.I, Yunita Fauzia Achmad, S.Kom., M.Kom, Dian Hafidh Zulfikar, M.Cs, Anggoro Aryo Pramuditho, S.Kom., M.T.I, Adithya Kusuma Whardana, S.Kom., M.Kom, Dr. Mulyati, S.E., M.T.I. Penerbit: Penamuda Media (2026). ISBN 9786342831328; 256 halaman; Bahasa id; stok eksemplar 5.','book_012.jpg',2,'2026-01-12 01:00:00'),('INV-013','Pemrograman Web Dasar',2018,'Membahas dasar pemrograman web, mulai dari struktur HTML, pengaturan tampilan dengan CSS, hingga pengolahan data di sisi server. Penulis: Rintho Rante Rerung. Penerbit: Deepublish (2018). ISBN 9786024537449; 309 halaman; Bahasa id; stok eksemplar 5.','book_013.jpg',2,'2026-01-13 01:00:00'),('INV-014','Pemrograman Web dan Perangkat Bergerak SMK/MAK Kelas XI',2021,'Buku SMK Kelas XI yang membahas pengembangan aplikasi web dan perangkat bergerak, termasuk perancangan antarmuka dan dasar pemrograman. Penulis: Pungky Indra Permana, S.Pd., Alia Nutrisiany Purnomo, S.T.. Penerbit: Gramedia Widiasarana Indonesia (2021). ISBN 9786020514802; 340 halaman; Bahasa id; stok eksemplar 5.','book_014.jpg',2,'2026-01-14 01:00:00'),('INV-015','Buku Ajar Rekayasa Perangkat Lunak',2023,'Buku ajar rekayasa perangkat lunak yang membahas siklus hidup pengembangan, analisis kebutuhan, perancangan, pengujian, dan manajemen proyek perangkat lunak. Penulis: I Gede Iwan Sudipa, Made Suci Ariantini, Suwito Pomalingo, Achmad Ridwan, Dewi Primasari, Anak Agung Gede Bagus Ariana, Rohmat Nur Ibrahim, Rozali Ilham, I Nyoman Alit Arsana, Irmawati Irmawati, Iksal Yanuarsyah. Penerbit: PT Sonpedia Publishing Indonesia (2023). ISBN 9786238417414; 226 halaman; Bahasa id; stok eksemplar 5.','book_015.jpg',2,'2026-01-15 01:00:00'),('INV-016','Algoritma dan Pemrograman Dasar dalam Bahasa Pemrograman Python',2023,'Membahas algoritma dan dasar pemrograman Python melalui konsep, contoh, dan latihan untuk pemula. Penulis: Tresna Maulana Fahrudin, S.ST., M.T.. Penerbit: Thalibul Ilmi Publishing & Education (2023). ISBN 9786238224036; 134 halaman; Bahasa id; stok eksemplar 5.','book_016.jpg',2,'2026-01-16 01:00:00'),('INV-017','Keamanan Jaringan Komputer',2025,'Membahas keamanan jaringan komputer, termasuk ancaman, kriptografi, firewall, autentikasi, dan praktik pengamanan sistem. Penulis: Aldo Eko Syaputra, Hedie Kristiawan, Agung Yuliyanto Nugroho, Eko Aziz Apriadi, Martono, Zumhur Alamin, Aliyah, Diki Arisandi, Lindung Siswanto, Hendri Julian Pramana, Muhammad Taher Jufri, Nungky Awang Chandra, Praditya Adi Nugroho, Dahlan, Rio Setiawan, Novi Aryani Fitri, Tarmin Abdulghani, Yosep Bustomi, Isminarti, Norbertus Tri Suswanto Saptadi. Penerbit: Sada Kurnia Pustaka (2025). ISBN 9786347021465; 318 halaman; Bahasa id; stok eksemplar 5.','book_017.jpg',2,'2026-01-17 01:00:00'),('INV-018','Aplikasi Online Shop Menggunakan Bahasa Pemrograman Android',2022,'Panduan membuat aplikasi mobile Android bertema toko online, mulai dari perancangan antarmuka, pengelolaan data, hingga alur transaksi. Penulis: Jatmiko Indriyanto, Muhammad Nurhidayat. Penerbit: Penerbit NEM (2022). ISBN 9786234233292; 291 halaman; Bahasa id; stok eksemplar 5.','book_018.jpg',2,'2026-01-18 01:00:00'),('INV-019','Teknik Instalasi Listrik',2024,'Membahas teknik instalasi listrik, mulai dari dasar kelistrikan, komponen instalasi, perancangan, hingga prosedur pemasangan dan keselamatan kerja. Penulis: Partaonan Harahap, ST.,MT. Penerbit: UMSU Press (2024). ISBN 9786234086898; 166 halaman; Bahasa id; stok eksemplar 5.','book_019.jpg',3,'2026-01-19 01:00:00'),('INV-020','Programmable Logic Controller (PLC): Konsep Dasar, Pemrograman, dan Aplikasi Industri',2026,'Membahas konsep PLC, pemrograman ladder diagram, dan penerapannya dalam sistem otomasi industri. Penulis: Huban Kabir, S.T., M.T., Alvin Zuhair, S.Pd., M.T., Andicho Haryus Wirasapta, A.Md.T., S.Tr.T., M.Eng., Ir. Joko Arif Setiawan, S.T., M.T., Irwansyah Putra, S.T., M.T., Nandang Rusmana, S.T., M.T., Dedek Darmadi, S.T., M.T.. Penerbit: PT Cipta Digital Edukasi (2026). ISBN 9786347701558; 255 halaman; Bahasa id; stok eksemplar 5.','book_020.jpg',3,'2026-01-20 01:00:00'),('INV-021','Elektronika Dasar',2013,'Menguraikan dasar-dasar elektronika, termasuk komponen pasif dan aktif, rangkaian dasar, serta penerapannya. Penulis: Drs. IMAM MUDA N, S.T, M.T. Penerbit: Gunung Samudera (2013). ISBN 9786021223017; 182 halaman; Bahasa id; stok eksemplar 5.','book_021.jpg',3,'2026-01-21 01:00:00'),('INV-022','Teknik Kontrol Automatik',2020,'Membahas teknik kontrol otomatik, pemodelan sistem, analisis kestabilan, dan penerapan kendali pada sistem industri. Penulis: Muhammad Razi, S.T., M.T., Bukhari, S.T., MCSE. Penerbit: Penerbit Andi (2020). ISBN 9786230107719; 218 halaman; Bahasa id; stok eksemplar 5.','book_022.jpg',3,'2026-01-22 01:00:00'),('INV-023','Konsep Dasar Elektronika Daya',2022,'Membahas konsep dasar elektronika daya, komponen semikonduktor daya, penyearah, inverter, dan aplikasinya. Penulis: Anggara Trisna Nugraha, Rachma Prilian Eviningsih. Penerbit: Deepublish (2022). ISBN 9786230241802; 235 halaman; Bahasa id; stok eksemplar 5.','book_023.jpg',3,'2026-01-23 01:00:00'),('INV-024','Teknologi Sensor dan Aktuator untuk Sistem Terintegrasi',2026,'Membahas sensor dan aktuator, prinsip kerja, karakteristik, serta integrasinya dalam sistem otomasi dan kontrol. Penulis: Sulfikar, S.Pd., M.Pd., Ghiyalti Novilia, M.T., Ir. Sutikno, S.T., M.T., IPP., Mohammad Iqbal, S.T., M.T., Fajrul Islamy, M.T., Tri Winahyu Hariyadi, M.T., Dr. Ir. Abdullah Basalamah, ST., MT., Nurqalbi, S.T., M.T., Ari Permana L, S.T., M.T., Syahrir Abdussamad, S.T., M.T.. Penerbit: PT Cipta Digital Edukasi (2026). ISBN 9786347701886; 242 halaman; Bahasa id; stok eksemplar 5.','book_024.jpg',3,'2026-01-24 01:00:00'),('INV-025','Getting Started with Arduino',2009,'Panduan pengantar Arduino untuk pembaca pemula, mencakup dasar elektronika, pemrograman, dan proyek physical computing. Penulis: Massimo Banzi. Penerbit: O\'Reilly Media (2009). ISBN 9780596555108; 132 halaman; Bahasa en; stok eksemplar 5.','book_025.jpg',3,'2026-01-25 01:00:00'),('INV-026','Gambar Teknik',2020,'Membahas dasar-dasar gambar teknik, jenis proyeksi, notasi, dan praktik menggambar konstruksi bangunan. Penulis: Drs. H. Mulyadi, MT, Ristiani Hotimah, S.Pd. Penerbit: EDU Publisher (2020). ISBN 9786237640790; 130 halaman; Bahasa id; stok eksemplar 5.','book_026.jpg',4,'2026-01-26 01:00:00'),('INV-027','AutoCAD 2025 to the Point: Cara Praktis dan Mahir Menggambar Proyek Bangunan',2025,'Panduan menggunakan AutoCAD 2025 untuk menggambar dan memodelkan proyek bangunan secara dua dan tiga dimensi. Penulis: Triono Subagio. Penerbit: Deepublish (2025). ISBN 9786342005460; 217 halaman; Bahasa id; stok eksemplar 5.','book_027.jpg',4,'2026-01-27 01:00:00'),('INV-028','Material dan Konstruksi Perkerasan Jalan: Teori dan Aplikasi',2026,'Membahas material dan konstruksi perkerasan jalan, mulai dari jenis material, perancangan campuran, pelaksanaan, hingga pengendalian mutu. Penulis: Andi Ibrahim Yunus, Suyadi Suyadi, Richard Wempie Vicky Uguy, Frice L. Desei, Muhammad Taufiq, Masril Masril, Deddy Kurniawan, Febrimen Herista, Surya Eka Priana, Sjachrul Balamba, Yuliyanti Kadir. Penerbit: CV Gita Lentera (2026). ISBN 9786343230243; 297 halaman; Bahasa id; stok eksemplar 5.','book_028.jpg',4,'2026-01-28 01:00:00'),('INV-029','Struktur Jembatan Beton',2024,'Membahas struktur jembatan beton, analisis pembebanan, perancangan elemen struktur, dan aspek pelaksanaan konstruksi. Penulis: Iskandar, S.T., M.T., Syukri, S.T., M.T., Zairipan Jaya, S.T., M.T, Mulizar, S.T., M.T., Muhammad Reza, M.Eng.. Penerbit: Ebukune Litera Media (2024). ISBN 9786231050502; 164 halaman; Bahasa id; stok eksemplar 5.','book_029.jpg',4,'2026-01-29 01:00:00'),('INV-030','Mekanika Tanah Lanjutan',2025,'Membahas mekanika tanah lanjutan, sifat fisik dan mekanik tanah, konsolidasi, kekuatan geser, serta analisis stabilitas. Penulis: Darwis Panguriseng. Penerbit: AGMA (2025). ISBN 9786347063434; 413 halaman; Bahasa id; stok eksemplar 5.','book_030.jpg',4,'2026-01-30 01:00:00'),('INV-031','Arsitektur dan Kontruksi: Prinsip Dasar Struktur Bangunan',2026,'Membahas prinsip dasar struktur bangunan dan kaitannya dengan arsitektur, termasuk sistem struktur dan konstruksi. Penulis: Muhammad Syarif, Anton Kaharu, Irawan Agustiar, Arqam Laya, Shafira Salsabila, Mercyana Trianne Zebua, Rahmayanti, Fiska Hidayat, Zuhriati A.Djailani, Nurnaningsih Nico Abdul, Asri Afriliany Surbakti. Penerbit: CV Get Press Indonesia (2026). ISBN 9786342554562; 245 halaman; Bahasa id; stok eksemplar 5.','book_031.jpg',4,'2026-01-31 01:00:00'),('INV-032','Matematika Terapan',2026,'Buku matematika terapan yang membahas konsep matematika dan penerapannya dalam bidang teknik dan kehidupan sehari-hari. Penulis: Afnaria, Dhia Octariani, Vina Lusiana, Isnaini Halimah Rambe, Agusyarif Rezka Nuha, Diah Prastiwi, Christari Lois Palit, Andi Agung, Dian Anggraini, Bonno Andri Wibowo, Nurhayati, Ulya Nabilla, Henry Willyam Michel Patty. Penerbit: NEXUS BOOKS (2026). ISBN 9786340569780; 341 halaman; Bahasa id; stok eksemplar 5.','book_032.jpg',5,'2026-02-01 01:00:00'),('INV-033','Fisika Terapan: Konsep, Prinsip dan Aplikasi dalam Kehidupan Modern',2026,'Buku fisika terapan yang membahas konsep dan prinsip fisika serta penerapannya dalam teknologi dan kehidupan modern. Penulis: Sahabuddin, Burhan Liputo, Randi Hasim Latukau, Fajriani Fajriani, Luwis Herman Laisina, Djaman Djaman, Nirmala Sari, Melly Angglena, Rahmawati Rahmawati, Ayu Syahputri. Penerbit: CV Gita Lentera (2026). ISBN 9786343230113; 193 halaman; Bahasa id; stok eksemplar 5.','book_033.jpg',5,'2026-02-02 01:00:00'),('INV-034','English for Electrical Engineering',2018,'Buku bahasa Inggris teknik untuk bidang ketenagalistrikan, berisi kosakata, struktur, dan latihan komunikasi teknis. Penulis: Naely Muchtar, Alimin. Penerbit: Deepublish (2018). ISBN 9786024755140; 220 halaman; Bahasa en; stok eksemplar 5.','book_034.jpg',5,'2026-02-03 01:00:00'),('INV-035','Buku Ajar Bahasa Indonesia untuk Kelas XI SMK',2021,'Buku ajar Bahasa Indonesia untuk kelas XI SMK yang membahas keterampilan berbahasa, teks fungsional, dan penulisan karya ilmiah. Penulis: Fitri Itut Rahayu. Penerbit: Penerbit NEM (2021). ISBN 9786236479865; 167 halaman; Bahasa id; stok eksemplar 5.','book_035.jpg',5,'2026-02-04 01:00:00'),('INV-036','Sejarah Indonesia Modern 1200ΓÇô2008',2008,'Membahas sejarah Indonesia dari periode kerajaan awal hingga awal abad ke-21 dengan perhatian pada perubahan politik, sosial, dan budaya. Penulis: Merle Calvin Ricklefs. Penerbit: Penerbit Serambi (2008). ISBN 9789790241152; 888 halaman; Bahasa id; stok eksemplar 5.','book_036.jpg',5,'2026-02-05 01:00:00'),('INV-037','Kupas Tuntas Soal AKM Numerasi',2021,'Kumpulan soal dan pembahasan AKM numerasi untuk SMA/MA/SMK/MAK, disusun untuk melatih kemampuan penalaran kuantitatif. Penulis: Ni Luh Satriani. Penerbit: Penerbit NEM (2021). ISBN 9786235668833; 175 halaman; Bahasa id; stok eksemplar 5.','book_037.jpg',5,'2026-02-06 01:00:00'),('INV-038','Pendidikan Kewarganegaraan untuk SMA/SMK Berbasis Kurikulum Merdeka',2026,'Buku Pendidikan Kewarganegaraan untuk SMA/SMK berbasis Kurikulum Merdeka yang membahas nilai Pancasila, hak dan kewajiban warga negara, serta kehidupan berbangsa. Penulis: Amin Kuncoro, Asnawi Sumartono. Penerbit: Ganesha Kreasi Semesta (2026). ISBN 9786343421351; 117 halaman; Bahasa id; stok eksemplar 5.','book_038.jpg',5,'2026-02-07 01:00:00'),('INV-039','Laskar Pelangi',2005,'Novel tentang sepuluh anak di Belitung yang berjuang mengenyam pendidikan di tengah keterbatasan, diangkat dari pengalaman masa kecil Andrea Hirata. Penulis: Andrea Hirata. Penerbit: Bentang Pustaka (2005). ISBN 9789793062792; 534 halaman; Bahasa id; stok eksemplar 5.','book_039.jpg',6,'2026-02-08 01:00:00'),('INV-040','Bumi Manusia',2005,'Novel sejarah yang mengisahkan Minke, pemuda pribumi terpelajar pada masa kolonial, dan cintanya kepada Annelies, dalam pusaran ketidakadilan sosial. Penulis: Pramoedya Ananta Toer. Penerbit: Lentera Dipantara (2005). ISBN 9789799731234; 535 halaman; Bahasa id; stok eksemplar 5.','book_040.jpg',6,'2026-02-09 01:00:00'),('INV-041','Hujan',2018,'Novel fiksi ilmiah romantis tentang Lail dan Esok di Indonesia masa depan, ketika teknologi pengendali cuaca dan bencana mengubah kehidupan mereka. Penulis: Tere Liye. Penerbit: Gramedia Pustaka Utama (2018). ISBN 9786020324784; 320 halaman; Bahasa id; stok eksemplar 5.','book_041.jpg',6,'2026-02-10 01:00:00'),('INV-042','Negeri 5 Menara',2011,'Novel tentang Alif dan lima sahabatnya di pesantren yang bermimpi melanjutkan pendidikan ke luar negeri dengan semangat ΓÇ£man jadda wajadaΓÇ¥. Penulis: A. Fuadi. Penerbit: Gramedia Pustaka Utama (2011). ISBN 9789792267709; 444 halaman; Bahasa id; stok eksemplar 5.','book_042.jpg',6,'2026-02-11 01:00:00'),('INV-043','Atomic Habits',2018,'Buku pengembangan diri yang menjelaskan cara membangun kebiasaan kecil secara konsisten untuk menghasilkan perubahan besar. Penulis: James Clear. Penerbit: Penguin (2018). ISBN 9780735211308; 321 halaman; Bahasa en; stok eksemplar 5.','book_043.jpg',6,'2026-02-12 01:00:00'),('INV-044','The 7 Habits of Highly Effective People',2004,'Buku pengembangan diri tentang tujuh kebiasaan untuk meningkatkan efektivitas pribadi, kepemimpinan, dan hubungan antarmanusia. Penulis: Stephen R. Covey. Penerbit: Simon and Schuster (2004). ISBN 9780743272452; 392 halaman; Bahasa en; stok eksemplar 5.','book_044.jpg',6,'2026-02-13 01:00:00'),('INV-045','The Lean Startup',2018,'Buku tentang pendekatan lean untuk memulai usaha, dengan siklus build-measure-learn, validasi ide, dan pengembangan produk minimum yang layak. Penulis: Eric Ries. Penerbit: Bentang Pustaka (2018). ISBN 9786022914983; 441 halaman; Bahasa id; stok eksemplar 5.','book_045.jpg',6,'2026-02-14 01:00:00'),('INV-046','Kamus Besar Bahasa Indonesia Edisi Kelima',2017,'Kamus besar bahasa Indonesia edisi kelima yang memuat lema, makna, dan contoh penggunaan kosakata bahasa Indonesia baku. Penulis: Badan Pengembangan dan Pembinaan Bahasa. Penerbit: Badan Pengembangan dan Pembinaan Bahasa (2017). ISBN 9786024371715; 1964 halaman; Bahasa id; stok eksemplar 5.','book_046.jpg',7,'2026-02-15 01:00:00'),('INV-047','Kamus Inggris-Indonesia',1976,'Kamus dwibahasa Inggris-Indonesia yang memuat kosakata umum dan istilah penting untuk pelajar dan pengguna bahasa Inggris. Penulis: John M. Echols, Hassan Shadily. Penerbit: Gramedia (1976). ISBN 9789796864515; 660 halaman; Bahasa id; stok eksemplar 5.','book_047.jpg',7,'2026-02-16 01:00:00'),('INV-048','Kamus Istilah Ilmu Tanah',2024,'Kamus istilah ilmu tanah yang memuat istilah-istilah teknis tentang sifat tanah, klasifikasi, kesuburan, dan pengelolaan lahan. Penulis: Bambang Djadmo Kertonegoro, Syamsul Arifin Siradz. Penerbit: UGM Press (2024). ISBN 9789794206072; 214 halaman; Bahasa id; stok eksemplar 5.','book_048.jpg',7,'2026-02-17 01:00:00'),('INV-049','Kamus Komputer Lengkap',2015,'Kamus komputer lengkap yang memuat istilah perangkat keras, perangkat lunak, jaringan, dan teknologi informasi. Penulis: Tim EMS. Penerbit: Elex Media Komputindo (2015). ISBN 9786020265018; 258 halaman; Bahasa id; stok eksemplar 5.','book_049.jpg',7,'2026-02-18 01:00:00'),('INV-050','Ensiklopedia Sains: Atmosfer, Cahaya, Energi, Listrik, Benda & Sifatnya',2020,'Ensiklopedia sains yang membahas atmosfer, cahaya, energi, listrik, serta sifat benda dan berbagai fenomena alam. Penulis: Mulyadi. Penerbit: Alprin (2020). ISBN 9786232633797; 137 halaman; Bahasa id; stok eksemplar 5.','book_050.jpg',7,'2026-02-19 01:00:00');
/*!40000 ALTER TABLE `koleksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman`
--

DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `peminjaman` (
  `no_tx` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_pinjam` date NOT NULL,
  `tgl_jatuh_tempo` date DEFAULT NULL,
  `tgl_kembali_aktual` date DEFAULT NULL,
  `status` enum('dipinjam','terlambat','kembali') NOT NULL DEFAULT 'dipinjam',
  `nim_fk` varchar(15) NOT NULL,
  `id_user_fk` int(11) DEFAULT NULL,
  PRIMARY KEY (`no_tx`),
  KEY `fk_peminjaman_anggota` (`nim_fk`),
  KEY `idx_peminjaman_tgl` (`tgl_pinjam`),
  KEY `idx_peminjaman_status` (`status`),
  KEY `idx_peminjaman_jatuh` (`tgl_jatuh_tempo`),
  KEY `fk_peminjaman_user` (`id_user_fk`),
  CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`nim_fk`) REFERENCES `anggota` (`nim`) ON UPDATE CASCADE,
  CONSTRAINT `fk_peminjaman_user` FOREIGN KEY (`id_user_fk`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman`
--

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES (1,'2026-08-05','2026-08-12',NULL,'dipinjam','20240001',1),(2,'2026-08-12','2026-08-19',NULL,'dipinjam','20240003',1),(3,'2026-09-02','2026-09-09',NULL,'dipinjam','20240002',1),(4,'2026-09-15','2026-09-22',NULL,'dipinjam','20240004',1),(5,'2026-10-01','2026-10-08',NULL,'dipinjam','20240001',1),(6,'2026-10-08','2026-10-15',NULL,'dipinjam','20240005',1),(7,'2026-10-20','2026-10-27',NULL,'dipinjam','20240006',1),(8,'2026-11-03','2026-11-10',NULL,'dipinjam','20240007',1),(9,'2026-11-07','2026-11-14',NULL,'dipinjam','20240008',1),(10,'2026-11-12','2026-11-19',NULL,'dipinjam','20240002',1),(11,'2026-12-01','2026-12-05','2026-12-09','kembali','20240001',1);
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$12$on4lbhovF5xtV5MjYPV27.i1FxR6rFi3D0.h.HMICg5f3mNuvSJpC','Shafira Latifa Kusumasari','admin','2026-11-28 00:52:33'),(2,'pustakawan','$2y$12$CyJ6Rw8jbJQK/T0yURWlzeBNVDgXTEidvcq.3rSjX.NGbKx1w0/ci','Pustakawan SMKN 6 Malang','petugas','2026-11-28 00:52:33');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'perpustakaan_smkn6malang'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10 16:13:59

