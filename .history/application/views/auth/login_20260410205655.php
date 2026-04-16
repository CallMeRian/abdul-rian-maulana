<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Login - Modern</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="login-wrapper">
      <div class="login-left">
      </div>

      <div class="login-right">
        <div class="login-form-container">
          <div class="form-header">
            <h2>Masuk ke Akun Anda</h2>
            <p>Selamat datang diwebiste peminjaman alat ! Silakan masuk ke akun Anda.</p>
          </div>

          <?php if ($this->session->flashdata('error')): ?>
            <div style="color:red; margin-bottom:10px;">
              <?= $this->session->flashdata('error') ?>
            </div>
          <?php endif; ?>

          <form
            method="post"
            action="<?= base_url('auth/proses_login') ?>"
            class=" login-form"
            id="loginForm">
            <div class="form-group">
              <label for="username">
                <i class="fas fa-user"></i> Nama Pengguna atau Email
              </label>
              <input
                type="text"
                id="username"
                name="username"
                placeholder="Masukkan nama pengguna atau email"
                required>
              <div class="error-message" id="usernameError"></div>
            </div>

            <div class="form-group">
              <label for="password">
                <i class="fas fa-key"></i> Kata Sandi
              </label>
              <div class="password-input">
                <input
                  type="password"
                  id="password"
                  name="password"
                  placeholder="Masukkan kata sandi"
                  required>
                <button type="button" class="toggle-password" id="togglePassword">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
              <div class="error-message" id="passwordError"></div>
            </div>

            <div class="form-options">
              <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
              </div>
              <a href="#" class="forgot-password">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">
              <span class="btn-text">Masuk</span>
              <i class="fas fa-spinner fa-spin loading-icon"></i>
            </button>

            <div class="divider">
              <span>atau masuk dengan</span>
            </div>


            <div class="register-link">
              <p>Belum punya akun? <a href="#">Daftar di sini</a></p>
            </div>
          </form>

          <div class="form-footer">
            <p><i class="fas fa-info-circle"></i> Dengan masuk, Anda menyetujui <a href="#">Syarat & Ketentuan</a> kami.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="notification" id="notification">
      <span id="notificationMessage"></span>
      <button class="close-notification">&times;</button>
    </div>
  </div>
</body>

</html>
<!-- script -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // ===== Elemen DOM =====
    const loginForm = document.getElementById("loginForm");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");
    const togglePasswordBtn = document.getElementById("togglePassword");
    const loginBtn = document.getElementById("loginBtn");
    const loadingIcon = loginBtn.querySelector(".loading-icon");
    const btnText = loginBtn.querySelector(".btn-text");
    const notification = document.getElementById("notification");
    const notificationMessage = document.getElementById("notificationMessage");
    const closeNotificationBtn = document.querySelector(".close-notification");
    const usernameError = document.getElementById("usernameError");
    const passwordError = document.getElementById("passwordError");

    // ===== Inisialisasi =====
    if (loadingIcon) loadingIcon.style.display = "none";
    if (notification) notification.style.display = "none";

    // ===== Toggle Password =====
    if (togglePasswordBtn && passwordInput) {
      const icon = togglePasswordBtn.querySelector("i");
      togglePasswordBtn.addEventListener("click", function() {
        const type = passwordInput.type === "password" ? "text" : "password";
        passwordInput.type = type;

        if (icon) {
          if (type === "text") {
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
          } else {
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
          }
        }
      });
    }

    // ===== Validasi Form =====
    function validateUsername() {
      const value = usernameInput.value.trim();
      usernameError.textContent = "";
      usernameInput.classList.remove("error");

      if (!value) {
        usernameError.textContent = "Nama pengguna atau email wajib diisi";
        usernameInput.classList.add("error");
        return false;
      }

      if (value.includes("@")) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
          usernameError.textContent = "Format email tidak valid";
          usernameInput.classList.add("error");
          return false;
        }
      }

      return true;
    }

    function validatePassword() {
      const value = passwordInput.value.trim();
      passwordError.textContent = "";
      passwordInput.classList.remove("error");

      if (!value) {
        passwordError.textContent = "Kata sandi wajib diisi";
        passwordInput.classList.add("error");
        return false;
      }

      if (value.length < 1) {
        passwordError.textContent = "Kata sandi minimal 6 karakter";
        passwordInput.classList.add("error");
        return false;
      }

      return true;
    }

    function validateForm() {
      return validateUsername() && validatePassword();
    }

    usernameInput.addEventListener("blur", validateUsername);
    passwordInput.addEventListener("blur", validatePassword);

    // ===== Notifikasi =====
    function showNotification(message, type = "success") {
      if (!notification) return;
      notificationMessage.textContent = message;
      notification.className = `notification ${type}`;
      notification.style.display = "flex";

      setTimeout(() => {
        hideNotification();
      }, 5000);
    }

    function hideNotification() {
      if (!notification) return;
      notification.style.display = "none";
    }

    if (closeNotificationBtn) closeNotificationBtn.addEventListener("click", hideNotification);

    // ===== Loading State =====
    function showLoading(isLoading) {
      if (!loginBtn) return;
      if (isLoading) {
        if (btnText) btnText.textContent = "Memproses...";
        if (loadingIcon) loadingIcon.style.display = "inline-block";
        loginBtn.disabled = true;
        loginBtn.classList.add("loading");
      } else {
        if (btnText) btnText.textContent = "Masuk";
        if (loadingIcon) loadingIcon.style.display = "none";
        loginBtn.disabled = false;
        loginBtn.classList.remove("loading");
      }
    }

    // ===== Submit Form =====
    if (loginForm) {
      loginForm.addEventListener("submit", function(e) {
        e.preventDefault();

        if (validateForm()) {
          showLoading(true);
          // Simulasi delay sebelum submit
          setTimeout(() => {
            loginForm.submit();
          }, 1000);
        }
      });
    }

    // ===== Fitur Placeholder =====
    const forgotPasswordLink = document.querySelector(".forgot-password");
    if (forgotPasswordLink) {
      forgotPasswordLink.addEventListener("click", function(e) {
        e.preventDefault();
        showNotification("Fitur lupa kata sandi sedang dalam pengembangan", "info");
      });
    }

    const socialButtons = document.querySelectorAll(".social-btn");
    socialButtons.forEach((button) => {
      button.addEventListener("click", function() {
        const platform = this.classList.contains("google-btn") ? "Google" : "Facebook";
        showNotification(`Login dengan ${platform} sedang dalam pengembangan`, "info");
      });
    });

    const registerLink = document.querySelector(".register-link a");
    if (registerLink) {
      registerLink.addEventListener("click", function(e) {
        e.preventDefault();
        showNotification("Halaman pendaftaran sedang dalam pengembangan", "info");
      });
    }

    const termsLink = document.querySelector(".form-footer a");
    if (termsLink) {
      termsLink.addEventListener("click", function(e) {
        e.preventDefault();
        showNotification("Halaman Syarat & Ketentuan sedang dalam pengembangan", "info");
      });
    }

    // ===== Reset Form saat reload halaman =====
    function resetForm() {
      if (!loginForm) return;
      loginForm.reset();
      if (usernameError) usernameError.textContent = "";
      if (passwordError) passwordError.textContent = "";
      usernameInput.classList.remove("error");
      passwordInput.classList.remove("error");
      passwordInput.type = "password";
      if (togglePasswordBtn) {
        const icon = togglePasswordBtn.querySelector("i");
        if (icon) icon.className = "fas fa-eye";
      }
    }

    window.addEventListener("beforeunload", resetForm);

    // ===== Cek flashdata error PHP =====
    const sessionError = document.querySelector('[style*="color:red"]');
    if (sessionError) showNotification(sessionError.textContent.trim(), "error");
  });
</script>
