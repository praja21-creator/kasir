<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $tipe  = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga = (int) $_POST['harga'];

    $result = mysqli_query($conn, "INSERT INTO produk (nama, tipe, harga) VALUES ('$nama', '$tipe', '$harga')");

    if ($result) {
        $id = mysqli_insert_id($conn);
        echo json_encode([
            'status' => 'success',
            'data' => [
                'id' => $id,
                'nama' => $nama,
                'tipe' => $tipe,
                'harga' => $harga
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
}
?>
