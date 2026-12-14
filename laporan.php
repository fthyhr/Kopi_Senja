<?php
include 'koneksi.php';
require_once 'auth.php';
cek_role(['owner']);
include 'header.php';

$tahun_pilih = isset($_GET['tahun']) ? (int) $_GET['tahun'] : date('Y');

$nama_bulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$query_laporan = mysqli_query($conn, "
    SELECT 
        MONTH(t.tanggal_transaksi) AS bulan,
        COUNT(DISTINCT t.id) AS jumlah_transaksi,
        COALESCE(SUM(d.jumlah), 0) AS total_item,
        COALESCE(SUM(d.subtotal), 0) AS total_pendapatan
    FROM transaksi t
    LEFT JOIN detail_transaksis d ON t.id = d.transaksi_id
    WHERE YEAR(t.tanggal_transaksi) = $tahun_pilih
    GROUP BY MONTH(t.tanggal_transaksi)
    ORDER BY bulan ASC
");
?>

<style>
    .print-only-kop {
        display: none;
    }

    .tabel-laporan {
        border-collapse: collapse;
        width: 100%;
    }
    .tabel-laporan th {
        background-color: #1e293b;
        color: #ffffff;
        border: 1px solid #1e293b;
        padding: 11px 12px;
        font-weight: 700;
    }
    .tabel-laporan td {
        border: 1px solid #cbd5e1;
        padding: 10px 12px;
        color: #111827;
    }
    .tabel-laporan tr.total-row td {
        background-color: #e2e8f0;
        color: #0f172a;
        font-weight: 700;
        border-top: 2px solid #1e293b;
    }

    @media print {
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .print-only-kop {
            display: block;
            margin-bottom: 16px;
        }
        .kop-laporan {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 2px solid #000000;
        }
        .kop-kiri {
            min-width: 80px;
        }
        .kop-logo {
            width: 56px;
            height: 56px;
            object-fit: contain;
        }
        .kop-tengah {
            text-align: center;
            flex: 1;
        }
        .kop-brand {
            font-size: 15px;
            font-weight: 700;
            color: #000000;
        }
        .kop-judul {
            font-size: 18px;
            font-weight: 700;
            color: #000000;
            margin: 2px 0;
        }
        .kop-sub {
            font-size: 12px;
            color: #222222;
        }
        .kop-kanan {
            text-align: right;
            font-size: 12px;
            color: #000000;
            min-width: 130px;
        }
        .kop-kanan strong {
            display: block;
            font-size: 13px;
            margin-top: 2px;
        }
        .tabel-laporan th {
            background-color: #111827 !important;
            color: #ffffff !important;
            border: 1px solid #111827 !important;
        }
        .tabel-laporan td {
            border: 1px solid #475569 !important;
            color: #000000 !important;
        }
        .tabel-laporan tr.total-row td {
            background-color: #e5e7eb !important;
            color: #000000 !important;
            border-top: 2px solid #000000 !important;
        }
        .print-footer-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #000000;
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px solid #475569;
        }
    }
</style>

<div class="card">
    <div class="card-header no-print">
        <h2>Laporan Rekap Penjualan Bulanan (Tahun <?= $tahun_pilih ?>)</h2>
        <button onclick="window.print()" class="btn btn-dark">Cetak Laporan</button>
    </div>

    <!-- Kop khusus saat dokumen dicetak -->
    <div class="print-only-kop">
        <div class="kop-laporan">
            <div class="kop-kiri">
                <img src="logo-kopi.png" alt="Logo Kopi Senja" class="kop-logo" onerror="this.style.display='none'">
            </div>
            <div class="kop-tengah">
                <div class="kop-brand">Kopi Senja</div>
                <div class="kop-judul">Laporan Penjualan Tahunan</div>
                <div class="kop-sub">Rekapitulasi Transaksi &amp; Pendapatan Bulanan</div>
            </div>
            <div class="kop-kanan">
                <span>Periode Tahun</span>
                <strong>01/01/<?= $tahun_pilih ?> s/d 31/12/<?= $tahun_pilih ?></strong>
            </div>
        </div>
    </div>

    <form method="GET" class="filter-box no-print">
        <label for="tahun">Pilih Tahun:</label>
        <select name="tahun" id="tahun">
            <?php for ($y = 2024; $y <= 2028; $y++): ?>
                <option value="<?= $y ?>" <?= $y == $tahun_pilih ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="btn btn-light">Tampilkan</button>
    </form>

    <table class="tabel-laporan">
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th>Bulan</th>
                <th class="text-center">Jumlah Transaksi</th>
                <th class="text-center">Total Item Terjual</th>
                <th class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $grand_transaksi = 0;
            $grand_item = 0;
            $grand_pendapatan = 0;

            if (mysqli_num_rows($query_laporan) == 0): ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data penjualan pada tahun <?= $tahun_pilih ?>.</td>
                </tr>
            <?php else: 
                while ($row = mysqli_fetch_assoc($query_laporan)):
                    $grand_transaksi  += $row['jumlah_transaksi'];
                    $grand_item       += $row['total_item'];
                    $grand_pendapatan += $row['total_pendapatan'];
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $nama_bulan[(int)$row['bulan']] ?></td>
                    <td class="text-center"><?= $row['jumlah_transaksi'] ?></td>
                    <td class="text-center"><?= $row['total_item'] ?> pcs</td>
                    <td class="text-right"><?= rupiah($row['total_pendapatan']) ?></td>
                </tr>
            <?php 
                endwhile;
            endif; 
            ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                <td class="text-center"><?= $grand_transaksi ?></td>
                <td class="text-center"><?= $grand_item ?> pcs</td>
                <td class="text-right"><?= rupiah($grand_pendapatan) ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Info bawah saat dicetak -->
    <div class="print-only-kop">
        <div class="print-footer-info">
            <span>Kedai Kopi Senja</span>
            <span>Dicetak pada: <?= date('d/m/Y H:i') ?> WIB</span>
        </div>
    </div>
</div>

</div></body></html>