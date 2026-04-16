  <!-- Header -->
  <?php
  $this->load->model('Notification_model');
  $user_id = $this->session->userdata('user_id');

  $notifications = $this->Notification_model->getByUser($user_id);
  $unread_count = $this->Notification_model->countUnread($user_id);
  ?>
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
          z-index: 10000;
        }

        .notification-btn {
          z-index: 10001;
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
          top: 67px;
          width: 330px;
          background: #ffffff;
          border-radius: 12px;
          box-shadow: 0 15px 35px rgba(0, 0, 0, .2);
          display: none;
          z-index: 9999;
          overflow: hidden;
          margin-top: 8px;
          margin-right: 6px;

        }

        /* HEADER & FOOTER */
        .notif-header,
        .notif-footer {
          padding: 12px 14px;
          font-weight: 600;
          border-bottom: 1px solid #eee;
        }

        .notif-footer {
          padding: 10px 10px;
          border: 1px solid #e4e7ec;
          text-align: center;
          border-radius: 12px;
          margin-top: 8px;
          margin-right: 6px;
          margin-left: 6px;
          margin-bottom: 8px;
        }

        .notif-footer a {
          font-size: 13px;
          text-decoration: none;
          color: inherit;
          display: block;
        }

        /* LIST */
        .notif-list {
          list-style: none;
          margin: 0;
          padding: 0;
          max-height: 240px;
          overflow-y: auto;
          /* Firefox */
          scrollbar-width: none;

          /* IE & Edge lama */
          -ms-overflow-style: none;
        }

        /* Chrome, Edge, Safari */
        .notif-list::-webkit-scrollbar {
          width: 0;
          height: 0;
        }

        .notif-list a {
          text-decoration: none;
        }

        .notif-list li {
          margin-right: 6px;
          margin-left: 6px;
          padding: 10px 12px;
          border-radius: 12px;
          border-bottom: 1px solid #f1f1f1;
          cursor: pointer;
        }

        .notif-item {
          display: flex;
          align-items: flex-start;
          gap: 10px;
          padding: 10px 14px;
          border-radius: 12px;
          cursor: pointer;
        }

        .notif-item:hover {
          background: #f9fafb;
        }

        /* FOTO BULAT */
        .notif-avatar {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          object-fit: cover;
          flex-shrink: 0;
        }

        /* ISI TEKS */
        .notif-content strong {
          display: block;
          font-size: 13px;
        }

        .notif-content p {
          margin: 4px 0;
          font-size: 12px;
          color: #555;
        }

        .notif-content span {
          font-size: 11px;
          color: #888;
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
          </div>

          <ul class="notif-list">
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="User">
              <div class="notif-content">
                <strong>User baru</strong>
                <p>Akun pengguna ditambahkan</p>
                <span>User 2 menit lalu</span>
              </div>
            </li>

            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Peminjaman">
              <div class="notif-content">
                <strong>Peminjaman</strong>
                <p>Ada peminjaman baru</p>
                <span>User 10 menit lalu</span>
              </div>
            </li>

            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
            </li>
            <li class="notif-item">
              <img src="<?= base_url('assets/img/users/user.jpg') ?>" class="notif-avatar" alt="Pengembalian">
              <div class="notif-content">
                <strong>Pengembalian</strong>
                <p>Alat telah dikembalikan</p>
                <span>Pengawas 1 jam lalu</span>
              </div>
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
