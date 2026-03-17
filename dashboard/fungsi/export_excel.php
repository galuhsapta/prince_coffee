<?php
include '../../koneksi.php';
if (!$kon) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=laporan_transaksi_" . date('Y-m-d') . ".xls");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: private", false);

$query = "SELECT * FROM tb_transaksi ORDER BY id_transaksi DESC";
$transaksi = mysqli_query($kon, $query);

if (mysqli_num_rows($transaksi) > 0) {
    echo "<table border='1' cellpadding='5'>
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
                </tr>
            </thead>
            <tbody>";

    $i = 1;
    while ($row = mysqli_fetch_assoc($transaksi)) {
        $user_query = mysqli_query($kon, "SELECT * FROM tb_user WHERE id_user = '$row[id_user]'");
        $user = mysqli_fetch_assoc($user_query);
        
        $order_query = mysqli_query($kon, "SELECT * FROM tb_order WHERE id_order = '{$row['id_order']}'");
        $oq = mysqli_fetch_assoc($order_query);

        $meja_order = isset($oq['meja_order']) ? $oq['meja_order'] : 'N/A'; // Default jika data tidak ada
        $nama_user = isset($user['nama_user']) ? $user['nama_user'] : 'N/A'; // Default jika data tidak ada
        $tanggal_order = isset($oq['tanggal_order']) ? date('d-m-Y H:i', $oq['tanggal_order']) : 'N/A'; // Default jika data tidak ada
        $hartot_transaksi = isset($row['hartot_transaksi']) ? number_format($row['hartot_transaksi']) : 'N/A'; // Default jika data tidak ada
        $diskon_transaksi = isset($row['diskon_transaksi']) ? $row['diskon_transaksi'] . '%' : 'N/A'; // Default jika data tidak ada
        $totbar_transaksi = isset($row['totbar_transaksi']) ? number_format($row['totbar_transaksi']) : 'N/A'; // Default jika data tidak ada

        echo "<tr>
                <td>" . $i++ . "</td>
                <td>" . $row['id_order'] . "</td>
                <td>" . $meja_order . "</td>
                <td>" . $nama_user . "</td>
                <td>" . $tanggal_order . "</td>
                <td>Rp. " . $hartot_transaksi . "</td>
                <td>" . $diskon_transaksi . "</td>
                <td>Rp. " . $totbar_transaksi . "</td>
            </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "Tidak ada data transaksi.";
}
?>
