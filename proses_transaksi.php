<?php
include 'koneksi.php';
require_once 'auth.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$user_id        = (int) ($_SESSION['user_id'] ?? 0);
$kode_transaksi = mysqli_real_escape_string($conn, $_POST['kode_transaksi']);
$nama_pelanggan = mysqli_real_escape_string($conn, trim($_POST['nama_pelanggan']));
$menu_ids       = $_POST['menu_id'] ?? [];
$jumlahs        = $_POST['jumlah'] ?? [];

if (empty($nama_pelanggan) || count($menu_ids) === 0) {
    header("Location: index.php?error=" . urlencode("Data pelanggan dan item pesanan wajib diisi!"));
    exit;
}

// Gabungkan jumlah jika kasir memilih menu yang sama di 2 baris berbeda
$pesanan_gabung = [];
for ($i = 0; $i < count($menu_ids); $i++) {
    $m_id = (int) $menu_ids[$i];
    $qty  = (int) $jumlahs[$i];
    if ($m_id <= 0 || $qty <= 0) {
        header("Location: index.php?error=" . urlencode("Menu dan jumlah harus valid!"));
        exit;
    }
    if (!isset($pesanan_gabung[$m_id])) {
        $pesanan_gabung[$m_id] = 0;
    }
    $pesanan_gabung[$m_id] += $qty;
}

// Mulai Database Transaction agar aman jika terjadi error di tengah proses
mysqli_begin_transaction($conn);

try {
    $total_bayar = 0;
    $items_valid = [];

    // 1. VALIDASI STOK SELURUH ITEM DI SERVER SEBELUM MENYIMPAN
    foreach ($pesanan_gabung as $m_id => $qty_beli) {
        $q_menu = mysqli_query($conn, "SELECT * FROM menus WHERE id = $m_id FOR UPDATE");
        $menu   = mysqli_fetch_assoc($q_menu);

        if (!$menu) {
            throw new Exception("Menu tidak ditemukan.");
        }

        if ($qty_beli > $menu['stok']) {
            throw new Exception("Transaksi dibatalkan! Stok '{$menu['nama_menu']}' tidak mencukupi (Sisa stok: {$menu['stok']}, diminta: $qty_beli).");
        }

        $subtotal = $menu['harga'] * $qty_beli;
        $total_bayar += $subtotal;

        $items_valid[] = [
            'menu_id'      => $m_id,
            'harga_satuan' => $menu['harga'],
            'jumlah'       => $qty_beli,
            'subtotal'     => $subtotal
        ];
    }

    // 2. SIMPAN KE TABEL TRANSAKSI
    $user_sql = $user_id > 0 ? $user_id : "NULL";
    $sql_trx = "INSERT INTO transaksi (user_id, kode_transaksi, nama_pelanggan, total_bayar, tanggal_transaksi) 
                VALUES ($user_sql, '$kode_transaksi', '$nama_pelanggan', $total_bayar, NOW())";
    if (!mysqli_query($conn, $sql_trx)) {
        throw new Exception("Gagal menyimpan transaksi: " . mysqli_error($conn));
    }
    $transaksi_id = mysqli_insert_id($conn);

    // 3. SIMPAN KE DETAIL_TRANSAKSIS & KURANGI STOK DI MENUS
    foreach ($items_valid as $item) {
        $m_id     = $item['menu_id'];
        $harga    = $item['harga_satuan'];
        $qty      = $item['jumlah'];
        $subtotal = $item['subtotal'];

        $sql_detail = "INSERT INTO detail_transaksis (transaksi_id, menu_id, harga_satuan, jumlah, subtotal)
                       VALUES ($transaksi_id, $m_id, $harga, $qty, $subtotal)";
        if (!mysqli_query($conn, $sql_detail)) {
            throw new Exception("Gagal menyimpan detail transaksi.");
        }

        $sql_stok = "UPDATE menus SET stok = stok - $qty WHERE id = $m_id";
        if (!mysqli_query($conn, $sql_stok)) {
            throw new Exception("Gagal memperbarui stok menu.");
        }
    }

    // Commit semua perubahan
    mysqli_commit($conn);
    header("Location: detail.php?id=$transaksi_id&sukses=1");
    exit;

} catch (Exception $e) {
    // Batalkan semua query jika ada 1 saja error / stok kurang
    mysqli_rollback($conn);
    header("Location: index.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>