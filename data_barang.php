<?php
require_once 'config.php';

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
   <link rel="stylesheet" href="barang.css"> 
  <style>


/* SIDEBAR */
/* ===== SIDEBAR MODERN ===== */
.sidebar {
  width: 90px;
  height: calc(100vh - 40px);
  margin: 0px;
  border-radius: 30px;
  background: rgba(255,255,255,0.45);
  backdrop-filter: blur(14px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.18);
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* LOGO */
.logo {
  font-size: 28px;
  margin: 25px 0 35px;
}

/* NAV RESET */
.nav {
  list-style: none;
  padding: 0;
  margin: 0;
  width: 100%;
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 22px;
}

/* ITEM */
.nav-item {
  width: 60px;
  height: 60px;
  border-radius: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: #666;
  position: relative;
  z-index: 2;
   transition: all 0.35s cubic-bezier(.4,0,.2,1);
}

/* ICON */
.nav-item .icon {
  font-size: 24px;
  line-height: 1;
}

/* TEXT (DISABLE DULU BIAR GAK NGACO) */
.nav-item .text {
  display: none;
}

/* ACTIVE */
.nav-item.active {
  color: #fff;
}

/* INDICATOR (INI KUNCI UTAMA) */
.nav-indicator {
  position: absolute;
  width: 60px;
  height: 60px;
  border-radius: 18px;
  background: linear-gradient(135deg,#ff9800,#ff6f00);
  border-radius: 18px;
  left: 50%;
  transform: translateX(-50%);
  top: 0;
  z-index: 1;
  transition: top 0.35s cubic-bezier(.4,0,.2,1);
  box-shadow: 0 14px 28px rgba(255,152,0,0.55);
  z-index: 1;
}


/* LOGO */
.logo {
  font-size: 28px;
  margin-bottom: 30px;
}

/* NAV */
.nav {
  position: relative;
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 30px;
  width: 100%;
  align-items: center;
}

/* ITEM */
.nav-item {
  width: 70px;
  height: 55px;
  border-radius: 18px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: #555;
  transition: all 0.35s cubic-bezier(.4,0,.2,1);
  position: relative;
  z-index: 2;
}

/* ICON */
.nav-item .icon {
  font-size: 22px;
}

/* TEXT */
.nav-item .text {
  font-size: 11px;
  margin-top: 3px;
  opacity: 0;
  transform: translateY(5px);
  transition: all 0.3s ease;
}

/* HOVER */
.nav-item:hover {
  color: #ff9800;
}
.nav-item:hover .text {
  opacity: 1;
  transform: translateY(0);
}

/* ACTIVE */
.nav-item.active {
  color: #fff;
}

/* INDICATOR */
.nav-indicator {
  position: absolute;
  width: 70px;
  height: 55px;
  background: linear-gradient(135deg, #ff9800, #ff6f00);
  border-radius: 18px;
  top: 0;
  transition: all 0.45s cubic-bezier(.68,-0.55,.27,1.55);
  box-shadow: 0 10px 25px rgba(255,152,0,0.6);
  z-index: 1;
}


/* CONTENT */
.content {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20px;
}


* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  min-height: 100vh;
  background: linear-gradient(135deg, #f5f5f5, #ececec);
  margin: 0; 
  padding: 0;
}

/* LAYOUT */
.app {
  display: flex;
  padding: 20px;
  gap: 30px;
}

    /* Tambahan CSS modal agar muncul di atas layout lama */
    .modal {
        display: none;             /* default hidden */
        position: fixed;           /* tetap di layar */
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0,0,0,0.5);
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

    .modal-box input {
        width: 100%;
        padding: 7px;
        margin-bottom: 10px;
    }

    .modal-action {
        display: flex;
        justify-content: space-between;
    }

    table tbody tr { transition: opacity 0.3s ease; }
  </style>
</head>
<body>
<div class="app">

  <!-- SIDEBAR -->
<!-- SIDEBAR BARU -->
<div class="sidebar">
  <div class="logo"></div>

  <ul class="nav">
    <li class="nav-item " data-link="index.html">
      <span class="icon">🏠</span>
      <span class="text">Dashboard</span>
    </li>
    <li class="nav-item" data-link="diagram.html">
      <span class="icon">📈</span>
      <span class="text">Diagram</span>
    </li>
    <li class="nav-item active" data-link="data_barang.html">
      <span class="icon">📦</span>
      <span class="text">Produk</span>
    </li>

    <div class="nav-indicator"></div>
  </ul>
</div>


   
  <!-- KONTEN -->
  <main class="content">

    <!-- BUTTON -->
    <div class="top-action">
      <button class="btn-green">Daftar barang</button>
    </div>

    <!-- Tombol Tambah Barang -->
    <button class="btn-green" onclick="openModal()">+ Tambah Barang</button>

    <!-- TABLE -->
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>no.</th>
            <th>merk.</th>
            <th>tipe.</th>
            <th>harga.</th>
          </tr>
        </thead>
        <tbody>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($query)) :
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td><?= htmlspecialchars($row['tipe']) ?></td>
    <td>Rp <?= number_format($row['harga']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
      </table>
    </div>

  </main>
</div>

<!-- MODAL (letakkan di dalam body, tetap di akhir supaya z-index muncul) -->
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
function openModal() { document.getElementById('modal').style.display = 'flex'; }
function closeModal() { document.getElementById('modal').style.display = 'none'; }

/* AJAX Tambah Barang */
document.getElementById('formTambahBarang').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('tambah_barang.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if(res.status === 'success') {
            const tbody = document.querySelector('table tbody');
            const row = document.createElement('tr');
            const no = tbody.querySelectorAll('tr').length + 1;

            row.innerHTML = `
                <td>${no}</td>
                <td>${res.data.nama}</td>
                <td>${res.data.tipe}</td>
                <td>Rp ${Number(res.data.harga).toLocaleString()}</td>
            `;
            row.style.opacity = 0;
            tbody.appendChild(row);
            setTimeout(()=>row.style.opacity=1,50);

            this.reset();
            closeModal();
        } else {
            alert('Gagal menambahkan barang: '+res.message);
        }
    })
    .catch(err => console.error(err));
});
const items = document.querySelectorAll('.nav-item');
const indicator = document.querySelector('.nav-indicator');

function moveIndicator(el){
  indicator.style.top = el.offsetTop + 'px';
}

items.forEach(item => {
  item.addEventListener('click', (e) => {
    
    // 1. Cek: Kalau tombol yang dipencet adalah halaman yang sedang aktif, jangan lakukan apa-apa.
    if(item.classList.contains('active')) return;

    // 2. Jalankan Animasi UI (Pindah kelas active & geser kotak oren)
    items.forEach(i => i.classList.remove('active'));
    item.classList.add('active');
    moveIndicator(item);

    // 3. INI KUNCINYA: Tahan perpindahan halaman!
    const link = item.getAttribute('data-link');
    if(link) {
      // Kita beri jeda 400ms (0.4 detik).
      // Karena di CSS kamu 'transition: 0.35s', jadi kita tunggu sampai animasi selesai.
      setTimeout(() => {
        window.location.href = link;
      }, 350); 
    }
  });
});




// posisi awal
const activeItem = document.querySelector('.nav-item.active');
if(activeItem) moveIndicator(activeItem);

</script>
</body>
</html>