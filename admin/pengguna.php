<?php
require_once '../includes/header.php';
wajib_role(['Admin']);

$conn = $conn ?? ($GLOBALS['conn'] ?? ($GLOBALS['koneksi'] ?? null));
$edit = null;

if (isset($_GET['hapus'])) {
	$id = (int) $_GET['hapus'];

	if (!($conn instanceof mysqli)) {
		pesan('Koneksi database tidak tersedia.', 'danger');
	} elseif ($id != $_SESSION['id_user']) {
		$st = mysqli_prepare($conn, 'DELETE FROM users WHERE id_user=?');
		mysqli_stmt_bind_param($st, 'i', $id);

		if (mysqli_stmt_execute($st)) {
			pesan('Pengguna dihapus.');
		} else {
			pesan('Pengguna masih terkait transaksi.', 'danger');
		}
	} else {
		pesan('Akun yang sedang digunakan tidak dapat dihapus.', 'danger');
	}

	header('Location: pengguna.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = (int) ($_POST['id_user'] ?? 0);
	$nama = trim($_POST['nama']);
	$username = trim($_POST['username']);
	$role = $_POST['role'];
	$pass = $_POST['password'] ?? '';

	if (!in_array($role, ['Admin', 'Staf Gudang'], true)) {
		pesan('Role tidak valid.', 'danger');
		header('Location: pengguna.php');
		exit;
	}

	if ($id) {
		if ($pass !== '') {
			$hash = password_hash($pass, PASSWORD_DEFAULT);
			$st = mysqli_prepare(
				$conn,
				'UPDATE users SET nama=?,username=?,password=?,role=? WHERE id_user=?'
			);
			mysqli_stmt_bind_param($st, 'ssssi', $nama, $username, $hash, $role, $id);
		} else {
			$st = mysqli_prepare(
				$conn,
				'UPDATE users SET nama=?,username=?,role=? WHERE id_user=?'
			);
			mysqli_stmt_bind_param($st, 'sssi', $nama, $username, $role, $id);
		}
	} else {
		$hash = password_hash($pass, PASSWORD_DEFAULT);
		$st = mysqli_prepare(
			$conn,
			'INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)'
		);
		mysqli_stmt_bind_param($st, 'ssss', $nama, $username, $hash, $role);
	}

	if ($st && mysqli_stmt_execute($st)) {
		pesan('Data pengguna berhasil disimpan.');
	} else {
		pesan('Gagal menyimpan. Pastikan username belum digunakan.', 'danger');
	}

	header('Location: pengguna.php');
	exit;
}

if (isset($_GET['edit'])) {
	$id = (int) $_GET['edit'];
	$r = mysqli_query($conn, "SELECT * FROM users WHERE id_user=$id");
	$edit = mysqli_fetch_assoc($r);
}

$res = mysqli_query(
	$conn,
	'SELECT id_user,nama,username,role FROM users ORDER BY id_user DESC'
);
?>

<div class="panel">
	<div class="panel-head">
		<h3><?= $edit ? 'Edit' : 'Tambah' ?> Pengguna</h3>
	</div>
	<form method="post">
		<input type="hidden" name="id_user" value="<?= e($edit['id_user'] ?? '') ?>">
		<div class="form-grid">
			<div class="field">
				<label>Nama</label>
				<input name="nama" value="<?= e($edit['nama'] ?? '') ?>" required>
			</div>
			<div class="field">
				<label>Username</label>
				<input name="username" value="<?= e($edit['username'] ?? '') ?>" required>
			</div>
			<div class="field">
				<label>Password <?= $edit ? '(kosongkan jika tidak diubah)' : '' ?></label>
				<input type="password" name="password" <?= $edit ? '' : 'required' ?>>
			</div>
			<div class="field">
				<label>Role</label>
				<select name="role">
					<option <?= ($edit['role'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option>
					<option <?= ($edit['role'] ?? '') === 'Staf Gudang' ? 'selected' : '' ?>>Staf Gudang</option>
				</select>
			</div>
		</div>
		<div class="form-actions">
			<button class="btn primary">Simpan Pengguna</button>
			<a class="btn secondary" href="pengguna.php">Reset</a>
		</div>
	</form>
</div>

<div class="panel">
	<div class="toolbar">
		<h3>Daftar Pengguna</h3>
		<input class="search" data-search="#usersTable" placeholder="Cari pengguna...">
	</div>
	<div class="table-wrap">
		<table id="usersTable">
			<thead>
				<tr>
					<th>ID</th>
					<th>Nama</th>
					<th>Username</th>
					<th>Role</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($res && mysqli_num_rows($res)): ?>
					<?php while ($u = mysqli_fetch_assoc($res)): ?>
						<tr>
							<td><?= $u['id_user'] ?></td>
							<td><?= e($u['nama']) ?></td>
							<td><?= e($u['username']) ?></td>
							<td><span class="badge"><?= e($u['role']) ?></span></td>
							<td>
								<div class="actions">
									<a class="btn secondary" href="?edit=<?= $u['id_user'] ?>">Edit</a>
									<a class="btn danger" data-confirm="Hapus pengguna ini?" href="?hapus=<?= $u['id_user'] ?>">Hapus</a>
								</div>
							</td>
						</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr>
						<td colspan="5" class="empty">Belum ada pengguna.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php require_once '../includes/footer.php'; ?>
