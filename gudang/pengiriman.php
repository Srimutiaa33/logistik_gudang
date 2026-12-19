
<?php

require_once '../includes/header.php';

global $conn;

wajib_role(['Admin', 'Staf Gudang']);

// ==========================================
// HAPUS DATA PENGIRIMAN
// ==========================================

if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $st = mysqli_prepare(
        $conn,
        'DELETE FROM pengiriman WHERE id_pengiriman = ?'
    );

    mysqli_stmt_bind_param($st, 'i', $id);
    mysqli_stmt_execute($st);

    pesan('Data pengiriman dihapus.');

    header('Location: pengiriman.php');
    exit;
}

// ==========================================
// TAMBAH DAN EDIT DATA PENGIRIMAN
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id_pengiriman'] ?? 0);
    $keluar = (int) $_POST['id_keluar'];

    $nama = trim($_POST['nama_penerima']);
    $alamat = trim($_POST['alamat_tujuan']);

    $status = $_POST['status_pengiriman'];

    if ($id) {

        $st = mysqli_prepare(
            $conn,
            'UPDATE pengiriman
             SET id_keluar = ?,
                 nama_penerima = ?,
                 alamat_tujuan = ?,
                 status_pengiriman = ?
             WHERE id_pengiriman = ?'
        );

        mysqli_stmt_bind_param(
            $st,
            'isssi',
            $keluar,
            $nama,
            $alamat,
            $status,
            $id
        );

    } else {

        $st = mysqli_prepare(
            $conn,
            'INSERT INTO pengiriman
             (id_keluar, nama_penerima, alamat_tujuan, status_pengiriman)
             VALUES (?, ?, ?, ?)'
        );

        mysqli_stmt_bind_param(
            $st,
            'isss',
            $keluar,
            $nama,
            $alamat,
            $status
        );
    }

    if ($st && mysqli_stmt_execute($st)) {

        pesan('Data pengiriman berhasil disimpan.');

    } else {

        pesan(
            'Gagal menyimpan. Pastikan transaksi keluar belum memiliki pengiriman.',
            'danger'
        );
    }

    header('Location: pengiriman.php');
    exit;
}

// ==========================================
// MENGAMBIL DATA UNTUK EDIT
// ==========================================

$edit = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $edit = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM pengiriman
             WHERE id_pengiriman = $id"
        )
    );
}

// ==========================================
// DAFTAR TRANSAKSI BARANG KELUAR
// ==========================================

$idEdit = (int) ($edit['id_pengiriman'] ?? 0);

$keluar = mysqli_query(
    $conn,
    "SELECT bk.id_keluar, bk.tanggal_keluar
     FROM barang_keluar bk
     LEFT JOIN pengiriman p
     ON bk.id_keluar = p.id_keluar
     WHERE p.id_keluar IS NULL
     OR p.id_pengiriman = $idEdit
     ORDER BY bk.id_keluar DESC"
);

// ==========================================
// DAFTAR SELURUH PENGIRIMAN
// ==========================================

$res = mysqli_query(
    $conn,
    "SELECT p.*, bk.tanggal_keluar
     FROM pengiriman p
     JOIN barang_keluar bk
     ON p.id_keluar = bk.id_keluar
     ORDER BY p.id_pengiriman DESC"
);

?>

<!-- ======================================
     FORM TAMBAH / EDIT PENGIRIMAN
====================================== -->

<div class="panel">

    <div class="panel-head">
        <h3>
            <?= $edit ? 'Edit' : 'Tambah' ?> Pengiriman
        </h3>
    </div>

    <form method="post">

        <input
            type="hidden"
            name="id_pengiriman"
            value="<?= e($edit['id_pengiriman'] ?? '') ?>"
        >

        <div class="form-grid">

            <div class="field">

                <label>Transaksi Barang Keluar</label>

                <select name="id_keluar" required>

                    <option value="">Pilih transaksi</option>

                    <?php while ($k = mysqli_fetch_assoc($keluar)): ?>

                        <option
                            value="<?= $k['id_keluar'] ?>"
                            <?= ($edit['id_keluar'] ?? '') == $k['id_keluar'] ? 'selected' : '' ?>
                        >

                            Transaksi #<?= $k['id_keluar'] ?>
                            - <?= $k['tanggal_keluar'] ?>

                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <div class="field">

                <label>Nama Penerima</label>

                <input
                    type="text"
                    name="nama_penerima"
                    value="<?= e($edit['nama_penerima'] ?? '') ?>"
                    placeholder="Masukkan nama penerima"
                    required
                >

            </div>

            <div class="field full">

                <label>Alamat Tujuan</label>

                <textarea
                    name="alamat_tujuan"
                    placeholder="Masukkan alamat tujuan pengiriman"
                    required
                ><?= e($edit['alamat_tujuan'] ?? '') ?></textarea>

            </div>

            <div class="field">

                <label>Status Pengiriman</label>

                <select name="status_pengiriman" required>

                    <?php
                    $statusPilihan = [
                        'Dalam Proses',
                        'Dikirim',
                        'Selesai'
                    ];
                    ?>

                    <?php foreach ($statusPilihan as $pilihan): ?>

                        <option
                            value="<?= $pilihan ?>"
                            <?= ($edit['status_pengiriman'] ?? 'Dalam Proses') === $pilihan ? 'selected' : '' ?>
                        >
                            <?= $pilihan ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn primary">
                Simpan Pengiriman
            </button>

        </div>

    </form>

</div>


<!-- ======================================
     TABEL DAFTAR PENGIRIMAN
====================================== -->

<div class="panel">

    <div class="toolbar">

        <h3>Daftar Pengiriman</h3>

        <input
            class="search"
            data-search="#kirimTable"
            placeholder="Cari penerima..."
        >

    </div>

    <div class="table-wrap">

        <table id="kirimTable">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Transaksi</th>
                    <th>Tanggal Keluar</th>
                    <th>Penerima</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($res && mysqli_num_rows($res) > 0): ?>

                    <?php while ($r = mysqli_fetch_assoc($res)): ?>

                        <tr>

                            <td><?= $r['id_pengiriman'] ?></td>

                            <td>
                                #<?= $r['id_keluar'] ?>
                            </td>

                            <td>
                                <?= $r['tanggal_keluar'] ?>
                            </td>

                            <td>
                                <?= e($r['nama_penerima']) ?>
                            </td>

                            <td>
                                <?= e($r['alamat_tujuan']) ?>
                            </td>

                            <td>
                                <span class="badge">
                                    <?= e($r['status_pengiriman']) ?>
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        class="btn secondary"
                                        href="?edit=<?= $r['id_pengiriman'] ?>"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        class="btn danger"
                                        data-confirm="Hapus pengiriman?"
                                        href="?hapus=<?= $r['id_pengiriman'] ?>"
                                    >
                                        Hapus
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7" class="empty">
                            Belum ada data pengiriman.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
