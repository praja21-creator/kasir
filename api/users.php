<?php
header('Content-Type: application/json');
require_once '../config.php'; // file koneksi ke DB

$res = ["status"=>false,"data"=>[]];

$query = mysqli_query($conn, "SELECT id, nama FROM users ORDER BY nama ASC");
if($query){
    $users = [];
    while($row = mysqli_fetch_assoc($query)){
        $users[] = $row;
    }
    $res['status'] = true;
    $res['data'] = $users;
}

echo json_encode($res);
