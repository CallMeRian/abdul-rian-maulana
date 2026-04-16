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
        .notification-topbar {
          position: relative;
          z-index: 10000;
        }


        .notification-btn-topbar {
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


        /* ===== DARK MODE NOTIFICATION ===== */

        body.dark-mode .notification-dropdown {
          background: #24243a;
          box-shadow: 0 15px 35px rgba(0, 0, 0, .6);
        }

        body.dark-mode .notif-header,
        body.dark-mode .notif-footer {
          border-color: #2f2f45;
          color: #e0e0e0;
        }

        body.dark-mode .notif-footer {
          border: 1px solid #2f2f45;
        }

        body.dark-mode .notif-item:hover,
        body.dark-mode .notif-list li:hover {
          background: #2f2f45;
        }

        body.dark-mode .notif-content p {
          color: #cfcfe8;
        }

        body.dark-mode .notif-content span,
        body.dark-mode .notif-list span {
          color: #9ca3af;
        }

        body.dark-mode .notif-list li {
          border-bottom: 1px solid #2f2f45;
        }

        body.dark-mode .notification-count {
          background: #ef4444;
          color: white;
        }

        /* ===== MOBILE VERSION ===== */
        @media (max-width: 768px) {
          .notification-topbar {
            position: static;
            /* Agar dropdown bisa full width */
          }

          .notification-btn-topbar {
            font-size: 20px;
            /* Sedikit lebih besar untuk mobile */
            padding: 8px;
          }

          .notification-count {
            top: -4px;
            right: -4px;
            font-size: 10px;
            padding: 2px 5px;
          }

          /* Dropdown full width untuk mobile */
          .notification-dropdown {
            position: fixed;
            /* Ubah dari absolute ke fixed */
            top: 60px;
            /* Sesuaikan dengan tinggi header Anda */
            left: 0;
            right: 0;
            width: 100%;
            max-width: 100%;
            margin: 0;
            border-radius: 0;
            /* Hilangkan border radius */
            height: calc(100vh - 60px);
            /* Sisa tinggi layar setelah header */
            display: none;
            flex-direction: column;
            background: #ffffff;
            z-index: 10000;
            overflow-y: auto;
          }

          /* Tampilkan dropdown sebagai flex column */
          .notification-dropdown.mobile-active,
          .notification-dropdown.active {
            display: flex !important;
          }

          /* Header dengan tombol close */
          .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            border-bottom: 1px solid #eee;
          }

          /* Tombol close untuk mobile */
          .notif-header .mobile-close-btn {
            display: block;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            padding: 0 8px;
            color: #666;
          }

          /* Sembunyikan tombol close di desktop */
          .notif-header .mobile-close-btn {
            display: none;
          }

          /* Tampilkan tombol close hanya di mobile */
          @media (max-width: 768px) {
            .notif-header .mobile-close-btn {
              display: block;
            }
          }

          /* List container dengan tinggi otomatis */
          .notif-list {
            max-height: none;
            flex: 1;
            padding: 8px 0;
          }

          /* Item notifikasi lebih besar untuk mobile */
          .notif-item,
          .notif-list li {
            padding: 16px 20px;
            margin: 4px 12px;
            border-radius: 16px;
          }

          /* Avatar lebih besar di mobile */
          .notif-avatar {
            width: 48px;
            height: 48px;
          }

          /* Teks lebih besar untuk readability */
          .notif-content strong {
            font-size: 15px;
            margin-bottom: 4px;
          }

          .notif-content p {
            font-size: 14px;
            line-height: 1.4;
          }

          .notif-content span {
            font-size: 12px;
          }

          /* Footer dengan padding lebih besar */
          .notif-footer {
            margin: 12px;
            padding: 14px;
            border-radius: 16px;
            position: sticky;
            bottom: 0;
            background: white;
            z-index: 10;
          }

          .notif-footer a {
            font-size: 15px;
            padding: 8px;
          }

          /* Overlay untuk menutup dropdown */
          .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: none;
          }

          .notification-overlay.active {
            display: block;
          }
        }

        /* Untuk layar sangat kecil (handphone portrait) */
        @media (max-width: 480px) {
          .notification-dropdown {
            top: 55px;
            /* Header lebih kecil di device sangat kecil */
            height: calc(100vh - 55px);
          }

          .notif-header {
            padding: 14px 16px;
          }

          .notif-item,
          .notif-list li {
            padding: 14px 16px;
            margin: 4px 8px;
          }

          .notif-avatar {
            width: 44px;
            height: 44px;
          }
        }

        /* Dark mode untuk mobile */
        @media (max-width: 768px) {
          body.dark-mode .notification-dropdown {
            background: #1a1a2e;
          }

          body.dark-mode .notif-header {
            background: #1a1a2e;
            border-bottom-color: #2f2f45;
          }

          body.dark-mode .notif-footer {
            background: #1a1a2e;
            border-color: #2f2f45;
          }

          body.dark-mode .mobile-close-btn {
            color: #e0e0e0;
          }
        }
      </style>

      <div class="notification-topbar">
        <button class="notification-btn-topbar" id="notifBtn" type="button">
          <i class="fas fa-bell"></i>
          <?php if ($unread_count > 0): ?>
            <span class="notification-count">
              <?= $unread_count ?>
            <?php endif; ?>
            </span> </button>

        <div class="notification-dropdown" id="notifDropdown">
          <div class="notif-header">
            <span>Notifikasi</span>
          </div>

          <?php foreach ($notifications as $notif): ?>
            <li onclick="window.location='<?= base_url('notification/read/' . $notif->id) ?>'"
              class="notif-item <?= $notif->is_read == 0 ? 'notif-unread' : '' ?>">

              <?php
              $foto = 'assets/img/users/user.jpg'; // default

              if (!empty($notif->foto) && file_exists(FCPATH . 'assets/img/users/' . $notif->foto)) {
                $foto = 'assets/img/users/' . $notif->foto;
              }
              ?>

              <img src="<?= base_url($foto) ?>" class="notif-avatar" alt="User">

              <div class="notif-content">
                <strong><?= $notif->title ?></strong>
                <p><?= $notif->message ?></p>
                <span>
                  <?= ucfirst($notif->nama) ?> •
                  <?= date('d M H:i', strtotime($notif->created_at)) ?></span>
              </div>
            </li>
          <?php endforeach; ?>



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

    btn.addEventListener("click", function(e) {
      e.stopPropagation();
      dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";

      fetch("<?= base_url('notification/mark_read') ?>");
    });
  </script>

  <!-- <script>
    // Fungsi untuk handle mobile notification
    function initMobileNotification() {
      const notificationBtn = document.querySelector('.notification-btn-topbar');
      const notificationDropdown = document.querySelector('.notification-dropdown');

      // Buat overlay element
      const overlay = document.createElement('div');
      overlay.className = 'notification-overlay';
      document.body.appendChild(overlay);

      // Buat tombol close di header (jika belum ada)
      const notifHeader = document.querySelector('.notif-header');
      if (notifHeader && !document.querySelector('.mobile-close-btn')) {
        const closeBtn = document.createElement('button');
        closeBtn.className = 'mobile-close-btn';
        closeBtn.innerHTML = '&times;'; // Karakter X
        closeBtn.setAttribute('aria-label', 'Close');
        notifHeader.appendChild(closeBtn);
      }

      const closeBtn = document.querySelector('.mobile-close-btn');

      // Cek apakah mobile
      function isMobile() {
        return window.innerWidth <= 768;
      }

      // Toggle dropdown
      function toggleDropdown(e) {
        e.stopPropagation();

        if (isMobile()) {
          // Mode mobile
          notificationDropdown.classList.toggle('mobile-active');
          overlay.classList.toggle('active');
          document.body.style.overflow = notificationDropdown.classList.contains('mobile-active') ? 'hidden' : '';
        } else {
          // Mode desktop - gunakan logic yang sudah ada
          notificationDropdown.style.display = notificationDropdown.style.display === 'block' ? 'none' : 'block';
        }
      }

      // Close dropdown
      function closeDropdown() {
        if (isMobile()) {
          notificationDropdown.classList.remove('mobile-active');
          overlay.classList.remove('active');
          document.body.style.overflow = '';
        } else {
          notificationDropdown.style.display = 'none';
        }
      }

      // Event listeners
      if (notificationBtn) {
        notificationBtn.addEventListener('click', toggleDropdown);
      }

      if (closeBtn) {
        closeBtn.addEventListener('click', closeDropdown);
      }

      overlay.addEventListener('click', closeDropdown);

      // Handle resize
      let resizeTimer;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
          if (!isMobile()) {
            // Jika resize ke desktop, reset mobile styles
            notificationDropdown.classList.remove('mobile-active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
          }
        }, 250);
      });

      // Close on escape key
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          closeDropdown();
        }
      });
    }

    // Jalankan setelah DOM loaded
    document.addEventListener('DOMContentLoaded', initMobileNotification);
  </script> -->
