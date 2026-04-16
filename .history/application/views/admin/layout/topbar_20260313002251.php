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
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        /* ===== RESPONSIVE MOBILE ===== */
        @media screen and (max-width: 480px) {

          /* KOTAK DROPDOWN */
          .notification-dropdown {
            width: 90vw;
            /* pakai persentase layar */
            top: 55px;
            /* lebih pas untuk mobile */
            margin-right: 4px;
            margin-left: 4px;
          }

          /* HEADER & FOOTER */
          .notif-header,
          .notif-footer {
            padding: 10px 12px;
            font-size: 14px;
          }

          .notif-footer {
            margin: 6px;
            padding: 8px;
            font-size: 13px;
          }

          /* LIST ITEMS */
          .notif-list li,
          .notif-item {
            padding: 8px 10px;
            gap: 8px;
          }

          .notif-avatar {
            width: 32px;
            height: 32px;
          }

          .notif-content strong {
            font-size: 12px;
          }

          .notif-content p {
            font-size: 11px;
          }

          .notif-content span {
            font-size: 10px;
          }

          /* NOTIF COUNT */
          .notification-count {
            font-size: 10px;
            padding: 1px 5px;
            top: -5px;
            right: -5px;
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
