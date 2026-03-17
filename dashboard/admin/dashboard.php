<?php  
$date = date('d-m-Y');

$total_bayar = mysqli_query($kon, "SELECT SUM(totbar_transaksi) AS totbar FROM tb_transaksi WHERE aTanggal_transaksi = '$date' ");
$total = mysqli_fetch_assoc($total_bayar);
$sudahbayar = mysqli_query($kon, "SELECT COUNT(*) AS sudah_bayar FROM tb_order WHERE status_order = '1' AND aTanggal_order = '$date' ");
$sudah = mysqli_fetch_assoc($sudahbayar);
$belumbayar = mysqli_query($kon, "SELECT COUNT(*) AS belum_bayar FROM tb_order WHERE status_order = '0' AND aTanggal_order = '$date' ");
$belum = mysqli_fetch_assoc($belumbayar);
$jumlahmakanan = mysqli_query($kon, "SELECT COUNT(*) AS makanan FROM tb_masakan ");
$makanan = mysqli_fetch_assoc($jumlahmakanan);
$jumlahpelanggan = mysqli_query($kon, "SELECT COUNT(*) AS pelanggan FROM tb_user WHERE id_level='5' ");
$pelanggan = mysqli_fetch_assoc($jumlahpelanggan);
$jumlahwaiter = mysqli_query($kon, "SELECT COUNT(*) AS waiter FROM tb_user WHERE id_level='2' ");
$waiter = mysqli_fetch_assoc($jumlahwaiter);
$jumlahkasir = mysqli_query($kon, "SELECT COUNT(*) AS kasir FROM tb_user WHERE id_level='3' ");
$kasir = mysqli_fetch_assoc($jumlahkasir);

?>

<div class="container mt-3">
		<div class="row no-gutter mb-2">
			<div class="card1-client d-flex align-items-center justify-content-center">
				<div class="col-md-9 text-center">
					<h5 class="card-title">Selamat Datang <?= $_SESSION['level'] ?></h5>
					<p class="card-text"><?= $_SESSION['nama_user'] ?></p>
				</div>
			</div>
		</div>

	<div class="row">
		<div class="col-md-3">
			<div class="card2 mb-3">
				<div class="card2-inner">
					<div class="card2-front">
						<i class="fa text-dark fa-money-check-alt p-3 mt-2 fa-4x"></i>
					</div>
					<div class="card2-back d-flex flex-column justify-content-center align-items-center">
						<h5 class="card-title mb-3">Total Penjualan hari ini : <?= $date ?></h5>
						<div class="d-flex gap-2">
							<?php if ($_SESSION['level'] == "Admin"): ?>
                        <a href="index.php?order">
                            <span class="btn btn-success btn-sm text-small"><?= $sudah['sudah_bayar'] ?> Sudah bayar</span>
                            <span class="btn btn-danger btn-sm text-small"><?= $belum['belum_bayar'] ?> Belum bayar</span>
                        </a>
                    <?php else : ?>
                        <a>
							<span class="btn btn-success btn-sm text-small"><?= $sudah['sudah_bayar'] ?> Sudah bayar</span>
							<span class="btn btn-danger btn-sm text-small"><?= $belum['belum_bayar'] ?> Belum bayar</span>
							</a>
                    <?php endif; ?>
							
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3">
			<div class="card2 mb-3">
				<div class="card2-inner">
					<div class="card2-front">
						<i class="fa fa-money-bill text-dark p-3 mt-2 fa-4x"></i>
					</div>
					<div class="card2-back d-flex flex-column justify-content-center align-items-center">
						<h5 class="card-title mb-3">Total Pendapatan hari ini : <?= $month; ?></h5>
						<span class="btn btn-success btn-sm text-small">Rp. <?= rupiah($total['totbar']) ?></span>
					</div>

				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card2 mb-3">
				<div class="card2-inner">
					<div class="card2-front">
					<i class="fa fa-burger-soda p-3 text-dark mt-2 fa-4x"></i>
					</div>
					<div class="card2-back d-flex flex-column justify-content-center align-items-center">
							<h6 class="card-title">Total Menu : </h6>
								<?php if ($_SESSION['level'] == "Admin"): ?>
                       <a href="index.php?makanan">
			        		<span class="btn btn-warning text-white btn-sm text-small"><?= $makanan['makanan'] ?> menu</span>
							</a>
                    <?php else : ?>
                        <a >
			        		<span class="btn btn-warning text-white btn-sm text-small"><?= $makanan['makanan'] ?> menu</span>
							</a>
                    <?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-3">
			<div class="card2 mb-3">
				<div class="card2-inner">
					<div class="card2-front">
					<i class="fa fa-book-user p-3 text-dark mt-2 fa-4x"></i>
					</div>
					<div class="card2-back d-flex flex-column justify-content-center align-items-center">
					<h6 class="card-title">Total Pegawai :</h6>
					 <?php if ($_SESSION['level'] == "Admin"): ?>
                          <a href="index.php?user">
			        		<span class="btn btn-primary btn-sm text-small"><?= $waiter['waiter'] ?> Waiter</span>
			        		<span class="btn btn-secondary btn-sm text-small"><?= $kasir['kasir'] ?> Kasir</span>
						</a>
                    <?php else : ?>
                         <a >
			        		<span class="btn btn-primary btn-sm text-small"><?= $waiter['waiter'] ?> Waiter</span>
			        		<span class="btn btn-secondary btn-sm text-small"><?= $kasir['kasir'] ?> Kasir</span>
						</a>
                    <?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3">
			<div class="card2 mb-3">
				<div class="card2-inner">
					<div class="card2-front">
					<i class="fa fa-book p-3 mt-2 text-dark fa-4x"></i>
					</div>
					<div class="card2-back d-flex flex-column justify-content-center align-items-center">
					<h6 class="card-title">Laporan</h6>
			        		<a href="index.php?laporan">
			        			<span class="btn btn-danger btn-sm text-small"><i class="fa fa-eye"></i> Lihat laporan</span>
			        		</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card2 mb-3">
				<div class="card2-inner">
					<div class="card2-front">
					<i class="fa fa-book-user text-dark p-3 mt-2 fa-4x"></i>
					</div>
					<div class="card2-back d-flex flex-column justify-content-center align-items-center">
					<h6 class="card-title">Total Pelanggan :</h6>
						<?php if ($_SESSION['level'] == "Admin"): ?>
                         <a href="index.php?user">
			        		<span class="btn btn-secondary btn-sm text-small"><?= $pelanggan['pelanggan'] ?> Pelanggan</span>
						</a>
                    <?php else : ?>
                     <a>
			        		<span class="btn btn-secondary btn-sm text-small"><?= $pelanggan['pelanggan'] ?> Pelanggan</span>
						</a>
                    <?php endif; ?>
						</div>
				</div>
			</div>
		</div>
	</div>
</div>