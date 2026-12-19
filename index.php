<?php
require_once 'config/app.php';
if (!empty($_SESSION['id_user'])) {
  header('Location: '.(($_SESSION['role'] ?? '')==='Admin' ? 'admin/dashboard.php' : 'gudang/dashboard.php'));
} else { header('Location: auth/login.php'); }
exit;
