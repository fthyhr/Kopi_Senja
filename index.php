<?php
include 'koneksi.php';
include 'header.php';

// Ambil semua menu untuk dropdown
$menus_result = mysqli_query($conn, "SELECT * FROM menus ORDER BY kategori, nama_menu ASC");
$menus = [];
while ($row = mysqli_fetch_assoc($menus_result)) {
    $menus[] = $row;
}

// Generate Kode Transaksi Otomatis (Contoh: KKS-20261207-001)
$today = date('Ymd');
$q_kode = mysqli_query($conn, "SELECT kode_transaksi FROM transaksi WHERE kode_transaksi LIKE 'KKS-$today-%' ORDER BY id DESC LIMIT 1");
if (mysqli_num_rows($q_kode) > 0) {
    $last_kode = mysqli_fetch_assoc($q_kode)['kode_transaksi'];
    $last_num = (int) substr($last_kode, -3);
    $next_num = str_pad($last_num + 1, 3, '0', STR_PAD_LEFT);
} else {
    $next_num = "001";
}
$kode_otomatis = "KKS-$today-$next_num";
$nama_kasir = $_SESSION['nama_lengkap'] ?? 'Kasir';
?>

<div class="card">
    <div class="card-header">
        <h2>Form Transaksi Kasir</h2>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="proses_transaksi.php" method="POST">
        <div class="filter-box">
            <div>
                <label><strong>Kode Transaksi:</strong></label><br>
                <input type="text" name="kode_transaksi" value="<?= $kode_otomatis ?>" readonly style="background:#e4e4e7; width: 180px;">
            </div>
            <div>
                <label><strong>Petugas Kasir:</strong></label><br>
                <input type="text" value="<?= htmlspecialchars($nama_kasir) ?>" readonly style="background:#e4e4e7; width: 185px;">
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label><strong>Nama Pelanggan:</strong></label><br>
                <input type="text" name="nama_pelanggan" placeholder="Masukkan nama pelanggan..." required style="width: 100%; max-width: 300px;">
            </div>
        </div>

        <table id="tabel-item">
            <thead>
                <tr>
                    <th style="width: 44%;">Pilih Menu</th>
                    <th style="width: 16%;">Harga Satuan</th>
                    <th style="width: 13%;">Jumlah</th>
                    <th style="width: 19%;">Subtotal</th>
                    <th style="width: 8%;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="keranjang-body">
                <!-- Baris pertama -->
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img class="preview-menu" src="" alt="" style="display: none; width: 42px; height: 42px; object-fit: cover; border-radius: 5px; border: 1px solid #d4d4d8; flex-shrink: 0;">
                            <select name="menu_id[]" class="select-menu" required onchange="hitungBaris(this)" style="width: 100%;">
                                <option value="" data-harga="0" data-gambar="">-- Pilih Menu --</option>
                                <?php foreach ($menus as $m): ?>
                                    <?php
                                    $img_url = (!empty($m['gambar']) && file_exists(__DIR__ . '/uploads/menu/' . $m['gambar']))
                                        ? 'uploads/menu/' . $m['gambar']
                                        : '';
                                    ?>
                                    <option value="<?= $m['id'] ?>" data-harga="<?= $m['harga'] ?>" data-gambar="<?= htmlspecialchars($img_url) ?>">
                                        <?= htmlspecialchars($m['nama_menu']) ?> (Stok: <?= $m['stok'] ?>) - <?= rupiah($m['harga']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </td>
                    <td><input type="text" class="harga-tampil" value="Rp 0" readonly style="width:100%; background:#f4f4f5;"></td>
                    <td><input type="number" name="jumlah[]" class="input-jumlah" value="1" min="1" required oninput="hitungBaris(this)" style="width:100%;"></td>
                    <td>
                        <input type="text" class="subtotal-tampil" value="Rp 0" readonly style="width:100%; background:#f4f4f5;">
                        <input type="hidden" class="subtotal-angka" value="0">
                    </td>
                    <td class="text-center"><button type="button" class="btn btn-danger" onclick="hapusBaris(this)">X</button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right">TOTAL BAYAR :</td>
                    <td colspan="2" id="total-bayar-tampil" style="font-size: 16px;">Rp 0</td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 15px; display: flex; justify-content: space-between;">
            <button type="button" class="btn btn-light" onclick="tambahBaris()">+ Tambah Item</button>
            <button type="submit" class="btn btn-dark">Simpan &amp; Proses Transaksi</button>
        </div>
    </form>
</div>

<script>
const opsiMenuHTML = `
    <option value="" data-harga="0" data-gambar="">-- Pilih Menu --</option>
    <?php foreach ($menus as $m): ?>
        <?php
        $img_url = (!empty($m['gambar']) && file_exists(__DIR__ . '/uploads/menu/' . $m['gambar']))
            ? 'uploads/menu/' . $m['gambar']
            : '';
        ?>
        <option value="<?= $m['id'] ?>" data-harga="<?= $m['harga'] ?>" data-gambar="<?= htmlspecialchars($img_url) ?>">
            <?= htmlspecialchars($m['nama_menu']) ?> (Stok: <?= $m['stok'] ?>) - <?= rupiah($m['harga']) ?>
        </option>
    <?php endforeach; ?>
`;

function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}

function tambahBaris() {
    const tbody = document.getElementById('keranjang-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <div style="display: flex; align-items: center; gap: 10px;">
                <img class="preview-menu" src="" alt="" style="display: none; width: 42px; height: 42px; object-fit: cover; border-radius: 5px; border: 1px solid #d4d4d8; flex-shrink: 0;">
                <select name="menu_id[]" class="select-menu" required onchange="hitungBaris(this)" style="width: 100%;">
                    ${opsiMenuHTML}
                </select>
            </div>
        </td>
        <td><input type="text" class="harga-tampil" value="Rp 0" readonly style="width:100%; background:#f4f4f5;"></td>
        <td><input type="number" name="jumlah[]" class="input-jumlah" value="1" min="1" required oninput="hitungBaris(this)" style="width:100%;"></td>
        <td>
            <input type="text" class="subtotal-tampil" value="Rp 0" readonly style="width:100%; background:#f4f4f5;">
            <input type="hidden" class="subtotal-angka" value="0">
        </td>
        <td class="text-center"><button type="button" class="btn btn-danger" onclick="hapusBaris(this)">X</button></td>
    `;
    tbody.appendChild(tr);
}

function hapusBaris(btn) {
    const tbody = document.getElementById('keranjang-body');
    if (tbody.rows.length > 1) {
        btn.closest('tr').remove();
        hitungTotalKeseluruhan();
    } else {
        alert("Minimal harus ada 1 item pesanan!");
    }
}

function hitungBaris(el) {
    const tr = el.closest('tr');
    const select = tr.querySelector('.select-menu');
    const selectedOption = select.options[select.selectedIndex];
    const harga = parseInt(selectedOption.getAttribute('data-harga')) || 0;
    const gambar = selectedOption.getAttribute('data-gambar') || '';
    const jumlah = parseInt(tr.querySelector('.input-jumlah').value) || 0;
    const subtotal = harga * jumlah;

    const imgEl = tr.querySelector('.preview-menu');
    if (gambar) {
        imgEl.src = gambar;
        imgEl.style.display = 'block';
    } else {
        imgEl.src = '';
        imgEl.style.display = 'none';
    }

    tr.querySelector('.harga-tampil').value = formatRupiah(harga);
    tr.querySelector('.subtotal-tampil').value = formatRupiah(subtotal);
    tr.querySelector('.subtotal-angka').value = subtotal;

    hitungTotalKeseluruhan();
}

function hitungTotalKeseluruhan() {
    let total = 0;
    document.querySelectorAll('.subtotal-angka').forEach(input => {
        total += parseInt(input.value) || 0;
    });
    document.getElementById('total-bayar-tampil').innerText = formatRupiah(total);
}
</script>

</div></body></html>