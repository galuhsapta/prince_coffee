<?php  
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include '../../koneksi.php';

$kategori = $_POST['kategori_masakan'];
$nama = $_POST['nama_masakan'];
$harga = $_POST['harga_masakan'];
$status = $_POST['status_masakan'];
$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

$fotobaru = date('dmYHis') . $foto;
$path = "../assets/image/makanan/$fotobaru";

if (move_uploaded_file($tmp, $path)) {
   $query = "INSERT INTO tb_masakan VALUES (NULL, '$kategori', '$nama', '$harga', '$fotobaru', '$status')";

    $sql = mysqli_query($kon, $query);

    if ($sql) {
        if (strtolower($kategori) == "makanan") {
            $_SESSION['pesan'] = '
                <div class="alert alert-success mb-2 alert-dismissible text-small" role="alert">
                    <b>Berhasil!</b> Data berhasil ditambahkan
                    <button type="button" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></button>
                </div>
            ';
            header('location:../index.php?makanan');
            exit;
        } else {
            $_SESSION['pesan'] = '
                <div class="alert alert-success mb-2 alert-dismissible text-small" role="alert">
                    <b>Berhasil!</b> Data berhasil ditambahkan
                    <button type="button" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></button>
                </div>
            ';
            header('location:../index.php?minuman');
            exit;
        }
    } else {
        if (strtolower($kategori) == "makanan") {
            $_SESSION['pesan'] = '
                <div class="alert alert-danger mb-2 alert-dismissible text-small" role="alert">
                    <b>Gagal!</b> Data gagal ditambahkan: '.mysqli_error($kon).'
                    <button type="button" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></button>
                </div>
            ';
            header('location:../index.php?makanan');
            exit;
        } else {
            $_SESSION['pesan'] = '
                <div class="alert alert-danger mb-2 alert-dismissible text-small" role="alert">
                    <b>Gagal!</b> Data gagal ditambahkan: '.mysqli_error($kon).'
                    <button type="button" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></button>
                </div>
            ';
            header('location:../index.php?minuman');
            exit;
        }
    }
} else {
    if (strtolower($kategori) == "makanan") {
        $_SESSION['pesan'] = '
            <div class="alert alert-danger mb-2 alert-dismissible text-small" role="alert">
                <b>Gagal!</b> Foto gagal ditambahkan
                <button type="button" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
        ';
        header('location:../index.php?makanan');
        exit;
    } else {
        $_SESSION['pesan'] = '
            <div class="alert alert-danger mb-2 alert-dismissible text-small" role="alert">
                <b>Gagal!</b> Foto gagal ditambahkan
                <button type="button" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></button>
            </div>
        ';
        header('location:../index.php?minuman');
        exit;
    }
}
?>
