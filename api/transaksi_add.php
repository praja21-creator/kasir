<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
$tanggal = $data['tanggal'] ?? date('Y-m-d');

if (!$data) {
  echo json_encode([
    'status' => false,
    'step' => 'json',
    'raw' => $raw
  ]);
  exit;
}

$userName = trim($data['userName'] ?? '');
$items = $data['items'] ?? [];

if ($userName === '' || empty($items)) {
  echo json_encode([
    'status' => false,
    'step' => 'validasi',
    'userName' => $userName,
    'items' => $items
  ]);
  exit;
}

/* === USER === */
$qUser = mysqli_query($conn, "SELECT id FROM users WHERE nama='$userName'");
if (!$qUser) {
  echo json_encode([
    'status' => false,
    'step' => 'select_user',
    'error' => mysqli_error($conn)
  ]);
  exit;
}

if (mysqli_num_rows($qUser)) {
  $u = mysqli_fetch_assoc($qUser);
  $user_id = $u['id'];
} else {
  $qInsUser = mysqli_query($conn, "INSERT INTO users(nama) VALUES('$userName')");
  if (!$qInsUser) {
    echo json_encode([
      'status' => false,
      'step' => 'insert_user',
      'error' => mysqli_error($conn)
    ]);
    exit;
  }
  $user_id = mysqli_insert_id($conn);
}

/* === TRANSAKSI === */
foreach ($items as $item) {
  $produk_id = (int)$item['produk_id'];
  $qty = (int)$item['qty'];

  $qProduk = mysqli_query(
    $conn,
    "SELECT harga FROM produk WHERE id_produk=$produk_id"
  );

  if (!$qProduk) {
    echo json_encode([
      'status' => false,
      'step' => 'select_produk',
      'produk_id' => $produk_id,
      'error' => mysqli_error($conn)
    ]);
    exit;
  }

  $p = mysqli_fetch_assoc($qProduk);
  if (!$p) {
    echo json_encode([
      'status' => false,
      'step' => 'produk_tidak_ada',
      'produk_id' => $produk_id
    ]);
    exit;
  }

  $harga = $p['harga'];
  $subtotal = $harga * $qty;

  $qIns = mysqli_query($conn, "
  INSERT INTO transaksi (user_id, produk_id, qty)
  VALUES ($user_id, $produk_id, $qty)
");


  if (!$qIns) {
    echo json_encode([
      'status' => false,
      'step' => 'insert_transaksi',
      'error' => mysqli_error($conn)
    ]);
    exit;
  }
}

// Jika sampai sini berarti semua transaksi berhasil
echo json_encode([
    'status' => true,
    'step' => 'selesai',
    'user_id' => $user_id,
    'items_count' => count($items)
]);
exit;

