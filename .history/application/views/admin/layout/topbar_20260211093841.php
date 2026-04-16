  <!-- Header -->
  <header class="header">
    <div class="header-left">
      <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
      </button>
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Cari...">
      </div>
    </div>

    <div class="header-right">
      <div class="notification-wrapper">
        <button class="notification-btn" id="notifBtn">
          <i class="fas fa-bell"></i>
          <span class="notification-count" id="notifCount">3</span>
        </button>

        <div class="notification-dropdown" id="notifDropdown">
          <div class="notif-header">
            <span>Notifikasi</span>
            <small id="clearNotif">Tandai semua dibaca</small>
          </div>

          <ul class="notif-list">
            <li>
              <strong>User baru</strong>
              <p>Akun pengguna ditambahkan</p>
              <span>2 menit lalu</span>
            </li>
            <li>
              <strong>Peminjaman</strong>
              <p>Ada peminjaman baru</p>
              <span>10 menit lalu</span>
            </li>
            <li>
              <strong>Pengembalian</strong>
              <p>Alat telah dikembalikan</p>
              <span>1 jam lalu</span>
            </li>
          </ul>

          <div class="notif-footer">
            <a href="#">Lihat semua</a>
          </div>
        </div>
      </div>

      <div class="theme-toggle">
        <input type="checkbox" id="themeSwitch">
        <label for="themeSwitch">
          <i class="fa-regular fa-sun"></i>
          <i class="fa-solid fa-moon"></i>
          <div class="toggle-slider"></div>
        </label>
      </div>
    </div>
  </header>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const btn = document.getElementById("notifBtn");
      const dropdown = document.getElementById("notifDropdown");

      btn.addEventListener("click", function(e) {
        e.stopPropagation();
        dropdown.style.display =
          dropdown.style.display === "block" ? "none" : "block";
      });

      document.addEventListener("click", function() {
        dropdown.style.display = "none";
      });
    });
  </script>
