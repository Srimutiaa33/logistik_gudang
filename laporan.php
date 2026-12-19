<?php
$pageTitle = 'Laporan';
require_once 'includes/header.php';
global $conn;

$awal = $_GET['awal'] ?? date('Y-m-01');
$akhir = $_GET['akhir'] ?? date('Y-m-d');

$sql = "
	SELECT 'Masuk' AS jenis, h.tanggal_masuk AS tanggal,
		   b.nama_barang, d.jumlah, u.nama AS pengguna
	FROM barang_masuk h
	JOIN detail_barang_masuk d ON h.id_masuk = d.id_masuk
	JOIN barang b ON d.id_barang = b.id_barang
	JOIN users u ON h.id_user = u.id_user
	WHERE h.tanggal_masuk BETWEEN ? AND ?

	UNION ALL

	SELECT 'Keluar' AS jenis, h.tanggal_keluar AS tanggal,
		   b.nama_barang, d.jumlah, u.nama AS pengguna
	FROM barang_keluar h
	JOIN detail_barang_keluar d ON h.id_keluar = d.id_keluar
	JOIN barang b ON d.id_barang = b.id_barang
	JOIN users u ON h.id_user = u.id_user
	WHERE h.tanggal_keluar BETWEEN ? AND ?

	ORDER BY tanggal DESC
";
$st = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($st, 'ssss', $awal, $akhir, $awal, $akhir);
mysqli_stmt_execute($st);
$res = mysqli_stmt_get_result($st);
?>

<div class="panel">
	<div class="toolbar">
		<div>
			<h3>Filter Periode Laporan</h3>
			<span class="small-text">Pilih rentang tanggal transaksi.</span>
		</div>
		<button class="btn secondary" onclick="window.print()">🖨 Cetak Laporan</button>
	</div>
	<form method="get" class="form-grid">
		<div class="field">
			<label>Dari Tanggal</label>
			<input type="date" name="awal" value="<?= e($awal) ?>">
		</div>
		<div class="field">
			<label>Sampai Tanggal</label>
			<input type="date" name="akhir" value="<?= e($akhir) ?>">
		</div>
		<div class="field">
			<button class="btn primary">Tampilkan Laporan</button>
		</div>
	</form>
</div>

<div class="panel">
	<div class="panel-head">
		<h3>Riwayat Transaksi</h3>
		<span class="small-text"><?= e($awal) ?> sampai <?= e($akhir) ?></span>
	</div>
	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Tanggal</th>
					<th>Jenis</th>
					<th>Nama Barang</th>
					<th>Jumlah</th>
					<th>Dicatat Oleh</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($res && mysqli_num_rows($res)): ?>
					<?php while ($r = mysqli_fetch_assoc($res)): ?>
						<tr>
							<td><?= $r['tanggal'] ?></td>
							<td>
								<span class="badge <?= $r['jenis'] === 'Masuk' ? 'green' : 'orange' ?>">
									<?= $r['jenis'] ?>
								</span>
							</td>
							<td><?= e($r['nama_barang']) ?></td>
							<td><?= $r['jumlah'] ?></td>
							<td><?= e($r['pengguna']) ?></td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="5" class="empty">Tidak ada transaksi pada periode ini.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<style>
	@media print {
		.sidebar,
		.topbar,
		.footer,
		.btn,
		form,
		.menu-toggle {
			display: none !important;
		}

		.main-area {
			margin: 0;
		}

		.content {
			padding: 0;
		}

		.panel {
			box-shadow: none;
			border: 0;
		}
	}
</style>

<?php require_once 'includes/footer.php'; ?>
