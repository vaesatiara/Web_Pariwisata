<?php
session_start();
include "../koneksi/koneksi.php";
if (!isset($_SESSION['username'])) {
    header("Location:../login/login.php?pesan=logindulu");
    exit;
} ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kearifan Lokal - Destinasi Wisata Indonesia</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <header class="header">
        <div class="header-container">
            <div class="logo">
                <span class="logo-icon"><img src="../uploads/logo.jpg" height="70" alt=""></span>
                <span class="logo-text">Kearifan Lokal</span>
            </div>
            <nav class="nav">
                <a href="index.html" class="nav-link">Beranda</a>
                <a href="pariwisata.php" class="nav-link">Destinasi</a>
                <a href="favorite.php" class="nav-link">Favorite</a>
            </nav>
            <div class="header-actions">
                <input type="text" class="search-box" placeholder="Cari...">
                <span class="profile-icon"><a href="../login/login.php">👤</a></span>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>


    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">KEARIFAN LOKAL</h1>
            <p class="hero-subtitle">Jelajahi Keindahan Destinasi Wisata Indonesia</p>
        </div>
    </section>


    <section class="selection">
        <h2 class="section-title">Rekomendasi Wisata Populer</h2>

        <div class="grid-cards">
            <div class="card large">
                <img src="../img/bukit_dandaun.webp" alt="Raja Ampat">
                <div class="card-body">
                    <span class="tag">Papua</span>
                    <h3>Raja Ampat: Surga Bahari Dunia</h3>
                </div>
            </div>

            <div class="card medium">
                <img src="../img/kuliner_langko.jpg" alt="Gunung Bromo">
                <div class="card-body">
                    <span class="tag">Jawa Timur</span>
                    <h3>Gunung Bromo: Keindahan Alam Mistis</h3>
                </div>
            </div>

            <div class="card medium">
                <img src="../img/sejarah_meru.jpeg" alt="Malioboro">
                <div class="card-body">
                    <span class="tag">Yogyakarta</span>
                    <h3>Pesona Legendaris Malioboro</h3>
                </div>
            </div>

            <div class="card large">
                <img src="../img/pantai_pink.jpg" alt="Danau Toba">
                <div class="card-body">
                    <span class="tag">Sumatera Utara</span>
                    <h3>Danau Toba: Misteri di Balik Keindahan</h3>
                </div>
            </div>


            <div class="center">
                <button class="btn-more">Lihat Selengkapnya</button>
            </div>
    </section>

    <section class="kategori-section">
        <div class="container">
            <h2 class="section-title">Kategori Wisata</h2>
            <div class="kategori-grid">
                <div class="kategori-card">
                    <div class="kategori-image">
                        <img src="../img/pantai_pink.jpg" alt="Pantai">
                    </div>
                    <h3>PANTAI</h3>
                    <p>Jelajahi keindahan pantai eksotis dengan pemandangan laut yang menakjubkan</p>
                </div>

                <div class="kategori-card">
                    <div class="kategori-image">
                        <img src="../img/bukit_dandaun.webp" alt="Gunung">
                    </div>
                    <h3>GUNUNG</h3>
                    <p>Rasakan tantangan mendaki dan nikmati panorama alam yang mengesankan</p>
                </div>

                <div class="kategori-card">
                    <div class="kategori-image">
                        <img src="../img/kuliner_langko.jpg" alt="Budaya">
                    </div>
                    <h3>BUDAYA</h3>
                    <p>Pahami kekayaan warisan budaya dan tradisi lokal yang masih terjaga</p>
                </div>

                <div class="kategori-card">
                    <div class="kategori-image">
                        <img src="../img/sejarah_meru.jpeg" alt="Sejarah">
                    </div>
                    <h3>SEJARAH</h3>
                    <p>Telusuri jejak peradaban kuno melalui situs bersejarah yang memukau</p>
                </div>
            </div>
        </div>
    </section>


    <section class="map-section">
        <div class="container">
            <h2 class="section-title">Jangkauan Wisata Indonesia</h2>
            <div class="map-container">
                <img src="../img/peta.png" alt="Peta Indonesia">
            </div>
        </div>
    </section>


    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Tentang Kami</h4>
                    <p>Kearifan Lokal adalah platform terpercaya untuk menemukan destinasi wisata terbaik di Indonesia
                        dengan informasi lengkap dan akurat.</p>
                </div>
                <div class="footer-section">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#destinasi">Destinasi</a></li>
                        <li><a href="#kategori">Kategori</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kategori</h4>
                    <ul>
                        <li><a href="#">Pantai</a></li>
                        <li><a href="#">Gunung</a></li>
                        <li><a href="#">Budaya</a></li>
                        <li><a href="#">Sejarah</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Hubungi Kami</h4>
                    <p>Email: info@kearifanlokal.com</p>
                    <p>Telepon: +62 821-1234-5678</p>
                    <div class="social-links">
                        <a href="#" class="social-link">f</a>
                        <a href="#" class="social-link">𝕏</a>
                        <a href="#" class="social-link">in</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Kearifan Lokal. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>