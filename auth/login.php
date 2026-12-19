
<?php
require_once '../config/app.php';

if (!empty($_SESSION['id_user'])) {
  header(
    'Location: ' . (($_SESSION['role'] ?? '') === 'Admin'
      ? '../admin/dashboard.php'
      : '../gudang/dashboard.php')
  );
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = mysqli_prepare(
    $GLOBALS['conn'],
    'SELECT id_user, nama, username, password, role FROM users WHERE username = ? LIMIT 1'
  );

  if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
      session_regenerate_id(true);

      $_SESSION['id_user'] = $user['id_user'];
      $_SESSION['nama'] = $user['nama'];
      $_SESSION['role'] = $user['role'];

      header(
        'Location: ' . ($user['role'] === 'Admin'
          ? '../admin/dashboard.php'
          : '../gudang/dashboard.php')
      );
      exit;
    }
  }

  $error = 'Username atau password tidak sesuai.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Login | CV Sumber Makmur</title>

  <!-- FAVICON -->
  <link rel="icon" type="image/svg+xml"
        href="../assets/css/img/favicon.svg?v=5">

  <link rel="stylesheet" href="../assets/css/style.css">

  <style>
    /* LOGO KIRI */
    .brand-mark {
      width: 76px;
      height: 76px;
      margin-bottom: 30px;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      background: transparent;
      box-shadow: none;
    }

    .brand-mark svg {
      width: 65px;
      height: 65px;
      display: block;
    }

    /* LOGO KANAN */
    .mini-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 30px;
    }

    .mini-brand svg {
      width: 36px;
      height: 36px;
      flex-shrink: 0;
      display: block;
    }

    /* FORM */
    .login-form input {
      width: 100%;
    }

    .login-note {
      display: block;
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>

<body class="login-page">

  <div class="login-wrap">

    <!-- PANEL KIRI -->
    <div class="login-art">

      <div class="brand-mark">

        <!-- LOGO RUMAH -->
        <svg viewBox="0 0 64 64"
             xmlns="http://www.w3.org/2000/svg"
             fill="none">

          <path d="M9 28 L32 10 L55 28"
                stroke="#FFFFFF"
                stroke-width="3.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>

          <path d="M15 26 V52 H49 V26"
                stroke="#FFFFFF"
                stroke-width="3.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>

          <path d="M25 52 V36 H39 V52"
                stroke="#70D6BD"
                stroke-width="3.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>

          <path d="M5 39 C13 32 19 32 25 35"
                stroke="#70D6BD"
                stroke-width="3"
                stroke-linecap="round"/>

          <path d="M39 35 C46 32 52 32 59 39"
                stroke="#70D6BD"
                stroke-width="3"
                stroke-linecap="round"/>

        </svg>

      </div>

      <span class="eyebrow">WAREHOUSE MANAGEMENT</span>

      <h1>CV SUMBER<br>MAKMUR</h1>

      <p>
        Kelola persediaan bahan pangan pokok dengan lebih mudah,
        rapi, dan teratur.
      </p>

      <div class="login-pills">
        <span>✦ Stok terpantau</span>
        <span>✦ Transaksi tercatat</span>
      </div>

    </div>


    <!-- PANEL KANAN -->
    <div class="login-form">

      <div class="mini-brand">

        <!-- LOGO RUMAH -->
        <svg viewBox="0 0 64 64"
             xmlns="http://www.w3.org/2000/svg"
             fill="none">

          <path d="M9 28 L32 10 L55 28"
                stroke="#203750"
                stroke-width="3.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>

          <path d="M15 26 V52 H49 V26"
                stroke="#203750"
                stroke-width="3.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>

          <path d="M25 52 V36 H39 V52"
                stroke="#70D6BD"
                stroke-width="3.5"
                stroke-linecap="round"
                stroke-linejoin="round"/>

          <path d="M5 39 C13 32 19 32 25 35"
                stroke="#70D6BD"
                stroke-width="3"
                stroke-linecap="round"/>

          <path d="M39 35 C46 32 52 32 59 39"
                stroke="#70D6BD"
                stroke-width="3"
                stroke-linecap="round"/>

        </svg>

        <b>SUMBER MAKMUR</b>

      </div>

      <h2>Selamat datang!</h2>

      <p class="muted">
        Masuk untuk melanjutkan ke sistem gudang.
      </p>

      <?php if ($error): ?>
        <div class="alert danger">
          <?= e($error) ?>
        </div>
      <?php endif; ?>

      <form method="post">

        <label>Username</label>

        <input
          type="text"
          name="username"
          autocomplete="username"
          placeholder="Masukkan username"
          required
          autofocus
        >

        <label>Password</label>

        <input
          type="password"
          name="password"
          autocomplete="current-password"
          placeholder="Masukkan password"
          required
        >

        <button class="btn primary full" type="submit">
          Masuk ke Dashboard <span>→</span>
        </button>

      </form>

      <small class="muted login-note">
        Akses hanya untuk Admin dan Staf Gudang.
      </small>

    </div>

  </div>

</body>
</html>
