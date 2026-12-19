<?php
$pageTitle = 'Stok Barang';
require_once 'includes/header.php';

$sql = "SELECT
	b.id_barang,
	b.nama_barang,
	k.nama_kategori,
	s.nama_satuan,
	b.stok_minimum,
	COALESCE((
		SELECT SUM(jumlah)
		FROM detail_barang_masuk
		WHERE id_barang = b.id_barang
	), 0) AS masuk,
	COALESCE((
		SELECT SUM(jumlah)
		FROM detail_barang_keluar
		WHERE id_barang = b.id_barang
	), 0) AS keluar,
	(
		COALESCE((
			SELECT SUM(jumlah)
			FROM detail_barang_masuk
			WHERE id_barang = b.id_barang
		), 0) - COALESCE((
			SELECT SUM(jumlah)
			FROM detail_barang_keluar
			WHERE id_barang = b.id_barang
		), 0)
	) AS stok
FROM barang b
LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
LEFT JOIN satuan s ON b.id_satuan = s.id_satuan
ORDER BY b.nama_barang";
$conn = $GLOBALS['conn'] ?? $GLOBALS['koneksi'] ?? null;
$res = mysqli_query($conn, $sql);
?>

<div class="panel">
	<div class="toolbar">
		<div>
			<h3>Persediaan Barang</h3>
			<span class="small-text">
				Stok dihitung dari total masuk dikurangi total keluar.
			</span>
		</div>
		<input
			class="search"
			data-search="#stokTable"
			placeholder="Cari barang..."
		>
	</div>

	<div class="table-wrap">
		<table id="stokTable">
			<thead>
				<tr>
					<th>Barang</th>
					<th>Kategori</th>
					<th>Satuan</th>
					<th>Total Masuk</th>
					<th>Total Keluar</th>
					<th>Stok Saat Ini</th>
					<th>Minimum</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($res && mysqli_num_rows($res)): ?>
					<?php while ($r = mysqli_fetch_assoc($res)): ?>
						<tr>
							<td><b><?= e($r['nama_barang']) ?></b></td>
							<td><?= e($r['nama_kategori']) ?></td>
							<td><?= e($r['nama_satuan']) ?></td>
							<td><?= $r['masuk'] ?></td>
							<td><?= $r['keluar'] ?></td>
							<td><b><?= $r['stok'] ?></b></td>
							<td><?= $r['stok_minimum'] ?></td>
							<td>
								<?php if ($r['stok'] <= $r['stok_minimum']): ?>
									<span class="badge red">Stok rendah</span>
								<?php else: ?>
									<span class="badge green">Aman</span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="8" class="empty">
							Belum ada data barang.
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php require_once 'includes/footer.php'; ?>
