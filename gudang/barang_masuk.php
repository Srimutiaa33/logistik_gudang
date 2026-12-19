<?php
require_once '../includes/header.php';
wajib_role(['Admin', 'Staf Gudang']);

global $conn;

$barang = mysqli_query(
	$conn,
	'SELECT id_barang, nama_barang FROM barang ORDER BY nama_barang'
);
$extra = '';

if (true) {
	$sup = mysqli_query(
		$conn,
		'SELECT id_supplier, nama_supplier FROM supplier ORDER BY nama_supplier'
	);
}

if (isset($_GET['hapus'])) {
	$id = (int) $_GET['hapus'];
	$st = mysqli_prepare(
		$conn,
		'DELETE FROM `detail_barang_masuk` WHERE `id_masuk`=?'
	);
	mysqli_stmt_bind_param($st, 'i', $id);
	mysqli_stmt_execute($st);

	$st = mysqli_prepare(
		$conn,
		'DELETE FROM `barang_masuk` WHERE `id_masuk`=?'
	);
	mysqli_stmt_bind_param($st, 'i', $id);
	mysqli_stmt_execute($st);

	pesan('Transaksi dihapus.');
	header('Location: barang_masuk.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$idb = (int) $_POST['id_barang'];
	$jumlah = (int) $_POST['jumlah'];
	$tanggal = $_POST['tanggal_masuk'];
	$iduser = (int) $_SESSION['id_user'];

	if ($jumlah < 1) {
		pesan('Jumlah harus lebih dari nol.', 'danger');
		header('Location: barang_masuk.php');
		exit;
	}

	if (false) {
		$cek = mysqli_query(
			$conn,
			"SELECT COALESCE((SELECT SUM(jumlah) FROM detail_barang_masuk WHERE id_barang=$idb),0)-COALESCE((SELECT SUM(jumlah) FROM detail_barang_keluar WHERE id_barang=$idb),0) stok"
		);
		$stok = (int) (mysqli_fetch_assoc($cek)['stok'] ?? 0);

		if ($jumlah > $stok) {
			pesan('Stok tidak cukup. Stok tersedia: ' . $stok, 'danger');
			header('Location: barang_masuk.php');
			exit;
		}
	}

	mysqli_begin_transaction($conn);

	try {
		if (true) {
			$ids = (int) $_POST['id_supplier'];
			$st = mysqli_prepare(
				$conn,
				'INSERT INTO barang_masuk(id_supplier,id_user,tanggal_masuk) VALUES(?,?,?)'
			);
			mysqli_stmt_bind_param($st, 'iis', $ids, $iduser, $tanggal);
		} else {
			$st = mysqli_prepare(
				$conn,
				'INSERT INTO barang_masuk(id_user,tanggal_masuk) VALUES(?,?)'
			);
			mysqli_stmt_bind_param($st, 'is', $iduser, $tanggal);
		}

		if (!mysqli_stmt_execute($st)) {
			throw new Exception(mysqli_error($conn));
		}

		$newid = mysqli_insert_id($conn);
		$st = mysqli_prepare(
			$conn,
			'INSERT INTO detail_barang_masuk( id_masuk,id_barang,jumlah) VALUES(?,?,?)'
		);
		mysqli_stmt_bind_param($st, 'iii', $newid, $idb, $jumlah);

		if (!mysqli_stmt_execute($st)) {
			throw new Exception(mysqli_error($conn));
		}

		mysqli_commit($conn);
		pesan('Transaksi barang masuk berhasil dicatat.');
	} catch (Throwable $e) {
		mysqli_rollback($conn);
		pesan('Gagal menyimpan transaksi: ' . $e->getMessage(), 'danger');
	}

	header('Location: barang_masuk.php');
	exit;
}

$sql = "SELECT h.id_masuk, h.tanggal_masuk, b.nama_barang, d.jumlah, u.nama pengguna, s.nama_supplier
		FROM barang_masuk h
		JOIN detail_barang_masuk d ON h.id_masuk=d.id_masuk
		JOIN barang b ON d.id_barang=b.id_barang
		JOIN users u ON h.id_user=u.id_user
		JOIN supplier s ON h.id_supplier=s.id_supplier
		ORDER BY h.id_masuk DESC";
$res = mysqli_query($conn, $sql);
?>
<div class="panel">
	<div class="panel-head">
		<div>
			<h3>Catat Barang Masuk</h3>
			<span class="small-text">Satu item barang untuk setiap transaksi.</span>
		</div>
	</div>
	<form method="post">
		<div class="form-grid">
			<div class="field">
				<label>Tanggal</label>
				<input type="date" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" required>
			</div>
			<div class="field">
				<label>Supplier</label>
				<select name="id_supplier" required>
					<option value="">Pilih supplier</option>
					<?php while ($s = mysqli_fetch_assoc($sup)): ?>
						<option value="<?= $s['id_supplier'] ?>"><?= e($s['nama_supplier']) ?></option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="field">
				<label>Barang</label>
				<select name="id_barang" required>
					<option value="">Pilih barang</option>
					<?php while ($b = mysqli_fetch_assoc($barang)): ?>
						<option value="<?= $b['id_barang'] ?>"><?= e($b['nama_barang']) ?></option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="field">
				<label>Jumlah</label>
				<input type="number" min="1" name="jumlah" required>
			</div>
		</div>
		<div class="form-actions">
			<button class="btn primary">Simpan Transaksi</button>
		</div>
	</form>
</div>

<div class="panel">
	<div class="toolbar">
		<h3>Riwayat Barang Masuk</h3>
		<input class="search" data-search="#trxTable" placeholder="Cari transaksi...">
	</div>
	<div class="table-wrap">
		<table id="trxTable">
			<thead>
				<tr>
					<th>ID</th>
					<th>Tanggal</th>
					<th>Supplier</th>
					<th>Barang</th>
					<th>Jumlah</th>
					<th>Dicatat Oleh</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($res && mysqli_num_rows($res)): ?>
					<?php while ($r = mysqli_fetch_assoc($res)): ?>
						<tr>
							<td><?= $r['id_masuk'] ?></td>
							<td><?= e($r['tanggal_masuk']) ?></td>
							<td><?= e($r['nama_supplier']) ?></td>
							<td><?= e($r['nama_barang']) ?></td>
							<td><?= $r['jumlah'] ?></td>
							<td><?= e($r['pengguna']) ?></td>
							<td>
								<a class="btn danger" data-confirm="Hapus transaksi ini?" href="?hapus=<?= $r['id_masuk'] ?>">Hapus</a>
							</td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="8" class="empty">Belum ada transaksi.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>
<?php require_once '../includes/footer.php'; ?>
