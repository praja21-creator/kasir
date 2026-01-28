 <div class="sidebar">
  <ul class="nav">
    <li class="nav-item active">
      <a href="#">
        <span class="icon">🏠</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="#"><span class="icon">👤</span></a>
    </li>
    <li class="nav-item">
      <a href="#"><span class="icon">💬</span></a>
    </li>
    <li class="nav-item">
      <a href="#"><span class="icon">📷</span></a>
    </li>
    <li class="nav-item">
      <a href="#"><span class="icon">⚙️</span></a>
    </li>

    <div class="nav-indicator"></div>
  </ul>
</div>
 .sidebar {
  display: flex;
  justify-content: center;
  padding-top: 30px;
}

/* NAV LIST */
.sidebar .nav {
  list-style: none;
  padding: 0;
  margin: 0;
  width: 90px;
  position: relative;
}

/* ITEM */
.sidebar .nav-item {
  height: 70px;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  z-index: 2;
}

.sidebar .nav-item a {
  color: #555;
  font-size: 22px;
  text-decoration: none;
  z-index: 3;
}

/* ACTIVE ICON */
.sidebar .nav-item.active a {
  color: #2196f3;
}

/* INDICATOR */
.nav-indicator {
  position: absolute;
  top: 0;
  left: 50%;
  width: 56px;
  height: 56px;
  background: #fff;
  border-radius: 50%;
  transform: translateX(-50%);
  transition: 0.35s ease;
  z-index: 1;
}

/* MOVE INDICATOR */
.sidebar .nav-item:nth-child(1).active ~ .nav-indicator { top: 0; }
.sidebar .nav-item:nth-child(2).active ~ .nav-indicator { top: 70px; }
.sidebar .nav-item:nth-child(3).active ~ .nav-indicator { top: 140px; }
.sidebar .nav-item:nth-child(4).active ~ .nav-indicator { top: 210px; }
.sidebar .nav-item:nth-child(5).active ~ .nav-indicator { top: 280px; }
/* ICON DEFAULT */
.sidebar .nav-item a {
  font-size: 22px;
  color: #777;
  transition: 0.35s ease;
}

/* ICON ACTIVE MASUK KE BULAT */
.sidebar .nav-item.active a {
  color: #2196f3;
  transform: translateY(-6px) scale(1.15);
}

/* ICON NON ACTIVE TURUN */
.sidebar .nav-item:not(.active) a {
  opacity: 0.6;
  transform: scale(0.95);
}

/* BULATAN */
.nav-indicator {
  display: flex;
  justify-content: center;
  align-items: center;
}

/* ICON DI ATAS BULAT */
.sidebar .nav-item.active {
  z-index: 5;
}
.sidebar .nav-item a {
  transition: transform 0.35s cubic-bezier(.68,-0.55,.27,1.55),
              color 0.25s ease,
              opacity 0.25s ease;
}
/* =========================
   WARNA ACTIVE / NON ACTIVE
========================= */

/* ICON DEFAULT (NON ACTIVE) */
.sidebar .nav-item a {
  color: #9aa0a6;          /* abu lembut */
  transition: 0.35s ease;
}

/* ITEM ACTIVE */
.sidebar .nav-item.active a {
  color: #ffffff;          /* icon putih */
  transform: translateY(-6px) scale(1.15);
}

/* NON ACTIVE LEBIH PUDAR */
.sidebar .nav-item:not(.active) a {
  opacity: 0.45;
}

/* BULATAN ACTIVE */
.nav-indicator {
  background: linear-gradient(135deg, #42a5f5, #1e88e5);
  box-shadow: 0 10px 25px rgba(33,150,243,.45);
}

/* OPTIONAL: HOVER */
.sidebar .nav-item:hover a {
  opacity: 0.85;
}
const list = document.querySelectorAll('.list');

function activeLink() {
  list.forEach(item => item.classList.remove('active'));
  this.classList.add('active');
}

list.forEach(item => item.addEventListener('click', activeLink));

