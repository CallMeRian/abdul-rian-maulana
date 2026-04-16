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
