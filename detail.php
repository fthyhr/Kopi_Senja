<?php
include 'koneksi.php';
require_once 'auth.php';
cek_login();
include 'header.php';

$id = (int) ($_GET['id'] ?? 0);
$trx = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT t.*, u.nama_lengkap AS nama_kasir
    FROM transaksi t
    LEFT JOIN users u ON t.user_id = u.id
    WHERE t.id = $id
"));

if (!$trx) {
    echo "<div class='card'><p>Data transaksi tidak ditemukan.</p></div></div></body></html>";
    exit;
}

$details_res = mysqli_query($conn, "
    SELECT d.*, m.nama_menu 
    FROM detail_transaksis d 
    JOIN menus m ON d.menu_id = m.id 
    WHERE d.transaksi_id = $id
    ORDER BY d.id ASC
");

$items = [];
$total_qty = 0;
while ($d = mysqli_fetch_assoc($details_res)) {
    $items[] = $d;
    $total_qty += (int) $d['jumlah'];
}

function angka_polos($angka) {
    return number_format((int) $angka, 0, ',', '.');
}
?>

<style>
    .struk-thermal-wrap {
        max-width: 340px;
        margin: 0 auto;
        background: #ffffff;
        color: #111827;
        padding: 22px 18px;
        border: 1px solid #d1d5db;
        font-family: "Courier New", Courier, monospace;
        font-size: 13px;
        line-height: 1.45;
        letter-spacing: 0.3px;
    }
    .th-center { text-align: center; }
    .th-logo {
        display: block;
        max-width: 110px;
        height: auto;
        margin: 0 auto 8px auto;
        filter: grayscale(100%) contrast(130%);
    }
    .th-title { font-size: 16px; font-weight: bold; margin-bottom: 4px; }
    .th-sub { font-size: 12px; color: #374151; }
    .th-line { border-top: 1px dashed #6b7280; margin: 12px 0; }
    .th-row { display: flex; justify-content: space-between; gap: 10px; }
    .th-item { margin-bottom: 8px; }
    .th-item:last-child { margin-bottom: 0; }
    .th-item-name { font-weight: bold; }
    .th-total-main { font-weight: bold; font-size: 14px; }
    .th-footer { text-align: center; margin-top: 14px; font-size: 12px; }
    .aksi-atas { max-width: 340px; margin: 0 auto 14px auto; display: flex; justify-content: space-between; gap: 10px; }

    @media print {
        .struk-thermal-wrap {
            max-width: 100%;
            width: 100%;
            border: none;
            padding: 0;
        }
    }
</style>

<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success no-print" style="max-width: 340px; margin: 0 auto 14px auto;">
        Transaksi berhasil disimpan dan stok telah diperbarui!
    </div>
<?php endif; ?>

<div class="aksi-atas no-print">
    <a href="riwayat.php" class="btn btn-light">Kembali</a>
    <button onclick="window.print()" class="btn btn-dark">Cetak Struk</button>
</div>

<div class="struk-thermal-wrap">
    <div class="th-center">
        <img src="logo-kopi.png" alt="Logo Kopi Senja" class="th-logo" onerror="this.style.display='none'">
        <div class="th-title">Kedai Kopi Senja</div>
        <div class="th-sub">Jl. Senja Utama No. 12</div>
        <div class="th-sub">Tangerang</div>
    </div>

    <div class="th-line"></div>

    <div>
        <div class="th-row">
            <span><?= date('Y-m-d', strtotime($trx['tanggal_transaksi'])) ?></span>
            <span><?= date('H:i:s', strtotime($trx['tanggal_transaksi'])) ?></span>
        </div>
        <div>No. <?= htmlspecialchars($trx['kode_transaksi']) ?></div>
        <div>Kasir: <?= htmlspecialchars($trx['nama_kasir'] ?? '-') ?></div>
        <div>Plg: <?= htmlspecialchars($trx['nama_pelanggan']) ?></div>
    </div>

    <div class="th-line"></div>

    <div>
        <?php foreach ($items as $index => $item): ?>
            <div class="th-item">
                <div class="th-item-name"><?= ($index + 1) ?>. <?= htmlspecialchars($item['nama_menu']) ?></div>
                <div class="th-row">
                    <span><?= $item['jumlah'] ?> x <?= angka_polos($item['harga_satuan']) ?></span>
                    <span><?= angka_polos($item['subtotal']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="th-line"></div>

    <div>
        <div>Total QTY : <?= $total_qty ?></div>
        <div class="th-row th-total-main" style="margin-top: 6px;">
            <span>Total</span>
            <span><?= rupiah($trx['total_bayar']) ?></span>
        </div>
    </div>

    <div class="th-line"></div>

    <div class="th-footer">
        <div>Terimakasih telah berbelanja di</div>
        <div>Kedai Kopi Senja</div>
    </div>
</div>

</div></body></html>