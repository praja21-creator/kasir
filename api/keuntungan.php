<?php
require_once '../config.php';

$query = mysqli_query($conn, "SELECT * FROM keuntungan ORDER BY bulan ASC");
$data = [];
while($row = mysqli_fetch_assoc($query)){
    $data[] = (int)$row['jumlah'];
}

header('Content-Type: application/json');
echo json_encode(['data'=>$data]);
