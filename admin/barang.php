<?php
require_once '../includes/header.php';
wajib_role(['Admin']);

global $conn;

$edit = null;
$kat = mysqli_query($conn, 'SELECT * FROM kategori ORDER BY nama_kategori');
$sat = mysqli_query($conn, 'SELECT * FROM satuan ORDER BY nama_satuan');

if (isset($_GET['hapus'])) {
	$id = (int) $_GET['hapus'];
	$st = mysqli_prepare($conn, 'DELETE FROM barang WHERE id_barang=?');
	mysqli_stmt_bind_param($st, 'i', $id);
	pesan(
		mysqli_stmt_execute($st)
			? 'Barang dihapus.'
			: 'Barang tidak dapat dihapus karena sudah digunakan transaksi.',
		'success'
	);
	header('Location: barang.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = (int) ($_POST['id_barang'] ?? 0);
	$k = (int) $_POST['id_kategori'];
	$s = (int) $_POST['id_satuan'];
	$n = trim($_POST['nama_barang']);
	$m = (int) $_POST['stok_minimum'];

	if ($id) {
		$st = mysqli_prepare(
			$conn,
			'UPDATE barang SET id_kategori=?,id_satuan=?,nama_barang=?,stok_minimum=? WHERE id_barang=?'
		);
		mysqli_stmt_bind_param($st, 'iisii', $k, $s, $n, $m, $id);
	} else {
		$st = mysqli_prepare(
			$conn,
			'INSERT INTO barang(id_kategori,id_satuan,nama_barang,stok_minimum) VALUES(?,?,?,?)'
		);
		mysqli_stmt_bind_param($st, 'iisi', $k, $s, $n, $m);
	}

	if ($st && mysqli_stmt_execute($st)) {
		pesan('Data barang disimpan.');
	} else {
		pesan('Gagal menyimpan barang: ' . mysqli_error($conn), 'danger');
	}

	header('Location: barang.php');
	exit;
}

if (isset($_GET['edit'])) {
	$id = (int) $_GET['edit'];
	$edit = mysqli_fetch_assoc(
		mysqli_query($conn, "SELECT * FROM barang WHERE id_barang=$id")
	);
}

$sql = "SELECT
			b.*,
			k.nama_kategori,
			s.nama_satuan,
			COALESCE(
				(SELECT SUM(d.jumlah)
				 FROM detail_barang_masuk d
				 WHERE d.id_barang=b.id_barang),
				0
			) - COALESCE(
				(SELECT SUM(x.jumlah)
				 FROM detail_barang_keluar x
				 WHERE x.id_barang=b.id_barang),
				0
			) stok
		FROM barang b
		LEFT JOIN kategori k ON b.id_kategori=k.id_kategori
		LEFT JOIN satuan s ON b.id_satuan=s.id_satuan
		ORDER BY b.id_barang DESC";
$res = mysqli_query($conn, $sql);
?>

<div class="panel">
	<div class="panel-head">
		<h3><?= $edit ? 'Edit' : 'Tambah' ?> Data Barang</h3>
	</div>
	<form method="post">
		<input type="hidden" name="id_barang" value="<?= e($edit['id_barang'] ?? '') ?>">
		<div class="form-grid">
			<div class="field">
				<label>Nama Barang</label>
				<input name="nama_barang" value="<?= e($edit['nama_barang'] ?? '') ?>" placeholder="Contoh: Beras" required>
			</div>
			<div class="field">
				<label>Kategori</label>
				<select name="id_kategori" required>
					<option value="">Pilih kategori</option>
					<?php while ($x = mysqli_fetch_assoc($kat)): ?>
						<option value="<?= $x['id_kategori'] ?>" <?= ($edit['id_kategori'] ?? '') == $x['id_kategori'] ? 'selected' : '' ?>>
							<?= e($x['nama_kategori']) ?>
						</option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="field">
				<label>Satuan</label>
				<select name="id_satuan" required>
					<option value="">Pilih satuan</option>
					<?php while ($x = mysqli_fetch_assoc($sat)): ?>
						<option value="<?= $x['id_satuan'] ?>" <?= ($edit['id_satuan'] ?? '') == $x['id_satuan'] ? 'selected' : '' ?>>
							<?= e($x['nama_satuan']) ?>
						</option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="field">
				<label>Stok Minimum</label>
				<input type="number" min="0" name="stok_minimum" value="<?= e($edit['stok_minimum'] ?? 0) ?>" required>
			</div>
		</div>
		<div class="form-actions">
			<button class="btn primary">Simpan Barang</button>
			<a class="btn secondary" href="barang.php">Reset</a>
		</div>
	</form>
</div>

<div class="panel">
	<div class="toolbar">
		<h3>Daftar Barang</h3>
		<input class="search" data-search="#barangTable" placeholder="Cari barang...">
	</div>
	<div class="table-wrap">
		<table id="barangTable">
			<thead>
				<tr>
					<th>ID</th>
					<th>Nama Barang</th>
					<th>Kategori</th>
					<th>Satuan</th>
					<th>Stok</th>
					<th>Minimum</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($res && mysqli_num_rows($res)): ?>
					<?php while ($b = mysqli_fetch_assoc($res)): ?>
						<tr>
							<td><?= $b['id_barang'] ?></td>
							<td><b><?= e($b['nama_barang']) ?></b></td>
							<td><?= e($b['nama_kategori']) ?></td>
							<td><?= e($b['nama_satuan']) ?></td>
							<td><?= $b['stok'] ?></td>
							<td><?= $b['stok_minimum'] ?></td>
							<td>
								<div class="actions">
									<a class="btn secondary" href="?edit=<?= $b['id_barang'] ?>">Edit</a>
									<a class="btn danger" data-confirm="Hapus barang ini?" href="?hapus=<?= $b['id_barang'] ?>">Hapus</a>
								</div>
							</td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="7" class="empty">Belum ada data barang.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php require_once '../includes/footer.php'; ?>
