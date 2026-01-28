<?php
header('Content-Type: application/json');
require_once '../config.php';

$query = mysqli_query($conn, "
  SELECT 
    t.id,
    u.nama AS nama_user,
    p.nama AS nama_produk,
    t.qty,
    t.created_at
  FROM transaksi t
  JOIN users u ON t.user_id = u.id
  JOIN produk p ON t.produk_id = p.id_produk
  ORDER BY t.created_at DESC
  LIMIT 10
");

$data = [];
while($row = mysqli_fetch_assoc($query)){
  $data[] = $row;
}

echo json_encode([
  "status" => true,
  "data" => $data
]);
