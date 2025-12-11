<?php

include '../koneksi/koneksi.php';



// Create
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pariwisata']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga_pariwisata']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_lengkap']);
    $tips = mysqli_real_escape_string($koneksi, $_POST['tips_mengunjungi']);
    $jam_buka = mysqli_real_escape_string($koneksi, $_POST['jam_buka']);
    $jam_tutup = mysqli_real_escape_string($koneksi, $_POST['jam_tutup']);

    // Handle file upload
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
        $foto = basename($_FILES["foto"]["name"]);
    }

    $query = "INSERT INTO pariwisata (id_kategori, nama_pariwisata, foto, harga_pariwisata, 
              alamat, deskripsi_lengkap, tips_mengunjungi, jam_buka, jam_tutup) 
              VALUES ('$kategori','$nama', '$foto', '$harga', 
              '$alamat', '$deskripsi', '$tips', '$jam_buka', '$jam_tutup')";

    if (mysqli_query($koneksi, $query)) {
        $success = "Data pariwisata berhasil ditambahkan!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pariwisata']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pariwisata']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga_pariwisata']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_lengkap']);
    $tips = mysqli_real_escape_string($koneksi, $_POST['tips_mengunjungi']);
    $jam_buka = mysqli_real_escape_string($koneksi, $_POST['jam_buka']);
    $jam_tutup = mysqli_real_escape_string($koneksi, $_POST['jam_tutup']);

    $query = "UPDATE pariwisata SET 
              id_kategori = '$kategori',
              nama_pariwisata = '$nama',
              harga_pariwisata = '$harga',
              alamat = '$alamat',
              deskripsi_lengkap = '$deskripsi',
              tips_mengunjungi = '$tips',
              jam_buka = '$jam_buka',
              jam_tutup = '$jam_tutup'";

    // Handle file upload if new file uploaded
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
        $foto = basename($_FILES["foto"]["name"]);
        $query .= ", foto = '$foto'";
    }

    $query .= " WHERE id_pariwisata = '$id'";

    if (mysqli_query($koneksi, $query)) {
        $success = "Data pariwisata berhasil diupdate!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['delete']);
    $query = "DELETE FROM pariwisata WHERE id_pariwisata = '$id'";

    if (mysqli_query($koneksi, $query)) {
        $success = "Data pariwisata berhasil dihapus!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Get all pariwisata data
$query = "SELECT p.*, k.nama_kategori FROM pariwisata p 
          LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
          ORDER BY p.id_pariwisata DESC";
$result = mysqli_query($koneksi, $query);

// Get categories for dropdown
$kategori_result = mysqli_query($koneksi, "SELECT * FROM kategori");

// Get single data for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $edit_query = "SELECT * FROM pariwisata WHERE id_pariwisata = '$edit_id'";
    $edit_result = mysqli_query($koneksi, $edit_query);
    $edit_data = mysqli_fetch_assoc($edit_result);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pariwisata - Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-compass"></i> Admin Pariwisata</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="pariwisata.php" class="menu-item active">
                <i class="fas fa-landmark"></i> Data Pariwisata
            </a>
            <a href="kategori.php" class="menu-item">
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
            <h1>Data Pariwisata</h1>



        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title"><?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Data Pariwisata</h2>
            </div>

            <form method="POST" action="" enctype="multipart/form-data" class="modal-body">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_pariwisata" value="<?php echo $edit_data['id_pariwisata']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_pariwisata">Nama Pariwisata</label>
                    <input type="text" id="nama_pariwisata" name="nama_pariwisata"
                        value="<?php echo $edit_data ? $edit_data['nama_pariwisata'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php while ($kategori = mysqli_fetch_assoc($kategori_result)): ?>
                            <option value="<?php echo $kategori['id_kategori']; ?>"
                                <?php echo ($edit_data && $edit_data['id_kategori'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                                <?php echo $kategori['nama_kategori']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="harga_pariwisata">Harga</label>
                    <input type="number" id="harga_pariwisata" name="harga_pariwisata" step="0.01"
                        value="<?php echo $edit_data ? $edit_data['harga_pariwisata'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat"
                        value="<?php echo $edit_data ? $edit_data['alamat'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" id="foto" name="foto" accept="image/*">
                    <?php if ($edit_data && $edit_data['foto']): ?>
                        <p>Foto saat ini: <?php echo $edit_data['foto']; ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                    <textarea id="deskripsi_lengkap" name="deskripsi_lengkap" rows="3" required><?php
                                                                                                echo $edit_data ? $edit_data['deskripsi_lengkap'] : '';
                                                                                                ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tips_mengunjungi">Tips Mengunjungi</label>
                    <textarea id="tips_mengunjungi" name="tips_mengunjungi" rows="2" required><?php
                                                                                                echo $edit_data ? $edit_data['tips_mengunjungi'] : '';
                                                                                                ?></textarea>
                </div>

                <div class="form-group">
                    <label for="jam_buka">Jam Buka</label>
                    <input type="time" id="jam_buka" name="jam_buka"
                        value="<?php echo $edit_data ? $edit_data['jam_buka'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="jam_tutup">Jam Tutup</label>
                    <input type="time" id="jam_tutup" name="jam_tutup"
                        value="<?php echo $edit_data ? $edit_data['jam_tutup'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <button type="submit" name="<?php echo $edit_data ? 'update' : 'create'; ?>"
                        class="btn-login">
                        <?php echo $edit_data ? 'Update' : 'Simpan'; ?> Data
                    </button>

                    <?php if ($edit_data): ?>
                        <a href="pariwisata.php" class="btn-logout">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Data Table -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Daftar Pariwisata</h2>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Pariwisata</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    mysqli_data_seek($result, 0);
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <?php if ($row['foto']): ?>
                                    <img src="../uploads/<?php echo $row['foto']; ?>" alt="Foto" style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: #eee; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $row['nama_pariwisata']; ?></td>
                            <td><?php echo $row['nama_kategori']; ?></td>
                            <td>Rp <?php echo number_format($row['harga_pariwisata'], 0, ',', '.'); ?></td>
                            <td><?php echo substr($row['alamat'], 0, 30); ?>...</td>
                            <td>
                                <a href="?edit=<?php echo $row['id_pariwisata']; ?>"
                                    class="btn-action btn-edit">Edit</a>
                                <a href="?delete=<?php echo $row['id_pariwisata']; ?>"
                                    class="btn-action btn-delete"
                                    onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>