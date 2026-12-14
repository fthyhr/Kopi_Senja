<?php
include 'koneksi.php';
require_once 'auth.php';
cek_role(['admin', 'owner']);

$upload_dir = __DIR__ . '/uploads/menu/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

function upload_gambar_menu($file_input, $upload_dir) {
    if (empty($file_input['name']) || $file_input['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => null];
    }
    if ($file_input['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Gagal mengunggah gambar menu.'];
    }

    $max_size = 2 * 1024 * 1024; // 2 MB
    if ($file_input['size'] > $max_size) {
        return ['ok' => false, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }

    $ext = strtolower(pathinfo($file_input['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed_ext, true)) {
        return ['ok' => false, 'error' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
    }

    $new_name = 'menu_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($file_input['tmp_name'], $upload_dir . $new_name)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar ke folder uploads/menu/.'];
    }

    return ['ok' => true, 'filename' => $new_name];
}

// Proses Tambah Menu
if (isset($_POST['tambah'])) {
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama_menu'] ?? ''));
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? 'Kopi');
    $harga    = (int) ($_POST['harga'] ?? 0);
    $stok     = (int) ($_POST['stok'] ?? 0);

    $up = upload_gambar_menu($_FILES['gambar'] ?? [], $upload_dir);
    if (!$up['ok']) {
        header("Location: menu.php?err=" . urlencode($up['error']));
        exit;
    }

    $gambar_sql = $up['filename'] !== null ? "'" . mysqli_real_escape_string($conn, $up['filename']) . "'" : "NULL";

    mysqli_query($conn, "INSERT INTO menus (nama_menu, kategori, harga, stok, gambar) VALUES ('$nama', '$kategori', $harga, $stok, $gambar_sql)");
    header("Location: menu.php?msg=" . urlencode("Menu berhasil ditambahkan"));
    exit;
}

// Proses Update Menu
if (isset($_POST['update'])) {
    $id       = (int) ($_POST['id'] ?? 0);
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama_menu'] ?? ''));
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? 'Kopi');
    $harga    = (int) ($_POST['harga'] ?? 0);
    $stok     = (int) ($_POST['stok'] ?? 0);

    $lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM menus WHERE id = $id"));
    if (!$lama) {
        header("Location: menu.php?err=" . urlencode("Data menu tidak ditemukan"));
        exit;
    }

    $up = upload_gambar_menu($_FILES['gambar'] ?? [], $upload_dir);
    if (!$up['ok']) {
        header("Location: menu.php?err=" . urlencode($up['error']));
        exit;
    }

    $gambar_baru = $lama['gambar'];
    if ($up['filename'] !== null) {
        if (!empty($lama['gambar']) && file_exists($upload_dir . $lama['gambar'])) {
            @unlink($upload_dir . $lama['gambar']);
        }
        $gambar_baru = $up['filename'];
    }

    $gambar_sql = $gambar_baru !== null ? "'" . mysqli_real_escape_string($conn, $gambar_baru) . "'" : "NULL";

    mysqli_query($conn, "UPDATE menus SET nama_menu='$nama', kategori='$kategori', harga=$harga, stok=$stok, gambar=$gambar_sql WHERE id=$id");
    header("Location: menu.php?msg=" . urlencode("Menu berhasil diperbarui"));
    exit;
}

// Proses Hapus Menu
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM menus WHERE id = $id"));

    $del = @mysqli_query($conn, "DELETE FROM menus WHERE id=$id");
    if ($del) {
        if ($lama && !empty($lama['gambar']) && file_exists($upload_dir . $lama['gambar'])) {
            @unlink($upload_dir . $lama['gambar']);
        }
        header("Location: menu.php?msg=" . urlencode("Menu berhasil dihapus"));
    } else {
        header("Location: menu.php?err=" . urlencode("Menu tidak bisa dihapus karena sudah pernah masuk dalam riwayat transaksi"));
    }
    exit;
}

// Ambil data jika mode Edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit   = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menus WHERE id=$id_edit"));
}

include 'header.php';
$menus = mysqli_query($conn, "SELECT * FROM menus ORDER BY id DESC");
?>

<div class="card">
    <div class="card-header">
        <h2>Manajemen Menu Kedai Kopi Senja</h2>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_GET['err']) ?></div>
    <?php endif; ?>

    <!-- Form Tambah / Edit Menu -->
    <form method="POST" enctype="multipart/form-data" class="filter-box">
        <?php if ($edit_data): ?>
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
        <?php endif; ?>

        <input type="text" name="nama_menu" placeholder="Nama Menu" required value="<?= htmlspecialchars($edit_data['nama_menu'] ?? '') ?>" style="flex:1; min-width:170px;">
        
        <select name="kategori" required>
            <option value="Kopi" <?= ($edit_data['kategori'] ?? '') == 'Kopi' ? 'selected' : '' ?>>Kopi</option>
            <option value="Non-Kopi" <?= ($edit_data['kategori'] ?? '') == 'Non-Kopi' ? 'selected' : '' ?>>Non-Kopi</option>
            <option value="Makanan" <?= ($edit_data['kategori'] ?? '') == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
        </select>

        <input type="number" name="harga" placeholder="Harga (Rp)" min="0" required value="<?= $edit_data['harga'] ?? '' ?>" style="width:125px;">
        <input type="number" name="stok" placeholder="Stok" min="0" required value="<?= $edit_data['stok'] ?? '' ?>" style="width:95px;">
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" style="max-width:210px;">

        <?php if ($edit_data): ?>
            <button type="submit" name="update" class="btn btn-warning">Update Menu</button>
            <a href="menu.php" class="btn btn-light">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="btn btn-primary">+ Tambah Menu</button>
        <?php endif; ?>
    </form>

    <!-- Tabel Daftar Menu -->
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 75px;">Gambar</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th class="text-right">Harga</th>
                <th class="text-center">Sisa Stok</th>
                <th class="text-center" style="width: 160px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($menus)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if (!empty($row['gambar']) && file_exists($upload_dir . $row['gambar'])): ?>
                        <img src="uploads/menu/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_menu']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1;">
                    <?php else: ?>
                        <span style="font-size: 12px; color: #64748b;">-</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nama_menu']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td class="text-right"><?= rupiah($row['harga']) ?></td>
                <td class="text-center">
                    <strong style="color: <?= $row['stok'] <= 5 ? '#dc2626' : '#16a34a' ?>;">
                        <?= $row['stok'] ?>
                    </strong>
                </td>
                <td class="text-center">
                    <a href="menu.php?edit=<?= $row['id'] ?>" class="btn btn-warning" style="padding:5px 10px;">Edit</a>
                    <a href="menu.php?hapus=<?= $row['id'] ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Yakin hapus menu ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>