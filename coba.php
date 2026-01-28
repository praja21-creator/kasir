<?php
require_once 'config.php';
$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>
<style>
/* Style sederhana untuk demo */
body { font-family: sans-serif; margin: 0; padding: 0; }

.btn-green { background: #4CAF50; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; }

table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }

/* MODAL */
.modal {
    display: none;
    position: fixed;   /* Pasti di layar */
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.modal-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: 300px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.modal-box input { width: 100%; padding: 7px; margin-bottom: 10px; }
.modal-action { display: flex; justify-content: space-between; }
</style>
</head>
<body>

<h2>Daftar Barang</h2>
<button class="btn-green" onclick="openModal()">+ Tambah Barang</button>

<div class="table-box">
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Merk</th>
        <th>Tipe</th>
        <th>Harga</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    while($row = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>{$no}</td>
                <td>".htmlspecialchars($row['nama'])."</td>
                <td>".htmlspecialchars($row['tipe'])."</td>
                <td>Rp ".number_format($row['harga'])."</td>
              </tr>";
        $no++;
    }
    ?>
    </tbody>
  </table>
</div>

<!-- MODAL HARUS DI SINI, LANGSUNG DI BODY -->
<div class="modal" id="modal">
  <div class="modal-box">
    <h3>Tambah Barang</h3>
    <form id="formTambahBarang">
      <input type="text" name="nama" placeholder="Merk barang" required>
      <input type="text" name="tipe" placeholder="Tipe barang" required>
      <input type="number" name="harga" placeholder="Harga" required>
      <div class="modal-action">
        <button type="submit" class="btn-green">Simpan</button>
        <button type="button" onclick="closeModal()">Batal</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('modal').style.display = 'none';
}
</script>

</body>
</html>
