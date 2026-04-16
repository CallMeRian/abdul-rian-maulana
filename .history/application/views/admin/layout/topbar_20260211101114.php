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
      <style>
        /* ===== NOTIFICATION DROPDOWN ===== */
        .notification-wrapper {
          position: relative;
        }

        .notification-btn {
          background: none;
          border: none;
          cursor: pointer;
          font-size: 18px;
          position: relative;
        }

        .notification-count {
          position: absolute;
          top: -6px;
          right: -6px;
          background: #f04438;
          color: #fff;
          font-size: 11px;
          padding: 2px 6px;
          border-radius: 50%;
        }

        /* KOTAK DROPDOWN */
        .notification-dropdown {
          position: absolute;
          right: 0;
          top: 47px;
          width: 300px;
          background: #ffffff;
          border-radius: 12px;
          box-shadow: 0 15px 35px rgba(0, 0, 0, .2);
          display: none;
          z-index: 9999;
          overflow: hidden;
        }

        /* HEADER & FOOTER */
        .notif-header,
        .notif-footer {
          padding: 12px 14px;
          font-weight: 600;
          border-bottom: 1px solid #eee;
        }

        .notif-footer {
          font-size: 0.875rem;
          /* text-theme-sm */
          box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
          /* shadow-theme-xs */
          margin-top: 0.75rem;
          /* mt-3 */
          display: flex;
          /* flex */
          justify-content: center;
          /* justify-center */
          border-radius: 0.5rem;
          /* rounded-lg */
          border: 1px solid #d1d5db;
          /* border-gray-300 */
          background-color: #ffffff;
          /* bg-white */
          padding: 0.75rem;
          /* p-3 */
          font-weight: 500;
          /* font-medium */
          color: #374151;
          /* text-gray-700 */
          text-decoration: none;
          transition: all 0.2s ease;
        }

        /* LIST */
        .notif-list {
          list-style: none;
          margin: 0;
          padding: 0;
          max-height: 240px;
          overflow-y: auto;

        }

        .notif-list li {
          padding: 12px 14px;
          border-bottom: 1px solid #f1f1f1;
          cursor: pointer;
        }

        .notif-list li:hover {
          background: #f9fafb;
        }

        .notif-list strong {
          display: block;
          font-size: 13px;
        }

        .notif-list p {
          margin: 4px 0;
          font-size: 12px;
          color: #555;
        }


        .notif-list span {
          font-size: 11px;
          color: #888;
        }
      </style>

      <div class="notification-wrapper">
        <button class="notification-btn" id="notifBtn" type="button">
          <i class="fas fa-bell"></i>
          <span class="notification-count" id="notifCount">3</span>
        </button>

        <div class="notification-dropdown" id="notifDropdown">
          <div class="notif-header">
            <span>Notifikasi</span>
            <small>Tandai semua dibaca</small>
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

      if (!btn || !dropdown) return;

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
