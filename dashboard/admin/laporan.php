<div class="container mt-3">
    <?php if (isset($_SESSION['pesan'])) : ?>
        <?= $_SESSION['pesan'] ?>
    <?php unset($_SESSION['pesan']); endif; ?>
    <div class="card">
        <div class="card-header">
            Laporan
        </div>
        <div class="card-body">
        <form method="post" action="" class="d-flex flex-column align-items-start mb-3">
    <div class="mb-2">
        <label for="tglawal" class="form-label">Tanggal Awal:</label>
        <input type="date" id="tglawal" name="tglawal" class="form-control" required <?= isset($_POST['tglawal']) ? 'value="' . $_POST['tglawal'] . '"' : '' ?>>
    </div>
    <div class="mb-2">
        <label for="tglakhir" class="form-label">Tanggal Akhir:</label>
        <input type="date" id="tglakhir" name="tglakhir" class="form-control" required <?= isset($_POST['tglakhir']) ? 'value="' . $_POST['tglakhir'] . '"' : '' ?>>
    </div>
    <div class="d-flex ">
        <button type="submit" name="filter" class="btn btn-info me-3 mr-2 ">Filter</button>
        <!-- Clear Filter Button -->
        <button type="submit" name="clear_filter" class="btn btn-danger">Clear Filter</button>
    </div>
</form>

            <a href="admin/semua_laporan.php" target="_blank" class="btn btn-primary btn-sm mb-3">Print semua laporan <i class="fa fa-print"></i></a>
            <a href="fungsi/export_excel.php?tglawal=<?= $_POST['tglawal'] ?>&tglakhir=<?= $_POST['tglakhir'] ?>" target="_blank" class="btn btn-success btn-sm mb-3">Export ke Excel <i class="fa fa-file-excel"></i></a>
            <table class="table table-bordered table-hover table-striped" id="tabel">
                <thead>
                    <tr> 
                        <th>No</th>
                        <th>No Order</th>
                        <th>No Meja</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Transaksi</th>
                        <th>Total Bayar</th>
                        <th>Diskon</th>
                        <th>Total Bayar (Diskon)</th>
                        <th>Option</th>
                    </tr>
                </thead>
            <?php

                if (isset($_POST['clear_filter'])) {
                    // If 'Clear Filter' is pressed, reset the filters and show all data
                    unset($_POST['tglawal']);
                    unset($_POST['tglakhir']);
                    $transaksi = mysqli_query($kon, "SELECT * FROM tb_transaksi ORDER BY id_transaksi DESC");
                } else {
                    if (isset($_POST['filter'])) {
                        $tgl_awal = $_POST['tglawal'];
                        $tgl_akhir = $_POST['tglakhir'];

                        // Query for transactions within the selected date range
                        $transaksi = mysqli_query($kon, "
                            SELECT * FROM tb_transaksi 
                            WHERE DATE(FROM_UNIXTIME(tanggal_transaksi)) BETWEEN '$tgl_awal' AND '$tgl_akhir'
                            ORDER BY id_transaksi DESC
                        ");
                    } else {
                        // Default: display all transactions
                        $transaksi = mysqli_query($kon, "SELECT * FROM tb_transaksi ORDER BY id_transaksi DESC");
                    }
                }
                

                $i = 1;
                while ($row = mysqli_fetch_assoc($transaksi)) :
                    $user_query =  mysqli_query($kon, "SELECT * FROM tb_user WHERE id_user = '$row[id_user]'");
                    $user = mysqli_fetch_assoc($user_query);

                    $order_query = mysqli_query($kon, "SELECT * FROM tb_order WHERE id_order = '{$row['id_order']}'");
                    $oq = mysqli_fetch_assoc($order_query);
                    
                ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $row['id_order'] ?></td>
                        <td><?= $oq['meja_order'] ?></td>
                        <td><?= $user['nama_user'] ?></td>
                        <td><?= date('d-m-Y H:i', $oq['tanggal_order']) ?></td>
                        <td>Rp. <?= rupiah($row['hartot_transaksi']) ?></td>
                        <td><?= $row['diskon_transaksi'] ?>%</td>
                        <td>Rp. <?= rupiah($row['totbar_transaksi']) ?></td>
                        <td>
                            <a href="admin/print_struk.php?id_order=<?= $row['id_order'] ?>" target="_blank" class="btn btn-primary text-white btn-sm text-small"><i class="fas fa-print"></i></a>                         
                           

                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
