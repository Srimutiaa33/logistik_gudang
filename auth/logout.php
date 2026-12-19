<?php
require_once '../config/app.php';
$_SESSION=[]; session_destroy(); header('Location: login.php'); exit;
