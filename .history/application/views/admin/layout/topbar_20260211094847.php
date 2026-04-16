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
      <div style="position: relative;">
        <button style="background: none;
	border: none;
	cursor: pointer;
	font-size: 18px;
	position: relative;" id="notifBtn">
          <i class="fas fa-bell"></i>
          <span style="	position: absolute;
	top: -6px;
	right: -6px;
	background: #f04438;
	color: #fff;
	font-size: 11px;
	padding: 2px 6px;
	border-radius: 50%;" id="notifCount">3</span>
        </button>

        <div style="	position: absolute;
	right: 0;
	top: 42px;
	width: 300px;
	background: #fff;
	border-radius: 12px;
	box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
	display: none;
	z-index: 9999;" id="notifDropdown">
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
