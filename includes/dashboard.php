<?php
require_once __DIR__ . '/header.php';

global $conn;

$jenis = jumlah('SELECT COUNT(*) FROM barang');
$stok = jumlah(
	'SELECT COALESCE(SUM(t.masuk - t.keluar), 0)
	FROM (
		SELECT
			b.id_barang,
			COALESCE((SELECT SUM(jumlah) FROM detail_barang_masuk WHERE id_barang = b.id_barang), 0) masuk,
			COALESCE((SELECT SUM(jumlah) FROM detail_barang_keluar WHERE id_barang = b.id_barang), 0) keluar
		FROM barang b
	) t'
);
$masuk = jumlah('SELECT COUNT(*) FROM barang_masuk');
$keluar = jumlah('SELECT COUNT(*) FROM barang_keluar');
$low = jumlah(
	'SELECT COUNT(*)
	FROM barang b
	WHERE (
		COALESCE((SELECT SUM(jumlah) FROM detail_barang_masuk WHERE id_barang = b.id_barang), 0)
		- COALESCE((SELECT SUM(jumlah) FROM detail_barang_keluar WHERE id_barang = b.id_barang), 0)
	) <= b.stok_minimum'
);

$sql = "
	SELECT
		bm.tanggal_masuk tanggal,
		'Barang Masuk' jenis,
		b.nama_barang,
		d.jumlah,
		u.nama pengguna
	FROM barang_masuk bm
	JOIN detail_barang_masuk d ON bm.id_masuk = d.id_masuk
	JOIN barang b ON d.id_barang = b.id_barang
	JOIN users u ON bm.id_user = u.id_user

	UNION ALL

	SELECT
		bk.tanggal_keluar,
		'Barang Keluar',
		b.nama_barang,
		d.jumlah,
		u.nama
	FROM barang_keluar bk
	JOIN detail_barang_keluar d ON bk.id_keluar = d.id_keluar
	JOIN barang b ON d.id_barang = b.id_barang
	JOIN users u ON bk.id_user = u.id_user

	ORDER BY tanggal DESC
	LIMIT 8
";
$recent = mysqli_query($conn, $sql);
?>

<div class="welcome">
	<div>
		<h2>Halo, <?= e($_SESSION['nama']) ?>! 👋</h2>
		<p>Berikut ringkasan aktivitas gudang CV Sumber Makmur.</p>
	</div>
	<div class="date-chip">📅 <?= date('d M Y') ?></div>
</div>

<div class="stats-grid">
	<div class="stat-card">
		<div class="stat-top">
			Jenis Barang <span class="stat-icon c-blue">📦</span>
		</div>
		<div class="stat-number"><?= $jenis ?></div>
		<div class="stat-note">Barang terdaftar</div>
	</div>
	<div class="stat-card">
		<div class="stat-top">
			Total Stok <span class="stat-icon c-green">▦</span>
		</div>
		<div class="stat-number"><?= rupiah($stok) ?></div>
		<div class="stat-note">Akumulasi jumlah semua satuan</div>
	</div>
	<div class="stat-card">
		<div class="stat-top">
			Transaksi Masuk <span class="stat-icon c-orange">↙</span>
		</div>
		<div class="stat-number"><?= $masuk ?></div>
		<div class="stat-note">Catatan penerimaan</div>
	</div>
	<div class="stat-card">
		<div class="stat-top">
			Transaksi Keluar <span class="stat-icon c-pink">↗</span>
		</div>
		<div class="stat-number"><?= $keluar ?></div>
		<div class="stat-note">Catatan pengeluaran</div>
	</div>
</div>

<div class="panel">
	<div class="panel-head">
		<div>
			<h3>Aktivitas Transaksi Terbaru</h3>
			<span class="small-text">Riwayat barang masuk dan keluar</span>
		</div>
		<a class="btn secondary" href="../laporan.php">Lihat Laporan →</a>
	</div>
	<div class="table-wrap">
		<table>
			<thead>
				<tr>
					<th>Tanggal</th>
					<th>Barang</th>
					<th>Jenis</th>
					<th>Jumlah</th>
					<th>Dicatat Oleh</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($recent && mysqli_num_rows($recent)): ?>
					<?php while ($r = mysqli_fetch_assoc($recent)): ?>
						<tr>
							<td><?= e($r['tanggal']) ?></td>
							<td><b><?= e($r['nama_barang']) ?></b></td>
							<td>
								<span class="badge <?= $r['jenis'] === 'Barang Masuk' ? 'green' : 'orange' ?>">
									<?= e($r['jenis']) ?>
								</span>
							</td>
							<td><?= e($r['jumlah']) ?></td>
							<td><?= e($r['pengguna']) ?></td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="5" class="empty">Belum ada transaksi.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<div class="panel">
	<div class="panel-head">
		<h3>Perhatian Stok Minimum</h3>
		<span class="badge orange"><?= $low ?> barang perlu diperiksa</span>
	</div>
	<p class="small-text">
		Periksa menu Stok Barang untuk melihat barang yang jumlahnya sudah mencapai atau di bawah batas minimum.
	</p>
	<a class="btn secondary" href="../stok.php">Buka Stok Barang →</a>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
