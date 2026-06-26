  const apiUrl = "http://localhost:3000";
  const token = localStorage.getItem("token");
  const role = localStorage.getItem("role");

  if (!token || role !== "ADMIN") {
    alert("Akses ditolak. Silakan login sebagai Admin.");
    window.location.href = "login.html";
  }

  document.getElementById("logoutBtn").addEventListener("click", () => {
    localStorage.clear();
    window.location.href = "login.html";
  });

  // ==================== KATEGORI ====================
  async function loadKategori() {
    const res = await fetch(apiUrl + "/kategori");
    const kategori = await res.json();

    const select = document.getElementById("kategori");
    const tbody = document.querySelector("#tabelKategori tbody");

    select.innerHTML = '<option value="">Pilih Kategori...</option>';
    tbody.innerHTML = "";

    kategori.forEach(kat => {
      const option = document.createElement("option");
      option.value = kat.ID;
      option.textContent = kat.KATEGORI;
      select.appendChild(option);

      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${kat.ID}</td>
        <td contenteditable="true" onblur="updateKategori(${kat.ID}, this.innerText)">${kat.KATEGORI}</td>
        <td><button class="btn btn-danger btn-sm" onclick="hapusKategori(${kat.ID})">Hapus</button></td>
      `;
      tbody.appendChild(row);
    });
  }

  async function tambahKategori() {
    const nama = document.getElementById("kategori-nama").value.trim();
    if (!nama) return alert("Nama kategori wajib diisi.");

    const res = await fetch(apiUrl + "/kategori", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ KATEGORI: nama }),
    });

    if (res.ok) {
      document.getElementById("kategori-nama").value = "";
      loadKategori();
    } else {
      const err = await res.json();
      alert(err.message || "Gagal menambah kategori.");
    }
  }

  async function updateKategori(id, namaBaru) {
    namaBaru = namaBaru.trim();
    if (!namaBaru) return;

    await fetch(`${apiUrl}/kategori/${id}`, {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ KATEGORI: namaBaru }),
    });

    loadKategori();
  }

  async function hapusKategori(id) {
    if (!confirm("Yakin hapus kategori ini?")) return;

    const res = await fetch(`${apiUrl}/kategori/${id}`, { method: "DELETE" });
    if (res.ok) loadKategori();
    else alert("Gagal hapus kategori (mungkin sedang dipakai barang).");
  }

  // ==================== BARANG ====================
  let barangData = [];
  let currentPage = 1;
  const itemsPerPage = 10;

  async function loadBarang() {
    const res = await fetch(apiUrl + "/barangall");
    barangData = await res.json();
    renderTable();
  }

  function renderTable() {
    const keyword = document.getElementById("searchInput").value.toLowerCase();
    const filtered = barangData.filter(item =>
      item.NAMA.toLowerCase().includes(keyword)
    );

    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const currentItems = filtered.slice(start, end);

    const tbody = document.querySelector("#tableBarang tbody");
    tbody.innerHTML = "";

    currentItems.forEach(item => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${item.ID}</td>
        <td>${item.NAMA}</td>
        <td>${item.STOK}</td>
        <td>${parseFloat(item.HARGA).toFixed(2)}</td>
        <td>${item.KATEGORI || "-"}</td>
        <td>
          <button class="btn btn-sm btn-warning btn-edit" data-id="${item.ID}">Edit</button>
          <button class="btn btn-sm btn-danger btn-delete" data-id="${item.ID}">Hapus</button>
        </td>
      `;
      tbody.appendChild(tr);
    });

    document.querySelectorAll(".btn-edit").forEach(btn => {
      btn.addEventListener("click", onEditClick);
    });
    document.querySelectorAll(".btn-delete").forEach(btn => {
      btn.addEventListener("click", onDeleteClick);
    });

    renderPagination(filtered.length);
  }

  function renderPagination(totalItems) {
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    const container = document.getElementById("pagination");
    container.innerHTML = "";

    for (let i = 1; i <= totalPages; i++) {
      const btn = document.createElement("button");
      btn.textContent = i;
      btn.className = "btn btn-sm " + (i === currentPage ? "btn-primary" : "btn-outline-primary");
      btn.addEventListener("click", () => {
        currentPage = i;
        renderTable();
      });
      container.appendChild(btn);
    }
  }

  document.getElementById("searchInput").addEventListener("input", () => {
    currentPage = 1;
    renderTable();
  });

  async function onEditClick(e) {
    const id = e.target.dataset.id;
    const res = await fetch(apiUrl + "/barang/" + id);
    if (!res.ok) return alert("Gagal mengambil data barang.");

    const barang = await res.json();
    document.getElementById("barangId").value = barang.ID;
    document.getElementById("nama").value = barang.NAMA;
    document.getElementById("stok").value = barang.STOK;
    document.getElementById("harga").value = barang.HARGA;
    document.getElementById("kategori").value = barang.ID_KATEGORI;

    document.getElementById("formTitle").textContent = "Edit Barang";
    document.getElementById("submitBtn").textContent = "Update";
    document.getElementById("cancelEditBtn").style.display = "inline-block";
  }

  async function onDeleteClick(e) {
    if (!confirm("Yakin ingin menghapus barang ini?")) return;
    const id = e.target.dataset.id;

    try {
      const res = await fetch(apiUrl + "/barang/" + id, { method: "DELETE" });
      if (!res.ok) throw new Error("Gagal menghapus barang.");
      alert("Barang berhasil dihapus!");
      loadBarang();
    } catch (error) {
      alert(error.message);
    }
  }

  function resetForm() {
    document.getElementById("formBarang").reset();
    document.getElementById("barangId").value = "";
    document.getElementById("formTitle").textContent = "Tambah Barang";
    document.getElementById("submitBtn").textContent = "Simpan";
    document.getElementById("cancelEditBtn").style.display = "none";
  }

  document.getElementById("cancelEditBtn").addEventListener("click", resetForm);

  document.getElementById("formBarang").addEventListener("submit", async function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    const payload = {
      NAMA: data.NAMA,
      STOK: parseInt(data.STOK, 10),
      HARGA: parseFloat(data.HARGA),
      ID_KATEGORI: parseInt(data.ID_KATEGORI, 10),
    };

    try {
      let res;
      if (data.ID) {
        payload.ID = parseInt(data.ID, 10);
        res = await fetch(apiUrl + "/barang/" + payload.ID, {
          method: "PUT",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload),
        });
      } else {
        res = await fetch(apiUrl + "/barang", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload),
        });
      }

      if (!res.ok) throw new Error("Gagal menyimpan data (barang mungkin sudah ada).");
      alert(data.ID ? "Barang berhasil diupdate!" : "Barang berhasil ditambahkan!");
      resetForm();
      loadBarang();
    } catch (error) {
      alert(error.message);
    }
  });

  // ==================== INISIALISASI ====================
  (async () => {
    await loadKategori();
    await loadBarang();
  })();

  // Optional: Refresh stok setiap 5 detik (bisa dihapus jika tidak dibutuhkan)
  setInterval(loadBarang, 5000);