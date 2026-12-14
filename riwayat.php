<?php
include 'koneksi.php';
include 'header.php';

$transaksi = mysqli_query($conn, "
    SELECT t.*, u.nama_lengkap AS nama_kasir
    FROM transaksi t
    LEFT JOIN users u ON t.user_id = u.id
    ORDER BY t.tanggal_transaksi DESC, t.id DESC
");
?>

<div class="card">
    <div class="card-header">
        <h2>Riwayat Nota Transaksi</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Kode Transaksi</th>
                <th>Kasir</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Transaksi</th>
                <th class="text-right">Total Bayar</th>
                <th class="text-center" style="width: 130px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($transaksi) == 0): ?>
                <tr><td colspan="7" class="text-center">Belum ada transaksi.</td></tr>
            <?php else: ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($transaksi)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['kode_transaksi']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_kasir'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])) ?></td>
                    <td class="text-right"><?= rupiah($row['total_bayar']) ?></td>
                    <td class="text-center">
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-primary" style="padding:5px 10px;">Lihat Detail</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</div></body></html>