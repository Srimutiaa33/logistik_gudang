
<?php
require_once "config/koneksi.php";

$akun = [
    ["Admin Gudang", "admin", "Admin123!", "Admin"],
    ["Staf Gudang", "gudang", "Gudang123!", "Staf Gudang"]
];

foreach ($akun as $data) {
    [$nama, $username, $password, $role] = $data;

    $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    $hasil = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil) == 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn,
            "INSERT INTO users (nama, username, password, role)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $hash, $role);
        mysqli_stmt_execute($stmt);

        echo "Akun $username berhasil dibuat!<br>";
    } else {
        echo "Akun $username sudah tersedia.<br>";
    }
}

echo "Selesai.";
?>
