<?php
session_start();
include '../koneksi.php';
include 'fungsi/rupiah.php';
?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/custom.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,400i,700&display=swap" rel="stylesheet">
  <!-- Datatables -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.css" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/fontawesome-pro/css/all.min.css">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <!-- <script src="https://kit.fontawesome.com/7ff23e7e04.js" crossorigin="anonymus"></script> -->
  <title>Halaman Administrator</title>

</head>

<body>
  <?php
  $level = $_SESSION['level'];

  if ($level == "Admin") {
    $color = "#EBC7B2";
  } elseif ($level == "Waiter") {
    $color = "#EBC7B2";
  } elseif ($level == "Kasir") {
    $color = "#BF9972";
  } elseif ($level == "Owner") {
    $color = "#EBC7B2";
  } elseif ($level == "Pelanggan") {
    $color = "#BF9972";
  } else {
    $color = "#BF9972";
  }
  ?>
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: <?= $color ?>; position: sticky; top: 0; z-index: 1000;">
    <div class="container">
      <a class="navbar-brand text-dark animate__animated animate__bounce " style="font-weight: bold;" href="#">
        Prince Coffee
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <?php
          if (isset($_GET['home'])) {
            $home = "active";
          } elseif (isset($_GET['dashboard'])) {
            $dash = "active";
          } elseif (isset($_GET['laporan'])) {
            $lap = "active";
          } elseif (isset($_GET['order'])) {
            $or = "active";
          } elseif (isset($_GET['user'])) {
            $us = "active";
          } elseif (isset($_GET['makanan'])) {
            $m = "active";
          } elseif (isset($_GET['minuman'])) {
            $m = "active";
          } elseif (isset($_GET['transaksi'])) {
            $tran = "active";
          } else {
            $home = "active";
          }
          ?>

          <?php if ($level == "Admin"): ?>
            <a class="nav-link nav-item text-dark <?= $dash ?>" href="index.php?dashboard">Dashboard <span class="sr-only">(current)</span></a>
            <div class="nav-item dropdown <?= $us ?><?= $m ?>">
              <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown">Entri Referensi</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="index.php?user">Data User</a>
                <a class="dropdown-item" href="index.php?makanan">Data Makanan</a>
              </div>
            </div>
            <a class="nav-link nav-item text-dark <?= $or ?>" href="index.php?order">Entri Order <span class="sr-only">(current)</span></a>
            <a class="nav-link nav-item text-dark<?= $tran ?>" href="index.php?transaksi">Entri Transaksi <span class="sr-only">(current)</span></a>
            <a class="nav-link nav-item text-dark<?= $lap ?>" href="index.php?laporan">Laporan <span class="sr-only">(current)</span></a>

          <?php elseif ($level == "Waiter"): ?>
            <a class="nav-link nav-item text-dark <?= $home ?>" href="index.php">Home <span class="sr-only">(current)</span></a>
            <div class="nav-item dropdown <?= $us ?><?= $m ?>">
              <a class="nav-link dropdown-toggle text-dark text-dark" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown">Entri Data</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item " href="index.php?user">Data User</a>
              </div>
            </div>
            <a class="nav-link nav-item text-dark<?= $or ?>" href="index.php?order">Entri Order <span class="sr-only">(current)</span></a>
            <a class="nav-link nav-item text-dark<?= $lap ?>" href="index.php?laporan">Laporan <span class="sr-only">(current)</span></a>

          <?php elseif ($level == "Kasir"): ?>
            <a class="nav-link nav-item text-dark <?= $home ?>" href="index.php">Home <span class="sr-only">(current)</span></a>
            <div class="nav-item dropdown <?= $us ?><?= $m ?>">
              <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown">Entri Data</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="index.php?user">Data User</a>
              </div>
            </div>
            <a class="nav-link nav-item text-dark <?= $tran ?>" href="index.php?transaksi">Entri Transaksi <span class="sr-only">(current)</span></a>
            <a class="nav-link nav-item text-dark <?= $lap ?>" href="index.php?laporan">Laporan <span class="sr-only">(current)</span></a>

          <?php elseif ($level == "Owner"): ?>
            <a class="nav-link nav-item text-dark <?= $dash ?>" href="index.php?dashboard">Dashboard <span class="sr-only">(current)</span></a>
            <a class="nav-link nav-item text-dark <?= $lap ?>" href="index.php?laporan">Laporan <span class="sr-only">(current)</span></a>

          <?php elseif ($level == "Pelanggan" || $level == ""): ?>
            <a class="nav-link nav-item text-dark <?= $home ?>" href="index.php">Home <span class="sr-only">(current)</span></a>

          <?php endif; ?>




        </ul>
        <ul class="navbar-nav ml-auto ">
          <?php if ($_SESSION['level'] == ""): ?>
            <a href="../auth/index.php" class="nav-item btn  btn-outline-dark mr-2">Login</a>
          <?php else: ?>
            <li class="nav-item dropdown">
              <a href="#" class="nav-link dropdown-toggle text-dark" data-toggle="dropdown" role="button"><i class="fa fa-user mr-1"></i><?= $_SESSION['level'] ?><span class="mr-1"></span></a>
              <div class="dropdown-menu">
                <span class="dropdown-item"><?= $_SESSION['nama_user'] ?></span>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="../auth/logout.php"><button class="btn btn-danger">Logout</button></a>
              </div>
            </li>
          <?php endif; ?>
          <?php if ($_SESSION['level'] != "Owner"): ?>
            <li class="nav-item dropdown">
              <?php
              if (isset($_SESSION['id_user'])) {
                $id_user = $_SESSION['id_user'];

                // cari order aktif (yang belum diproses)
                $query_order = mysqli_query($kon, "SELECT count(id_order) as no_order FROM tb_order");
                $order = mysqli_fetch_assoc($query_order);
                $no_order = $order['no_order'] + 1;
                $id_order = 'ORD000' . $no_order;

                // hitung jumlah item di keranjang user
                $q_cart = mysqli_query($kon, "SELECT SUM(jumlah_dorder) as total_item 
                                  FROM tb_detail_order 
                                  WHERE id_order='$id_order' AND id_user='$id_user'");
                $cart = mysqli_fetch_assoc($q_cart);
                $total_item = $cart['total_item'] ?? 0;
              } else {
                $total_item = 0;
              }
              ?>
              <button class="btn btn-outline-dark position-relative" data-toggle="modal" data-target=".bd-example-modal-xl">
                <i class="fa fa-shopping-cart mr-1"></i> Keranjang
                <?php if ($total_item > 0): ?>
                  <span class="badge badge-danger position-absolute" style="top: -5px; right: -5px;">
                    <?= $total_item ?>
                  </span>
                <?php endif; ?>
              </button>

              <div class="dropdown-menu dropdown-menu-right">
                <div class="container">
                  <div class="row">
                    <div class="col">
                      <table class="table table-striped table-hovered">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Nama Makanan</th>
                            <th>Foto</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>total</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td>Dimsum</td>
                            <td><img src="assets/image/makanan/mkn1.png" alt="makanan" height="50"></td>
                            <td><input class="form-control" id="txt1" onkeyup="sum();"></td>
                            <td><input class="form-control-plaintext" id="txt2" onkeyup="sum();" value="1000" readonly></td>
                            <td><input class="form-control-plaintext" id="txt3" readonly></td>
                          </tr>
                        </tbody>
                      </table>

                    </div>
                  </div>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href=""><button class="btn btn-warning">Keranjang</button></a>
              </div>
            </li>
          <?php endif ?>
        </ul>
      </div>
    </div>
  </nav>




  <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Keranjang</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <?php
        $query_order = mysqli_query($kon, "SELECT count(id_order) as no_order FROM tb_order");
        $order = mysqli_fetch_assoc($query_order);
        $no_order = $order['no_order'] + 1;
        $no_meja = mysqli_query($kon, "SELECT * FROM tb_meja WHERE status != 1");
        $list_pesanan = mysqli_query($kon, "SELECT * FROM tb_detail_order WHERE id_order = 'ORD000$no_order' AND id_user = '$_SESSION[id_user]'");
        $nono = 'ORD000' . $no_order;
        $query_hartot = mysqli_query($kon, "SELECT sum(hartot_dorder) as hartot FROM tb_detail_order WHERE id_order = '$nono'");
        $hartot = mysqli_fetch_assoc($query_hartot);
        ?>
        <form action="fungsi/tambahOrder.php" method="POST">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Order no</label>
                  <input type="text" readonly name="id_order" class="form-control" value="ORD000<?= $no_order; ?>">
                </div>
                <div class="form-group">
                  <label for="">No Meja</label>
                  <select name="meja" class="form-control" required>
                    <option selected value="0">-- Pilih no meja --</option>
                    <?php foreach ($no_meja as $meja) : ?>
                      <option value="<?= $meja['meja_id'] ?>"><?= $meja['meja_id'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Keterangan</label>
                  <textarea name="keterangan" class="form-control"></textarea>
                </div>
              </div>
              <div class="col-md-8">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>Keterangan</th>
                      <th>Harga</th>
                      <th>Jumlah</th>
                      <th>Total</th>
                      <th>Option</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1;
                    foreach ($list_pesanan as $pesanan) :
                      $masakan = mysqli_query($kon, "SELECT * FROM tb_masakan WHERE id_masakan = '$pesanan[id_masakan]' ");
                      $query_masakan = mysqli_fetch_assoc($masakan);
                    ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $query_masakan['nama_masakan'] ?></td>
                        <td><?= $pesanan['keterangan_dorder'] ?></td>
                        <td>Rp. <?= rupiah($query_masakan['harga_masakan']) ?></td>
                        <td align="center"><?= $pesanan['jumlah_dorder'] ?></td>
                        <td>Rp. <?= rupiah($query_masakan['harga_masakan'] * $pesanan['jumlah_dorder']) ?></td>
                        <td>
                          <a href="fungsi/hapusOrder.php?id=<?= $pesanan['id_dorder'] ?>" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <td align="right" colspan="5"><strong>Total Harga : </strong></td>
                      <th colspan="2">Rp. <?= rupiah($hartot['hartot']) ?></th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Apakah Anda yakin pesanan sudah benar?')">Proses</button>
          </div>
        </form>
      </div>
    </div>
  </div>