<script src="<?= base_url('assets/js/script.js') ?>"></script>

<script>
  setTimeout(function() {
    var notif = document.getElementById('notif-success');
    if (notif) {
      notif.style.display = 'none';
    }
  }, 3000);
</script>

<!-- SCRIPT DELETE PENGGUNA -->
<script>
  const overlay = document.getElementById('confirmOverlay');
  const btnConfirm = document.getElementById('btnConfirm');
  const btnCancel = document.getElementById('btnCancel');

  const modalTitle = document.getElementById('modalTitle');
  const modalText = document.getElementById('modalText');

  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();

      btnConfirm.href = this.dataset.url;

      modalTitle.textContent = this.dataset.title;
      modalText.textContent = this.dataset.text;

      overlay.style.display = 'flex';
    });
  });

  btnCancel.addEventListener('click', () => {
    overlay.style.display = 'none';
    btnConfirm.href = '#';
  });
</script>



<!-- SCRIPT EDIT PENGGUNA -->

<script>
  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');

  avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        avatarPreview.src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  });
</script>

<script>
  const filterKondisi = document.getElementById('filterKondisi');
  const filterLokasi = document.getElementById('filterLokasi');
  const sortBy = document.getElementById('sortBy');
  const resetBtn = document.getElementById('btnResetFilter');

  const rows = document.querySelectorAll('#alatTable tr');

  function applyFilter() {
    rows.forEach(row => {
      const kondisi = row.querySelector('.alat-status').innerText.toLowerCase();
      const lokasi = row.querySelector('.lokasi-alat').innerText.toLowerCase();

      const kondisiFilter = filterKondisi.value.toLowerCase();
      const lokasiFilter = filterLokasi.value.toLowerCase();

      let show = true;

      if (kondisiFilter && kondisi !== kondisiFilter) show = false;
      if (lokasiFilter && lokasi !== lokasiFilter) show = false;

      row.style.display = show ? '' : 'none';
    });
  }

  function applySort() {
    const tbody = document.getElementById('alatTable');
    const sortedRows = Array.from(rows);

    if (sortBy.value === 'nama_asc') {
      sortedRows.sort((a, b) =>
        a.querySelector('.nama-alat').innerText.localeCompare(
          b.querySelector('.nama-alat').innerText
        )
      );
    }

    if (sortBy.value === 'stok_asc') {
      sortedRows.sort((a, b) =>
        parseInt(a.querySelector('.stok-alat').innerText) -
        parseInt(b.querySelector('.stok-alat').innerText)
      );
    }

    if (sortBy.value === 'stok_desc') {
      sortedRows.sort((a, b) =>
        parseInt(b.querySelector('.stok-alat').innerText) -
        parseInt(a.querySelector('.stok-alat').innerText)
      );
    }

    tbody.innerHTML = '';
    sortedRows.forEach(row => tbody.appendChild(row));
  }

  filterKondisi.addEventListener('change', applyFilter);
  filterLokasi.addEventListener('change', applyFilter);
  sortBy.addEventListener('change', applySort);

  resetBtn.addEventListener('click', () => {
    filterKondisi.value = '';
    filterLokasi.value = '';
    sortBy.value = '';
    rows.forEach(row => row.style.display = '');
  });
</script>

<!-- Table 2 dari pengembalian -->
<script>
  const btns = document.querySelectorAll('.view-control-btn');
  const tableView = document.getElementById('tableView');
  const timelineView = document.getElementById('timelineView');

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      // reset active
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const view = btn.dataset.view;

      if (view === 'table') {
        tableView.style.display = 'block';
        timelineView.style.display = 'none';
      } else {
        tableView.style.display = 'none';
        timelineView.style.display = 'block';
      }
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const btn = document.getElementById("btnToggleView");
    const tableView = document.getElementById("tableView");
    const cardView = document.getElementById("cardView");

    let isCard = false; // default tabel

    function syncView() {
      tableView.style.display = isCard ? "none" : "block";
      cardView.style.display = isCard ? "block" : "none";

      btn.innerHTML = isCard ?
        '<i class="fas fa-list"></i> Tampilan Tabel' :
        '<i class="fas fa-th-large"></i> Tampilan Kartu';
    }

    syncView();

    btn.addEventListener("click", function() {
      isCard = !isCard;
      syncView();
    });
  });
</script>

<!-- Semua HTML di atas -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.btn-detail');
    const modal = document.getElementById('modalDetailPengembalian');
    const modalClose = document.getElementById('modalDetailClose');

    function openDetailModal() {
      modal.classList.add('active');
    }

    function closeDetailModal() {
      modal.classList.remove('active');
    }

    detailButtons.forEach(btn => btn.addEventListener('click', openDetailModal));
    modalClose.addEventListener('click', closeDetailModal);

    window.addEventListener('click', function(e) {
      if (e.target === modal) closeDetailModal();
    });
  });
</script>

<script>
  < script >
    document.querySelectorAll(".btnDetail").forEach(function(btn) {

      btn.addEventListener("click", function() {
        document.getElementById("modalDetail").style.display = "flex";
      });

    });

  document.getElementById("closeModal").addEventListener("click", function() {
    document.getElementById("modalDetail").style.display = "none";
  }); <
  />
</script>

</body>

</html>
