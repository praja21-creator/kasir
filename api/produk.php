<?php
header('Content-Type: application/json');
require_once '../config.php';

$query = mysqli_query($conn, "SELECT id_produk, nama, tipe, harga FROM produk");
$data = [];
while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode([
    "status" => true,
    "data" => $data
]);
