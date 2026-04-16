// Toggle sidebar pada mobile
const menuToggle = document.getElementById("menuToggle");
const sidebar = document.querySelector(".sidebar");

menuToggle.addEventListener("click", () => {
	if (window.innerWidth <= 992) {
		// Pada mobile, toggle class 'open'
		sidebar.classList.toggle("open");
	} else {
		// Pada desktop, toggle class 'collapsed'
		sidebar.classList.toggle("collapsed");
	}
});

// Toggle dark/light mode
const themeSwitch = document.getElementById("themeSwitch");
if (themeSwitch) {
	themeSwitch.addEventListener("change", function () {
		if (this.checked) {
			document.body.classList.add("dark-mode");
			localStorage.setItem("theme", "dark");
		} else {
			document.body.classList.remove("dark-mode");
			localStorage.setItem("theme", "light");
		}
	});
}

// Load tema dari localStorage
document.addEventListener("DOMContentLoaded", function () {
	// Set tema dari localStorage
	const savedTheme = localStorage.getItem("theme");
	if (savedTheme === "dark") {
		document.body.classList.add("dark-mode");
		if (themeSwitch) themeSwitch.checked = true;
	}

	// Tutup sidebar jika klik di luar pada mobile
	document.addEventListener("click", function (event) {
		if (
			window.innerWidth <= 992 &&
			!sidebar.contains(event.target) &&
			!menuToggle.contains(event.target) &&
			sidebar.classList.contains("open")
		) {
			sidebar.classList.remove("open");
		}
	});

	// Toggle fullscreen
	const fullscreenBtn = document.getElementById("fullscreenBtn");
	if (fullscreenBtn) {
		fullscreenBtn.addEventListener("click", function () {
			if (!document.fullscreenElement) {
				document.documentElement.requestFullscreen().catch((err) => {
					console.log(`Error attempting to enable fullscreen: ${err.message}`);
				});
				this.innerHTML = '<i class="fas fa-compress"></i>';
			} else {
				if (document.exitFullscreen) {
					document.exitFullscreen();
					this.innerHTML = '<i class="fas fa-expand"></i>';
				}
			}
		});
	}

	// Notifikasi click
	const notificationBtn = document.getElementById("notificationBtn");
	if (notificationBtn) {
		notificationBtn.addEventListener("click", function () {
			alert("Notifikasi: 3 pesan belum dibaca");
			this.querySelector(".notification-count").style.display = "none";
		});
	}

	// Logout button
	const logoutBtn = document.getElementById("logoutBtn");
	if (logoutBtn) {
		logoutBtn.addEventListener("click", function (e) {
			e.preventDefault();
			if (confirm("Apakah Anda yakin ingin keluar?")) {
				alert("Anda telah keluar dari sistem");
				// Redirect ke halaman login
				window.location.href = "login.html"; // Buat halaman login jika diperlukan
			}
		});
	}

	// Highlight menu aktif berdasarkan halaman saat ini
	highlightActiveMenu();

	// Untuk halaman pengaturan - tema options
	setupThemeOptions();

	// Untuk halaman pengaturan - form submit
	setupSettingsForm();
});

// Fungsi untuk highlight menu aktif
function highlightActiveMenu() {
	const currentPage = window.location.pathname.split("/").pop();
	const menuItems = document.querySelectorAll(".sidebar-nav a");

	menuItems.forEach((item) => {
		const href = item.getAttribute("href");
		if (href === currentPage) {
			// Hapus class active dari semua item
			menuItems.forEach((i) => i.parentElement.classList.remove("active"));
			// Tambahkan class active ke item saat ini
			item.parentElement.classList.add("active");
		}
	});
}

// Untuk halaman pengaturan - tema options
function setupThemeOptions() {
	const themeOptions = document.querySelectorAll(".theme-option");
	if (themeOptions.length > 0) {
		themeOptions.forEach((option) => {
			option.addEventListener("click", function () {
				const theme = this.getAttribute("data-theme");

				// Hapus active dari semua option
				themeOptions.forEach((opt) => opt.classList.remove("active"));
				// Tambahkan active ke option yang diklik
				this.classList.add("active");

				// Terapkan tema
				if (theme === "light") {
					document.body.classList.remove("dark-mode");
					localStorage.setItem("theme", "light");
					if (themeSwitch) themeSwitch.checked = false;
				} else if (theme === "dark") {
					document.body.classList.add("dark-mode");
					localStorage.setItem("theme", "dark");
					if (themeSwitch) themeSwitch.checked = true;
				} else {
					// Auto - ikuti preferensi sistem
					if (
						window.matchMedia &&
						window.matchMedia("(prefers-color-scheme: dark)").matches
					) {
						document.body.classList.add("dark-mode");
						localStorage.setItem("theme", "dark");
						if (themeSwitch) themeSwitch.checked = true;
					} else {
						document.body.classList.remove("dark-mode");
						localStorage.setItem("theme", "light");
						if (themeSwitch) themeSwitch.checked = false;
					}
				}
			});
		});
	}
}

// Untuk halaman pengaturan - form submit
function setupSettingsForm() {
	const settingsForm = document.querySelector(".settings-form");
	if (settingsForm) {
		settingsForm.addEventListener("submit", function (e) {
			e.preventDefault();
			alert("Pengaturan berhasil disimpan!");
			// Di sini biasanya akan ada AJAX request ke server
		});
	}
}

// Responsif: Tutup sidebar saat resize ke ukuran mobile
window.addEventListener("resize", function () {
	if (window.innerWidth > 992) {
		sidebar.classList.remove("open");
	} else {
		sidebar.classList.remove("collapsed");
	}
});
