<?php
include '../../koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_order = $_POST['id_order'];

    // Update status_order jadi 1 (PROSES → SELESAI)
    $query = "UPDATE tb_order SET status_order = 1 WHERE id_order = '$id_order'";
    $result = mysqli_query($kon, $query);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Status order berhasil diperbarui.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status order.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>
