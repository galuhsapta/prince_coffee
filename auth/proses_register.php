<?php
session_start();
include "../koneksi.php";

// Ambil data dari form
$nama_user = mysqli_real_escape_string($kon, $_POST['nama_user']);
$username  = mysqli_real_escape_string($kon, $_POST['username']);
$password  = mysqli_real_escape_string($kon, $_POST['password']);
$level     = mysqli_real_escape_string($kon, $_POST['level']);

// Cek apakah username sudah ada
$cek = mysqli_query($kon, "SELECT * FROM tb_user WHERE username = '$username'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Username sudah digunakan.'); window.location='register.php';</script>";
    exit;
}

// Simpan ke database (tanpa hashing karena kamu minta begitu)
$query = "INSERT INTO tb_user (nama_user, username, password, id_level)
          VALUES ('$nama_user', '$username', '$password', '$level')";

if (mysqli_query($kon, $query)) {
    // 🔄 Auto login langsung setelah registrasi
    $login = mysqli_query($kon, "SELECT * FROM tb_user WHERE username ='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($login);

    $_SESSION['nama_user'] = $data['nama_user'];
    $_SESSION['id_user']   = $data['id_user'];

    // Set session level berdasarkan id_level
    switch ($data['id_level']) {
        case 1:
            $_SESSION['level'] = "Admin";
            header("location:../dashboard/index.php?dashboard");
            break;
        case 2:
            $_SESSION['level'] = "Waiter";
            header("location:../dashboard/index.php?home");
            break;
        case 3:
            $_SESSION['level'] = "Kasir";
            header("location:../dashboard/index.php?home");
            break;
        case 4:
            $_SESSION['level'] = "Owner";
            header("location:../dashboard/index.php?dashboard");
            break;
        case 5:
            $_SESSION['level'] = "Pelanggan";
            header("location:../dashboard/index.php?home");
            break;
        default:
            header("location:index.php?pesan=gagal");
    }
} else {
    echo "<script>alert('Registrasi gagal.'); window.location='register.php';</script>";
}
?>
