<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pariwisata</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-compass"></i> Admin Pariwisata</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="pariwisata.php" class="menu-item ">
                <i class="fas fa-landmark"></i> Data Pariwisata
            </a>
            <a href="kategori.php" class="menu-item ">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-header">
            <h1>Dashboard Admin</h1>
        </div>

        <!-- Stats Cards -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Statistik</h2>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <div class="stat-info">
                        <h3>156</h3>
                        <p>Total Destinasi</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>2,847</h3>
                        <p>Pengguna Aktif</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <h3>45,892</h3>
                        <p>Total Pengunjung</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>4.8</h3>
                        <p>Rating Rata-rata</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Destinations -->
            <div class="data-table-container">
                <div class="table-header">
                    <h2 class="table-title">Destinasi Terbaru</h2>
                    <a href="pariwisata.php" class="view-all">Lihat Semua</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Destinasi</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="destination-info">
                                    <div style="width: 40px; height: 40px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-right: 10px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <div>
                                        <strong>Pantai Kuta</strong>
                                        <small>Bali</small>
                                    </div>
                                </div>
                            </td>
                            <td>Pantai</td>
                            <td>10 Des 2024</td>
                            <td><span class="status active">Aktif</span></td>
                            <td>
                                <a href="pariwisata.php?edit=1" class="btn-action btn-edit">Edit</a>
                                <a href="pariwisata.php?delete=1" class="btn-action btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="destination-info">
                                    <div style="width: 40px; height: 40px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-right: 10px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <div>
                                        <strong>Gunung Bromo</strong>
                                        <small>Jawa Timur</small>
                                    </div>
                                </div>
                            </td>
                            <td>Gunung</td>
                            <td>9 Des 2024</td>
                            <td><span class="status active">Aktif</span></td>
                            <td>
                                <a href="pariwisata.php?edit=2" class="btn-action btn-edit">Edit</a>
                                <a href="pariwisata.php?delete=2" class="btn-action btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="destination-info">
                                    <div style="width: 40px; height: 40px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-right: 10px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <div>
                                        <strong>Candi Borobudur</strong>
                                        <small>Jawa Tengah</small>
                                    </div>
                                </div>
                            </td>
                            <td>Sejarah</td>
                            <td>8 Des 2024</td>
                            <td><span class="status pending">Pending</span></td>
                            <td>
                                <a href="pariwisata.php?edit=3" class="btn-action btn-edit">Edit</a>
                                <a href="pariwisata.php?delete=3" class="btn-action btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Quick Actions -->
            <div class="data-table-container">
                <div class="table-header">
                    <h2 class="table-title">Akses Cepat</h2>
                </div>
                <div class="quick-actions">
                    <a href="pariwisata.php" class="action-item">
                        <div class="action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span>Tambah Destinasi</span>
                    </a>
                    <a href="kategori.php" class="action-item">
                        <div class="action-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <span>Kelola Kategori</span>
                    </a>

                </div>
            </div>
        </div>
    </div>

    <script>
        // JavaScript sederhana
        document.addEventListener('DOMContentLoaded', function() {
            // Konfirmasi untuk tombol hapus
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Yakin hapus data ini?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>

</html>