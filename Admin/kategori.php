<?php

include '../koneksi/koneksi.php';




if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create'])) {
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
        $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";

        if (mysqli_query($koneksi, $query)) {
            $success = "Kategori berhasil ditambahkan!";
        }
    }

    if (isset($_POST['update'])) {
        $id = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
        $query = "UPDATE kategori SET nama_kategori = '$nama' WHERE id_kategori = '$id'";

        if (mysqli_query($koneksi, $query)) {
            $success = "Kategori berhasil diupdate!";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['delete']);
    $query = "DELETE FROM kategori WHERE id_kategori = '$id'";

    if (mysqli_query($koneksi, $query)) {
        $success = "Kategori berhasil dihapus!";
    }
}

$result = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $edit_result = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori = '$edit_id'");
    $edit_data = mysqli_fetch_assoc($edit_result);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dashboard">
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-compass"></i> Admin Pariwisata</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="pariwisata.php" class="menu-item ">
                <i class="fas fa-landmark"></i> Data Pariwisata
            </a>
            <a href="kategori.php" class="menu-item active">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-header">
            <h1>Data Kategori</h1>

        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title"><?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Kategori</h2>
            </div>

            <form method="POST" action="" class="modal-body">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_kategori" value="<?php echo $edit_data['id_kategori']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori"
                        value="<?php echo $edit_data ? $edit_data['nama_kategori'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <button type="submit" name="<?php echo $edit_data ? 'update' : 'create'; ?>"
                        class="btn-login">
                        <?php echo $edit_data ? 'Update' : 'Simpan'; ?>
                    </button>

                    <?php if ($edit_data): ?>
                        <a href="kategori.php" class="btn-logout">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Data Table -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Daftar Kategori</h2>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['nama_kategori']; ?></td>
                            <td>
                                <a href="?edit=<?php echo $row['id_kategori']; ?>"
                                    class="btn-action btn-edit">Edit</a>
                                <a href="?delete=<?php echo $row['id_kategori']; ?>"
                                    class="btn-action btn-delete"
                                    onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>