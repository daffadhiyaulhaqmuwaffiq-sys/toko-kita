
// =====================================
// DATA AWAL PRODUK
// =====================================

const produkAwal = [
    {
        id: "P001",
        nama: "Laptop Asus Vivobook 14",
        harga: 8500000,
        stok: 10,
        kategori: "Elektronik",
        unggulan: true,
        gambar: "https://placehold.co/400x300/2563eb/ffffff?text=Laptop+Asus",
        deskripsi: "Laptop ringan untuk kuliah dan kerja."
    },
    {
        id: "P002",
        nama: "Mouse Wireless Logitech",
        harga: 150000,
        stok: 25,
        kategori: "Aksesoris",
        unggulan: false,
        gambar: "https://placehold.co/400x300/0f172a/ffffff?text=Mouse+Wireless",
        deskripsi: "Mouse nirkabel ergonomis."
    },
    {
        id: "P003",
        nama: "Keyboard Mechanical RGB",
        harga: 450000,
        stok: 15,
        kategori: "Aksesoris",
        unggulan: true,
        gambar: "https://placehold.co/400x300/4f46e5/ffffff?text=Keyboard+RGB",
        deskripsi: "Keyboard mekanikal dengan lampu RGB."
    },
    {
        id: "P004",
        nama: "Headset Gaming Surround",
        harga: 320000,
        stok: 8,
        kategori: "Audio",
        unggulan: false,
        gambar: "https://placehold.co/400x300/059669/ffffff?text=Headset+Gaming",
        deskripsi: "Headset gaming dengan suara jernih."
    },
    {
        id: "P005",
        nama: "Monitor LED IPS 24 Inch",
        harga: 1750000,
        stok: 5,
        kategori: "Elektronik",
        unggulan: true,
        gambar: "https://placehold.co/400x300/d97706/ffffff?text=Monitor+24+Inch",
        deskripsi: "Monitor IPS 24 inch."
    }
];

// =====================================
// INISIALISASI LOCAL STORAGE
// =====================================

if (!localStorage.getItem("daftarProduk")) {
    localStorage.setItem("daftarProduk", JSON.stringify(produkAwal));
}

// =====================================
// AMBIL DAN SIMPAN DATA
// =====================================

function getDaftarProduk() {
    return JSON.parse(localStorage.getItem("daftarProduk")) || [];
}

function simpanProduk(data) {
    localStorage.setItem("daftarProduk", JSON.stringify(data));
}

// =====================================
// FORMAT RUPIAH
// =====================================

function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

// =====================================
// TAMPILKAN DAFTAR PRODUK
// =====================================

function tampilkanProduk() {
    const tbody = document.getElementById("daftarProduk");

    if (!tbody) return;

    const produk = getDaftarProduk();

    tbody.innerHTML = "";

    if (produk.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5">Belum ada produk.</td>
            </tr>
        `;
        return;
    }

    produk.forEach(p => {
        const baris = document.createElement("tr");

        baris.innerHTML = `
            <td>${p.nama}</td>
            <td>${formatRupiah(p.harga)}</td>
            <td>${p.stok}</td>
            <td>${p.kategori}</td>
            <td>
                <button type="button" onclick="editProduk('${p.id}')">
                    Edit
                </button>

                <button type="button" onclick="hapusProduk('${p.id}')">
                    Hapus
                </button>
            </td>
        `;

        tbody.appendChild(baris);
    });
}

// =====================================
// TAMBAH DAN EDIT PRODUK
// =====================================

let idProdukEdit = null;

const formProduk = document.getElementById("formProduk");

if (formProduk) {

    formProduk.addEventListener("submit", function(event) {

        event.preventDefault();

        const nama = document.getElementById("nama").value.trim();

        // Mengambil harga sebagai angka
        const harga = Number(document.getElementById("harga").value);

        const stok = Number(document.getElementById("stok").value);

        const kategori = document.getElementById("kategori").value.trim();

        if (!nama || !kategori || !Number.isFinite(harga) ||
            harga <= 0 || !Number.isInteger(stok) || stok < 0) {
            alert("Mohon isi data produk dengan benar!");
            return;
        }

        const produk = getDaftarProduk();

        if (idProdukEdit !== null) {

            // EDIT PRODUK

            const index = produk.findIndex(p => p.id === idProdukEdit);

            if (index !== -1) {
                produk[index].nama = nama;
                produk[index].harga = harga;
                produk[index].stok = stok;
                produk[index].kategori = kategori;
            }

            idProdukEdit = null;

            formProduk.querySelector("button[type='submit']").textContent =
                "Tambah Produk";

            alert("Produk berhasil diperbarui!");

        } else {

            // TAMBAH PRODUK BARU

            const produkBaru = {
                id: "P" + Date.now(),
                nama: nama,
                harga: harga,
                stok: stok,
                kategori: kategori,
                unggulan: false,
                gambar: "https://placehold.co/400x300/2563eb/ffffff?text=" +
                    encodeURIComponent(nama),
                deskripsi: nama
            };

            produk.push(produkBaru);

            alert("Produk berhasil ditambahkan!");
        }

        // SIMPAN KE LOCAL STORAGE

        simpanProduk(produk);

        formProduk.reset();

        tampilkanProduk();
    });
}

// =====================================
// EDIT PRODUK
// =====================================

function editProduk(id) {

    const produk = getDaftarProduk();

    const data = produk.find(p => p.id === id);

    if (!data) return;

    document.getElementById("nama").value = data.nama;
    document.getElementById("harga").value = data.harga;
    document.getElementById("stok").value = data.stok;
    document.getElementById("kategori").value = data.kategori;

    idProdukEdit = id;

    document.querySelector(
        "#formProduk button[type='submit']"
    ).textContent = "Simpan Perubahan";
}

// =====================================
// HAPUS PRODUK
// =====================================

function hapusProduk(id) {

    if (!confirm("Apakah kamu yakin ingin menghapus produk ini?")) {
        return;
    }

    let produk = getDaftarProduk();

    produk = produk.filter(p => p.id !== id);

    simpanProduk(produk);

    tampilkanProduk();

    alert("Produk berhasil dihapus!");
}

// =====================================
// JALANKAN HALAMAN
// =====================================

document.addEventListener("DOMContentLoaded", function() {
    tampilkanProduk();
});
