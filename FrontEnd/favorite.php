<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit - Kearifan Lokal</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="favorite.css">
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <span class="logo-icon"><img src="../uploads/logo.jpg" height="70" alt=""></span>
                <span class="logo-text">Kearifan Lokal</span>
            </div>
            <nav class="nav">
                <a href="index.php" class="nav-link">Beranda</a>
                <a href="pariwisata.php" class="nav-link">Destinasi</a>
                <a href="favorite.php" class="nav-link ">Favorit</a>
            </nav>
            <div class="header-actions">
                <input type="text" class="search-box" placeholder="Cari favorit...">
                <span class="profile-icon"><a href="../login/login.php">👤</a></span>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>⭐ Destinasi Favorit Anda</h1>
            <p>Temukan kembali tempat-tempat yang telah Anda simpan</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-tags">
                <button class="tag-btn active">Semua Favorit</button>
                <button class="tag-btn">Dikunjungi</button>
                <button class="tag-btn">Rencana Kunjungan</button>
                <button class="tag-btn">Terbaru</button>
            </div>
        </div>
    </section>

    <!-- Favorites Grid -->
    <section class="favorites-section">
        <div class="container">
            <h2 class="section-title">Destinasi Tersimpan</h2>

            <div class="favorites-grid">
                <!-- Item 1 -->
                <div class="favorite-item">
                    <div class="favorite-image">
                        <img src="../img/bukit_dandaun.webp" alt="Gunung Bromo">
                        <button class="remove-favorite" onclick="removeFavorite(this)">✕</button>
                    </div>
                    <div class="favorite-content">
                        <h3>Gunung Bromo Semeru</h3>
                        <p class="location">📍 Taman Nasional Bromo Tengger Semeru</p>
                        <p class="description">Sunrise spektakuler dengan pemandangan alam memukau...</p>
                        <div class="favorite-meta">
                            <span class="category">Gunung</span>
                            <span class="rating">⭐ 4.8</span>
                        </div>
                        <div class="favorite-actions">
                            <button class="btn-visit">Lihat Detail</button>
                            <button class="btn-plan">Rencanakan</button>
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="favorite-item">
                    <div class="favorite-image">
                        <img src="../img/pantai_kuta.jpg" alt="Pantai Kuta">
                        <button class="remove-favorite" onclick="removeFavorite(this)">✕</button>
                    </div>
                    <div class="favorite-content">
                        <h3>Pantai Kuta Bali</h3>
                        <p class="location">📍 Kuta, Badung, Bali</p>
                        <p class="description">Pasir putih, ombak bagus untuk berselancar, sunset indah...</p>
                        <div class="favorite-meta">
                            <span class="category">Pantai</span>
                            <span class="rating">⭐ 4.5</span>
                        </div>
                        <div class="favorite-actions">
                            <button class="btn-visit">Lihat Detail</button>
                            <button class="btn-plan">Rencanakan</button>
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="favorite-item">
                    <div class="favorite-image">
                        <img src="../img/sejarah_meru.jpeg" alt="Candi Borobudur">
                        <button class="remove-favorite" onclick="removeFavorite(this)">✕</button>
                    </div>
                    <div class="favorite-content">
                        <h3>Candi Borobudur</h3>
                        <p class="location">📍 Magelang, Jawa Tengah</p>
                        <p class="description">Warisan dunia UNESCO, arsitektur Buddha terbesar di dunia...</p>
                        <div class="favorite-meta">
                            <span class="category">Sejarah</span>
                            <span class="rating">⭐ 4.9</span>
                        </div>
                        <div class="favorite-actions">
                            <button class="btn-visit">Lihat Detail</button>
                            <button class="btn-plan">Rencanakan</button>
                        </div>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="favorite-item">
                    <div class="favorite-image">
                        <img src="../img/getlstd-property-photo.jpg" alt="Kuliner Tradisional">
                        <button class="remove-favorite" onclick="removeFavorite(this)">✕</button>
                    </div>
                    <div class="favorite-content">
                        <h3>Kuliner Tradisional</h3>
                        <p class="location">📍 Yogyakarta</p>
                        <p class="description">Rasakan cita rasa autentik masakan tradisional Indonesia...</p>
                        <div class="favorite-meta">
                            <span class="category">Kuliner</span>
                            <span class="rating">⭐ 4.7</span>
                        </div>
                        <div class="favorite-actions">
                            <button class="btn-visit">Lihat Detail</button>
                            <button class="btn-plan">Rencanakan</button>
                        </div>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="favorite-item">
                    <div class="favorite-image">
                        <img src="../img/gunung_rinjani.jpg" alt="Gunung Rinjani">
                        <button class="remove-favorite" onclick="removeFavorite(this)">✕</button>
                    </div>
                    <div class="favorite-content">
                        <h3>Gunung Rinjani</h3>
                        <p class="location">📍 Lombok, NTB</p>
                        <p class="description">Pendakian menantang dengan pemandangan danau kawah...</p>
                        <div class="favorite-meta">
                            <span class="category">Gunung</span>
                            <span class="rating">⭐ 4.8</span>
                        </div>
                        <div class="favorite-actions">
                            <button class="btn-visit">Lihat Detail</button>
                            <button class="btn-plan">Rencanakan</button>
                        </div>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="favorite-item">
                    <div class="favorite-image">
                        <img src="../img/pantai_pink.jpg" alt="Pantai Pink">
                        <button class="remove-favorite" onclick="removeFavorite(this)">✕</button>
                    </div>
                    <div class="favorite-content">
                        <h3>Pantai Pink Lombok</h3>
                        <p class="location">📍 Lombok Timur</p>
                        <p class="description">Pantai dengan pasir berwarna pink alami yang langka...</p>
                        <div class="favorite-meta">
                            <span class="category">Pantai</span>
                            <span class="rating">⭐ 4.6</span>
                        </div>
                        <div class="favorite-actions">
                            <button class="btn-visit">Lihat Detail</button>
                            <button class="btn-plan">Rencanakan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div class="empty-state" id="emptyState" style="display: none;">
                <div class="empty-icon">⭐</div>
                <h3>Belum ada destinasi favorit</h3>
                <p>Mulai tambahkan destinasi ke favorit untuk melihatnya di sini</p>
                <button class="btn-explore" onclick="window.location.href='pariwisata.php'">
                    Jelajahi Destinasi
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Tentang Kami</h4>
                <p>Kearifan Lokal adalah platform terpercaya untuk menemukan destinasi wisata terbaik di Indonesia dengan informasi lengkap dan akurat.</p>
            </div>
            <div class="footer-section">
                <h4>Menu</h4>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="pariwisata.php">Destinasi</a></li>
                    <li><a href="favorite.php">Favorit</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Kategori</h4>
                <ul>
                    <li><a href="#pantai">Pantai</a></li>
                    <li><a href="#gunung">Gunung</a></li>
                    <li><a href="#budaya">Budaya</a></li>
                    <li><a href="#kuliner">Kuliner</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Hubungi Kami</h4>
                <p>Email: info@kearifanlokal.com</p>
                <p>Telepon: (021) 1234-5678</p>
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
                <a href="#privacy">Privacy</a>
                <a href="#terms">Terms</a>
            </div>
        </div>
    </footer>

    <script src="favorite.js"></script>
</body>

</html>