// Toggle sidebar pada mobile
const menuToggle = document.getElementById("menuToggle");
const sidebar = document.querySelector(".sidebar");

if (menuToggle && sidebar) {
	menuToggle.addEventListener("click", () => {
		if (window.innerWidth <= 768) {
			sidebar.classList.toggle("active");
		} else {
			sidebar.classList.toggle("collapsed");
		}
	});
}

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
	// const fullscreenBtn = document.getElementById("fullscreenBtn");
	// if (fullscreenBtn) {
	// 	fullscreenBtn.addEventListener("click", function () {
	// 		if (!document.fullscreenElement) {
	// 			document.documentElement.requestFullscreen().catch((err) => {
	// 				console.log(`Error attempting to enable fullscreen: ${err.message}`);
	// 			});
	// 			this.innerHTML = '<i class="fas fa-compress"></i>';
	// 		} else {
	// 			if (document.exitFullscreen) {
	// 				document.exitFullscreen();
	// 				this.innerHTML = '<i class="fas fa-expand"></i>';
	// 			}
	// 		}
	// 	});
	// }

	// Notifikasi click
	// const notificationBtn = document.getElementById("notificationBtn");
	// if (notificationBtn) {
	// 	notificationBtn.addEventListener("click", function () {
	// 		alert("Notifikasi: 3 pesan belum dibaca");
	// 		this.querySelector(".notification-count").style.display = "none";
	// 	});
	// }

	// fetch(baseUrl + "aktivitas/get_logs?module=peminjaman&level=warning")
	// 	.then((res) => res.json())
	// 	.then((data) => {
	// 		// render ke tabel
	// 	});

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

document.addEventListener("DOMContentLoaded", function () {
	const overlay = document.getElementById("confirmOverlay");
	const modalTitle = document.getElementById("modalTitle");
	const modalText = document.getElementById("modalText");
	const btnCancel = document.getElementById("btnCancel");
	const btnConfirm = document.getElementById("btnConfirm");

	document.querySelectorAll(".btn-confirm").forEach((btn) => {
		btn.addEventListener("click", function (e) {
			e.preventDefault();

			modalTitle.textContent = this.dataset.title || "Konfirmasi";
			modalText.textContent =
				this.dataset.text || "Apakah Anda yakin ingin melanjutkan?";
			btnConfirm.setAttribute("href", this.dataset.url);

			overlay.style.display = "flex";
		});
	});

	btnCancel.addEventListener("click", () => {
		overlay.style.display = "none";
		btnConfirm.setAttribute("href", "#");
	});

	overlay.addEventListener("click", (e) => {
		if (e.target === overlay) {
			overlay.style.display = "none";
			btnConfirm.setAttribute("href", "#");
		}
	});
});

// document.addEventListener("DOMContentLoaded", function () {
// 	const overlay = document.getElementById("confirmOverlay");
// 	const modalTitle = document.getElementById("modalTitle");
// 	const modalText = document.getElementById("modalText");
// 	const btnCancel = document.getElementById("btnCancel");
// 	const btnConfirm = document.getElementById("btnConfirm");

// 	let targetUrl = null;
// 	let targetForm = null;

// 	document.querySelectorAll(".btn-confirm").forEach((btn) => {
// 		btn.addEventListener("click", function (e) {
// 			e.preventDefault();

// 			modalTitle.textContent = this.dataset.title || "Konfirmasi";
// 			modalText.textContent =
// 				this.dataset.text || "Apakah Anda yakin ingin melanjutkan?";

// 			// CEK: ini link atau form
// 			targetUrl = this.dataset.url || null;
// 			targetForm = this.closest("form") || null;

// 			overlay.style.display = "flex";
// 		});
// 	});

// 	btnConfirm.addEventListener("click", function (e) {
// 		e.preventDefault();

// 		if (targetUrl) {
// 			// kalau dari <a>
// 			window.location.href = targetUrl;
// 		} else if (targetForm) {
// 			// kalau dari <button>
// 			targetForm.submit();
// 		}

// 		overlay.style.display = "none";
// 	});

// 	btnCancel.addEventListener("click", () => {
// 		overlay.style.display = "none";
// 		targetUrl = null;
// 		targetForm = null;
// 	});

// 	overlay.addEventListener("click", (e) => {
// 		if (e.target === overlay) {
// 			overlay.style.display = "none";
// 			targetUrl = null;
// 			targetForm = null;
// 		}
// 	});
// });

// REGISTER AKUN
const modal = document.getElementById("modalRegister");
const openBtn = document.getElementById("btnAjukanPeminjaman");
const closeBtn = document.getElementById("closeRegister");
const cancelBtn = document.getElementById("cancelRegister");

document.addEventListener("DOMContentLoaded", function () {
	// function initPagination(tableId, rowsPerPage = 5) {
	// 	const table = document.getElementById(tableId);
	// 	if (!table) {
	// 		console.error("Tabel tidak ditemukan:", tableId);
	// 		return;
	// 	}

	// 	const rows = table.querySelectorAll("tbody .row-item");
	// 	const pagination = document.querySelector(`[data-table="${tableId}"]`);
	// 	if (!pagination) {
	// 		console.error("Pagination tidak ditemukan");
	// 		return;
	// 	}

	// 	const btnPrev = pagination.querySelector(".btnPrev");
	// 	const btnNext = pagination.querySelector(".btnNext");
	// 	const currentPageEl = pagination.querySelector("#currentPage");
	// 	const totalPagesEl = pagination.querySelector("#totalPages");

	// 	let currentPage = 1;
	// 	const totalPages = Math.ceil(rows.length / rowsPerPage);
	// 	totalPagesEl.textContent = totalPages;

	// 	function showPage(page) {
	// 		const start = (page - 1) * rowsPerPage;
	// 		const end = start + rowsPerPage;

	// 		rows.forEach((row, index) => {
	// 			row.style.display =
	// 				index >= start && index < end ? "table-row" : "none";
	// 		});

	// 		currentPageEl.textContent = page;
	// 		btnPrev.disabled = page === 1;
	// 		btnNext.disabled = page === totalPages;
	// 	}

	// 	btnPrev.addEventListener("click", () => {
	// 		if (currentPage > 1) {
	// 			currentPage--;
	// 			showPage(currentPage);
	// 		}
	// 	});

	// 	btnNext.addEventListener("click", () => {
	// 		if (currentPage < totalPages) {
	// 			currentPage++;
	// 			showPage(currentPage);
	// 		}
	// 	});

	// 	showPage(currentPage);
	// }

	function initPagination(tableId, rowsPerPage = 5) {
		const table = document.getElementById(tableId);
		if (!table) return;

		const rows = table.querySelectorAll("tbody tr");
		const pagination = document.querySelector(`[data-table="${tableId}"]`);
		if (!pagination) return;

		const btnPrev = pagination.querySelector(".btnPrev");
		const btnNext = pagination.querySelector(".btnNext");
		const currentPageEl = pagination.querySelector("#currentPage");
		const totalPagesEl = pagination.querySelector("#totalPages");

		let currentPage = 1;
		let totalPages = Math.ceil(rows.length / rowsPerPage);

		// ✅ Jika tidak ada data
		if (rows.length === 0) {
			totalPages = 1;
			currentPageEl.textContent = 1;
			totalPagesEl.textContent = 1;
			btnPrev.disabled = true;
			btnNext.disabled = true;
			return;
		}

		totalPagesEl.textContent = totalPages;

		function showPage(page) {
			const start = (page - 1) * rowsPerPage;
			const end = start + rowsPerPage;

			rows.forEach((row, index) => {
				row.style.display =
					index >= start && index < end ? "table-row" : "none";
			});

			currentPageEl.textContent = page;
			btnPrev.disabled = page === 1;
			btnNext.disabled = page === totalPages;
		}

		btnPrev.addEventListener("click", () => {
			if (currentPage > 1) {
				currentPage--;
				showPage(currentPage);
			}
		});

		btnNext.addEventListener("click", () => {
			if (currentPage < totalPages) {
				currentPage++;
				showPage(currentPage);
			}
		});

		showPage(currentPage);
	}

	// 🔑 PANGGIL DI SINI
	initPagination("tabelPeminjaman", 10);
	initPagination("tabelPengembalian", 10);
});

// script detail alat
