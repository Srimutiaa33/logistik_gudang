<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

require_once __DIR__ . '/koneksi.php';

function e(mixed $v): string
{
	return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah(mixed $n)
{
	return number_format((float)$n, 0, ',', '.');
}

function wajib_login()
{
	if (empty($_SESSION['id_user'])) {
		header('Location: ../auth/login.php');
		exit;
	}
}

function wajib_role(mixed $roles)
{
	wajib_login();

	if (!in_array($_SESSION['role'] ?? '', (array)$roles, true)) {
		http_response_code(403);
		exit('Akses tidak diizinkan.');
	}
}

function pesan(mixed $teks, string $jenis = 'success'): void
{
	$_SESSION['flash'] = [
		'teks' => $teks,
		'jenis' => $jenis,
	];
}

function ambil_pesan()
{
	if (empty($_SESSION['flash'])) {
		return;
	}

	$f = $_SESSION['flash'];
	unset($_SESSION['flash']);

	echo '<div class="alert ' . e($f['jenis']) . '">' . e($f['teks']) . '</div>';
}

function jumlah(string $sql)
{
	global $conn;

	$r = mysqli_query($conn, $sql);
	if (!$r) {
		return 0;
	}

	$d = mysqli_fetch_row($r);
	return $d[0] ?? 0;
}
