<?php
require_once '../includes/header.php';

global $conn;
wajib_role(['Admin']);

$table = $table ?? '';
$title = $title ?? '';
$pk = $pk ?? '';
$fields = $fields ?? [];
$columns = $columns ?? $fields;
$edit = null;

if (isset($_GET['hapus'])) {
	$id = (int) $_GET['hapus'];
	$st = mysqli_prepare($conn, "DELETE FROM `$table` WHERE `$pk`=?");
	mysqli_stmt_bind_param($st, 'i', $id);

	if (mysqli_stmt_execute($st)) {
		pesan('Data berhasil dihapus.');
	} else {
		pesan(
			'Data tidak dapat dihapus karena masih digunakan oleh transaksi.',
			'danger'
		);
	}

	header('Location: ' . $_SERVER['PHP_SELF']);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = (int) ($_POST[$pk] ?? 0);
	$vals = [];

	foreach ($fields as $f) {
		$vals[$f] = $_POST[$f] ?? '';
	}

	if ($id) {
		$set = implode(',', array_map(fn($f) => "`$f`=?", $fields));
		$types = str_repeat('s', count($fields)) . 'i';
		$sql = "UPDATE `$table` SET $set WHERE `$pk`=?";
		$st = mysqli_prepare($conn, $sql);
		$args = array_values($vals);
		$args[] = $id;
		mysqli_stmt_bind_param($st, $types, ...$args);
	} else {
		$cols = implode(',', array_map(fn($f) => "`$f`", $fields));
		$marks = implode(',', array_fill(0, count($fields), '?'));
		$st = mysqli_prepare(
			$conn,
			"INSERT INTO `$table` ($cols) VALUES ($marks)"
		);
		mysqli_stmt_bind_param(
			$st,
			str_repeat('s', count($fields)),
			...array_values($vals)
		);
	}

	if ($st && mysqli_stmt_execute($st)) {
		pesan('Data berhasil disimpan.');
	} else {
		pesan('Gagal menyimpan data: ' . mysqli_error($conn), 'danger');
	}

	header('Location: ' . $_SERVER['PHP_SELF']);
	exit;
}

if (isset($_GET['edit'])) {
	$id = (int) $_GET['edit'];
	$r = mysqli_query($conn, "SELECT * FROM `$table` WHERE `$pk`=$id");
	$edit = mysqli_fetch_assoc($r);
}

$res = mysqli_query($conn, "SELECT * FROM `$table` ORDER BY `$pk` DESC");
?>
<div class="panel">
	<div class="panel-head">
		<div>
			<h3>Form <?= $edit ? 'Edit' : 'Tambah' ?> <?= $title ?></h3>
			<div class="small-text">Lengkapi informasi berikut.</div>
		</div>
	</div>

	<form method="post">
		<input type="hidden" name="<?= $pk ?>" value="<?= e($edit[$pk] ?? '') ?>">
		<div class="form-grid">
			<?php foreach ($fields as $f): ?>
				<div class="field">
					<label><?= e(ucwords(str_replace('_', ' ', $f))) ?></label>
					<input
						name="<?= e($f) ?>"
						value="<?= e($edit[$f] ?? '') ?>"
						required
					>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="form-actions">
			<button class="btn primary">Simpan Data</button>
			<?php if ($edit): ?>
				<a class="btn secondary" href="<?= e($_SERVER['PHP_SELF']) ?>">Batal</a>
			<?php endif; ?>
		</div>
	</form>
</div>

<div class="panel">
	<div class="toolbar">
		<div>
			<h3>Daftar <?= $title ?></h3>
			<span class="small-text">Data tersimpan di database.</span>
		</div>
		<input
			class="search"
			data-search="#dataTable"
			placeholder="Cari data..."
		>
	</div>

	<div class="table-wrap">
		<table id="dataTable">
			<thead>
				<tr>
					<?php foreach (array_merge([$pk], $columns) as $c): ?>
						<th><?= e(ucwords(str_replace('_', ' ', $c))) ?></th>
					<?php endforeach; ?>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($res && mysqli_num_rows($res)): ?>
					<?php while ($row = mysqli_fetch_assoc($res)): ?>
						<tr>
							<td><?= e($row[$pk]) ?></td>
							<?php foreach ($columns as $c): ?>
								<td><?= e($row[$c]) ?></td>
							<?php endforeach; ?>
							<td>
								<div class="actions">
									<a class="btn secondary" href="?edit=<?= $row[$pk] ?>">Edit</a>
									<a
										class="btn danger"
										data-confirm="Hapus data ini?"
										href="?hapus=<?= $row[$pk] ?>"
									>Hapus</a>
								</div>
							</td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="<?= count($columns) + 2 ?>" class="empty">
							Belum ada data.
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php require_once '../includes/footer.php'; ?>
