<?php
session_start();
include "../koneksi/koneksi.php";
if (!isset($_SESSION['username'])) {
    header("Location:../login/login.php?pesan=logindulu");
    exit;
}


$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : 0;


$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';
$search_filter = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';


$query = "SELECT p.*, k.nama_kategori 
          FROM pariwisata p 
          LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
          WHERE 1=1";


if (!empty($kategori_filter) && $kategori_filter != 'semua') {
    $query .= " AND k.id_kategori = '$kategori_filter'";
}


if (!empty($search_filter)) {
    $query .= " AND (p.nama_pariwisata LIKE '%$search_filter%' 
               OR p.alamat LIKE '%$search_filter%' 
               OR p.deskripsi_lengkap LIKE '%$search_filter%')";
}

$query .= " ORDER BY p.id_pariwisata DESC";
$result = mysqli_query($koneksi, $query);


$kategori_query = "SELECT * FROM kategori";
$kategori_result = mysqli_query($koneksi, $kategori_query);


$modal_data = null;
if (isset($_GET['view'])) {
    $view_id = mysqli_real_escape_string($koneksi, $_GET['view']);
    $view_query = "SELECT p.*, k.nama_kategori 
                   FROM pariwisata p 
                   LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                   WHERE p.id_pariwisata = '$view_id'";
    $view_result = mysqli_query($koneksi, $view_query);
    $modal_data = mysqli_fetch_assoc($view_result);
}

$jumlah_data = mysqli_num_rows($result);
function isFavorite($koneksi, $pariwisata_id, $user_id)
{
    if ($user_id == 0) return false;

    $check_query = "SELECT * FROM favorites 
                    WHERE id_user = '$user_id' 
                    AND id_pariwisata = '$pariwisata_id'";
    $check_result = mysqli_query($koneksi, $check_query);
    return mysqli_num_rows($check_result) > 0;
}

if (isset($_POST['action']) && $_POST['action'] == 'toggle_favorite') {
    header('Content-Type: application/json');

    if (!$is_logged_in) {
        echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu']);
        exit;
    }

    $pariwisata_id = mysqli_real_escape_string($koneksi, $_POST['pariwisata_id']);

    $is_fav = isFavorite($koneksi, $pariwisata_id, $user_id);

    if ($is_fav) {
        $delete_query = "DELETE FROM favorites 
                        WHERE id_user = '$user_id' 
                        AND id_pariwisata = '$pariwisata_id'";
        if (mysqli_query($koneksi, $delete_query)) {
            echo json_encode(['status' => 'success', 'action' => 'removed']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus favorite']);
        }
    } else {
        $insert_query = "INSERT INTO favorites (id_user, id_pariwisata, created_at) 
                        VALUES ('$user_id', '$pariwisata_id', NOW())";
        if (mysqli_query($koneksi, $insert_query)) {
            echo json_encode(['status' => 'success', 'action' => 'added']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambah favorite']);
        }
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kearifan Lokal - Jelajahi Wisata Impian</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="pariwisata.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            background: white;
            border-radius: 12px;
            z-index: 1001;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: modalFadeIn 0.3s ease-out;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            animation: overlayFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        @keyframes overlayFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            max-height: 85vh;
            overflow-y: auto;
            padding: 20px;
        }

        .modal-header {
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .close-btn {
            font-size: 28px;
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            padding: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #333;
            background: #f5f5f5;
            border-radius: 50%;
        }

        .modal-info {
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .modal-info h3 {
            margin: 0 0 5px 0;
            color: #333;
            font-size: 16px;
        }

        .modal-info p {
            margin: 0;
            color: #555;
        }

        .description-title {
            margin-top: 20px;
            color: #333;
            font-size: 18px;
        }

        .description-text {
            line-height: 1.6;
            color: #555;
            margin-top: 10px;
        }

        /* Favorite Button Styles */
        .favorite-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .favorite-btn:hover {
            background: white;
            transform: scale(1.1);
        }

        .favorite-btn i {
            font-size: 20px;
            color: #ccc;
            transition: color 0.3s ease;
        }

        .favorite-btn.active i {
            color: #ff4757;
        }

        .favorite-btn.loading i {
            animation: spin 1s linear infinite;
        }

        .card-image {
            position: relative;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Modal Favorite Button */
        .modal-favorite-btn {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            margin-right: 10px;
        }

        .modal-favorite-btn:hover {
            background: white;
            transform: scale(1.1);
        }

        .modal-favorite-btn i {
            font-size: 22px;
            color: #ccc;
            transition: color 0.3s ease;
        }

        .modal-favorite-btn.active i {
            color: #ff4757;
        }

        .modal-favorite-btn.loading i {
            animation: spin 1s linear infinite;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 2000;
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(150%);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.error {
            background: #ff4757;
        }

        .notification i {
            font-size: 20px;
        }

        /* Login Status */
        .login-status {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #4CAF50;
            color: white;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-icon {
            position: relative;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .modal {
                width: 95%;
                max-height: 95vh;
            }

            .modal-header {
                flex-wrap: wrap;
            }

            .modal-favorite-btn {
                order: 2;
                margin-right: 0;
                margin-left: 10px;
            }

            .close-btn {
                order: 3;
            }

            .modal-title {
                order: 1;
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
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
                <a href="pariwisata.php" class="nav-link active">Destinasi</a>
                <a href="favorite.php" class="nav-link">Favorit</a>
            </nav>
            <div class="header-actions">
                <form method="GET" action="" class="search-form">
                    <input type="text" class="search-box" name="search" placeholder="Cari destinasi..."
                        value="<?php echo htmlspecialchars($search_filter); ?>">
                    <button type="submit" class="search-btn">🔍</button>

                </form>
                <span class="profile-icon">
                    <a href="<?php echo $is_logged_in ? '../login/profile.php' : '../login/login.php'; ?>">👤</a>
                    <?php if ($is_logged_in): ?>
                        <span class="login-status"></span>
                    <?php endif; ?>
                </span>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>

            </div>
        </div>
    </header>

    <!-- Notification -->
    <div id="notification" class="notification">
        <i id="notification-icon"></i>
        <span id="notification-text"></span>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">KEARIFAN LOKAL</h1>
            <p class="hero-subtitle">Temukan Wisata Impian</p>
            <p class="hero-info"><?php echo $jumlah_data; ?> destinasi wisata tersedia</p>
        </div>
    </section>

    <!-- Filter Tags -->
    <section class="filter-section">
        <div class="container">
            <h2 class="filter-title">Temukan Wisata Impian</h2>
            <div class="filter-tags">
                <a href="pariwisata.php" class="tag-btn <?php echo empty($kategori_filter) ? 'active' : ''; ?>">Semua</a>
                <?php
                mysqli_data_seek($kategori_result, 0);
                while ($kategori = mysqli_fetch_assoc($kategori_result)):
                ?>
                    <a href="pariwisata.php?kategori=<?php echo $kategori['id_kategori']; ?>"
                        class="tag-btn <?php echo ($kategori_filter == $kategori['id_kategori']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
            <p class="filter-info">Menampilkan <?php echo $jumlah_data; ?> destinasi wisata</p>
        </div>
    </section>

    <!-- Destinations Section -->
    <section class="destinations">
        <div class="container">
            <?php if ($jumlah_data > 0): ?>
                <div class="cards-grid">
                    <?php
                    mysqli_data_seek($result, 0);
                    while ($row = mysqli_fetch_assoc($result)):
                        $is_fav = isFavorite($koneksi, $row['id_pariwisata'], $user_id);
                    ?>
                        <div class="card">
                            <div class="card-image">
                                <?php if (!empty($row['foto'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($row['foto']); ?>"
                                        alt="<?php echo htmlspecialchars($row['nama_pariwisata']); ?>"
                                        loading="lazy">
                                <?php else: ?>
                                    <img src="../img/default-wisata.jpg" alt="Default Image" loading="lazy">
                                <?php endif; ?>
                                <!-- Tombol Favorite -->
                                <button class="favorite-btn <?php echo $is_fav ? 'active' : ''; ?>"
                                    data-pariwisata-id="<?php echo $row['id_pariwisata']; ?>"
                                    onclick="toggleFavorite(this, <?php echo $row['id_pariwisata']; ?>)">
                                    <i class="<?php echo $is_fav ? 'fas' : 'far'; ?> fa-heart"></i>
                                </button>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title"><?php echo htmlspecialchars($row['nama_pariwisata']); ?></h3>
                                <span class="card-category"><?php echo htmlspecialchars($row['nama_kategori']); ?></span>
                                <p class="card-description">
                                    <?php
                                    $deskripsi = strip_tags($row['deskripsi_lengkap']);
                                    echo strlen($deskripsi) > 100 ? substr($deskripsi, 0, 100) . '...' : $deskripsi;
                                    ?>
                                </p>
                                <div class="card-info">
                                    <span class="card-price">Rp <?php echo number_format($row['harga_pariwisata'], 0, ',', '.'); ?></span>
                                    <span class="card-location">📍 <?php echo substr($row['alamat'], 0, 30); ?>...</span>
                                </div>
                                <button class="btn-visit" onclick="bukaModal(<?php echo $row['id_pariwisata']; ?>)">
                                    Kunjungi
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <h3>Belum ada data pariwisata</h3>
                    <p><?php echo !empty($search_filter) ? 'Tidak ada hasil untuk "' . htmlspecialchars($search_filter) . '"' : 'Admin belum menambahkan data pariwisata.'; ?></p>
                    <?php if (!empty($search_filter)): ?>
                        <a href="pariwisata.php" class="btn-explore">Lihat Semua Destinasi</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Modal Popup -->
    <div id="modal-overlay" class="modal-overlay" onclick="tutupModal()"></div>

    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modal-title">
                    <?php echo $modal_data ? htmlspecialchars($modal_data['nama_pariwisata']) : 'Destinasi Wisata'; ?>
                </h2>
                <div class="modal-header-buttons">
                    <?php if ($modal_data):
                        $is_modal_fav = isFavorite($koneksi, $modal_data['id_pariwisata'], $user_id);
                    ?>
                        <button class="modal-favorite-btn <?php echo $is_modal_fav ? 'active' : ''; ?>"
                            data-pariwisata-id="<?php echo $modal_data['id_pariwisata']; ?>"
                            onclick="toggleFavorite(this, <?php echo $modal_data['id_pariwisata']; ?>)">
                            <i class="<?php echo $is_modal_fav ? 'fas' : 'far'; ?> fa-heart"></i>
                        </button>
                    <?php endif; ?>
                    <button class="close-btn" onclick="tutupModal()">&times;</button>
                </div>
            </div>

            <?php if ($modal_data): ?>
                <img id="modal-image"
                    src="<?php echo !empty($modal_data['foto']) ? '../uploads/' . htmlspecialchars($modal_data['foto']) : '../img/default-wisata.jpg'; ?>"
                    alt="<?php echo htmlspecialchars($modal_data['nama_pariwisata']); ?>"
                    class="modal-image">

                <div class="modal-info">
                    <h3>📍 Lokasi</h3>
                    <p id="modal-lokasi"><?php echo htmlspecialchars($modal_data['alamat']); ?></p>
                </div>

                <div class="modal-info">
                    <h3>💰 Harga Tiket</h3>
                    <p id="modal-harga">Rp <?php echo number_format($modal_data['harga_pariwisata'], 0, ',', '.'); ?></p>
                </div>

                <div class="modal-info">
                    <h3>⏰ Jam Operasional</h3>
                    <p id="modal-jam"><?php echo htmlspecialchars($modal_data['jam_buka'] . ' - ' . $modal_data['jam_tutup']); ?></p>
                </div>

                <div class="modal-info">
                    <h3>🏷️ Kategori</h3>
                    <p id="modal-kategori"><?php echo htmlspecialchars($modal_data['nama_kategori']); ?></p>
                </div>

                <h3 class="description-title">Deskripsi Lengkap</h3>
                <p class="description-text" id="modal-deskripsi">
                    <?php echo nl2br(htmlspecialchars($modal_data['deskripsi_lengkap'])); ?>
                </p>

                <?php if (!empty($modal_data['tips_mengunjungi'])): ?>
                    <h3 class="description-title">Tips Mengunjungi</h3>
                    <p class="description-text" id="modal-tips">
                        <?php echo nl2br(htmlspecialchars($modal_data['tips_mengunjungi'])); ?>
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <div class="modal-info">
                    <p>Data tidak ditemukan. Silakan pilih destinasi lain.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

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

    <script>
        // Variabel global
        let isModalOpening = false;
        let isFavoriteProcessing = false;

        // Fungsi untuk menampilkan notifikasi
        function showNotification(message, isError = false) {
            const notification = document.getElementById('notification');
            const icon = document.getElementById('notification-icon');
            const text = document.getElementById('notification-text');

            notification.className = 'notification' + (isError ? ' error' : '');
            icon.className = isError ? 'fas fa-exclamation-circle' : 'fas fa-check-circle';
            text.textContent = message;

            notification.classList.add('show');

            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Fungsi untuk toggle favorite
        function toggleFavorite(button, pariwisataId) {
            if (isFavoriteProcessing) return;

            isFavoriteProcessing = true;
            button.classList.add('loading');

            // Kirim request AJAX
            const formData = new FormData();
            formData.append('action', 'toggle_favorite');
            formData.append('pariwisata_id', pariwisataId);

            fetch('pariwisata.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const isNowActive = !button.classList.contains('active');
                        const icon = button.querySelector('i');

                        if (isNowActive) {
                            button.classList.add('active');
                            icon.className = 'fas fa-heart';
                            showNotification('Ditambahkan ke favorit!');
                        } else {
                            button.classList.remove('active');
                            icon.className = 'far fa-heart';
                            showNotification('Dihapus dari favorit');
                        }

                        // Update semua tombol dengan ID yang sama
                        document.querySelectorAll(`button[data-pariwisata-id="${pariwisataId}"]`).forEach(btn => {
                            btn.className = button.className;
                            btn.querySelector('i').className = icon.className;
                        });
                    } else {
                        if (data.message === 'Silakan login terlebih dahulu') {
                            showNotification('Silakan login untuk menambahkan favorit', true);
                            setTimeout(() => {
                                window.location.href = '../login/login.php?redirect=' + encodeURIComponent(window.location.href);
                            }, 1500);
                        } else {
                            showNotification(data.message || 'Terjadi kesalahan', true);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan', true);
                })
                .finally(() => {
                    button.classList.remove('loading');
                    isFavoriteProcessing = false;
                });
        }

        // Fungsi untuk membuka modal
        function bukaModal(id) {
            if (isModalOpening) return;
            isModalOpening = true;

            window.location.href = 'pariwisata.php?view=' + id;
        }

        // Fungsi untuk menutup modal
        function tutupModal() {
            const modal = document.getElementById('modal');
            const overlay = document.getElementById('modal-overlay');

            modal.style.animation = 'modalFadeIn 0.3s ease-out reverse';
            overlay.style.animation = 'overlayFadeIn 0.3s ease-out reverse';

            setTimeout(() => {
                modal.style.display = 'none';
                overlay.style.display = 'none';
                modal.style.animation = '';
                overlay.style.animation = '';

                // Hapus parameter view dari URL tanpa reload
                if (window.history.replaceState) {
                    const url = new URL(window.location);
                    url.searchParams.delete('view');
                    window.history.replaceState({}, '', url);
                }

                isModalOpening = false;
                document.body.style.overflow = 'auto';
            }, 300);
        }

        // Inisialisasi saat halaman dimuat
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);

            // Buka modal jika ada parameter view
            if (urlParams.has('view')) {
                const modal = document.getElementById('modal');
                const overlay = document.getElementById('modal-overlay');

                modal.style.display = 'block';
                overlay.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }

            // Reset status
            isModalOpening = false;

            // Auto-hide notification setelah beberapa detik
            const notification = document.getElementById('notification');
            if (notification.classList.contains('show')) {
                setTimeout(() => {
                    notification.classList.remove('show');
                }, 3000);
            }
        };

        // Event listeners untuk keyboard dan klik
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupModal();
            }
        });

        document.getElementById('modal-overlay').addEventListener('click', function(event) {
            if (event.target === this) {
                tutupModal();
            }
        });

        // Cegah klik ganda pada tombol
        document.querySelectorAll('.btn-visit').forEach(button => {
            button.addEventListener('click', function() {
                setTimeout(() => {
                    this.blur();
                }, 300);
            });
        });
    </script>
</body>

</html>