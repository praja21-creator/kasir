<?php
header('Content-Type: application/json');
require_once '../config.php';

$query = mysqli_query($conn, "
  SELECT 
    t.id,
    t.user_id,
    u.nama AS nama_user,
    t.produk_id,
    p.nama AS nama,
    p.tipe,
    p.harga,
    t.qty,
    (p.harga * t.qty) AS subtotal,
    t.created_at
  FROM transaksi t
  JOIN users u ON t.user_id = u.id
  JOIN produk p ON t.produk_id = p.id_produk
  ORDER BY t.created_at DESC
");




$data = [];
while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode([
    "status" => true,
    "data" => $data
]);
