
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
        deskripsi: "Laptop ringan untuk kuliah dan kerja. Prosesor Core i5, RAM 8GB, SSD 512GB NVMe, layar Full HD Anti-Glare."
    },
    {
        id: "P002",
        nama: "Mouse Wireless Logitech",
        harga: 150000,
        stok: 25,
        kategori: "Aksesoris",
        unggulan: false,
        gambar: "https://placehold.co/400x300/0f172a/ffffff?text=Mouse+Wireless",
        deskripsi: "Mouse nirkabel ergonomis dengan sensor optik presisi tinggi dan daya tahan baterai hingga 12 bulan."
    },
    {
        id: "P003",
        nama: "Keyboard Mechanical RGB",
        harga: 450000,
        stok: 15,
        kategori: "Aksesoris",
        unggulan: true,
        gambar: "https://placehold.co/400x300/4f46e5/ffffff?text=Keyboard+RGB",
        deskripsi: "Keyboard mekanikal compact 75% dengan Blue Switch tactile, hot-swappable, dan 18 mode lampu RGB."
    },
    {
        id: "P004",
        nama: "Headset Gaming Surround",
        harga: 320000,
        stok: 8,
        kategori: "Audio",
        unggulan: false,
        gambar: "https://placehold.co/400x300/059669/ffffff?text=Headset+Gaming",
        deskripsi: "Headset over-ear nyaman dengan driver 50mm, suara bass jernih, dan mikrofon noise-cancelling."
    },
    {
        id: "P005",
        nama: "Monitor LED IPS 24 Inch",
        harga: 1750000,
        stok: 5,
        kategori: "Elektronik",
        unggulan: true,
        gambar: "https://placehold.co/400x300/d97706/ffffff?text=Monitor+24+Inch",
        deskripsi: "Monitor bezel tipis panel IPS 100Hz dengan akurasi warna tinggi dan fitur Low Blue Light."
    }
];

// =====================================
// INISIALISASI LOCAL STORAGE
// =====================================

if (!localStorage.getItem("daftarProduk")) {
    localStorage.setItem(
        "daftarProduk",
        JSON.stringify(produkAwal)
    );
}

if (!localStorage.getItem("queuePesanan")) {
    localStorage.setItem("queuePesanan", JSON.stringify([]));
}

// =====================================
// FUNGSI MENGAMBIL DATA PRODUK
// =====================================

function getDaftarProduk() {
    return JSON.parse(
        localStorage.getItem("daftarProduk")
    ) || [];
}

// =====================================
// FUNGSI MENGAMBIL DATA PESANAN
// =====================================

function getDaftarPesanan() {
    return JSON.parse(
        localStorage.getItem("queuePesanan")
    ) || [];
}

// =====================================
// FORMAT RUPIAH
// =====================================

function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

// =====================================
// TAMBAH PRODUK KE KERANJANG
// =====================================

function tambahKeKeranjang(idProduk) {

    const produkList = getDaftarProduk();

    const produk = produkList.find(
        p => p.id === idProduk
    );

    if (!produk || produk.stok <= 0) {
        alert("Maaf, stok produk habis!");
        return;
    }

    let keranjang = JSON.parse(
        localStorage.getItem("keranjangBelanja")
    ) || [];

    const indexAda = keranjang.findIndex(
        item => item.id === idProduk
    );

    if (indexAda !== -1) {

        keranjang[indexAda].qty += 1;

    } else {

        keranjang.push({
            id: produk.id,
            nama: produk.nama,
            harga: produk.harga,
            gambar: produk.gambar,
            qty: 1
        });

    }

    localStorage.setItem(
        "keranjangBelanja",
        JSON.stringify(keranjang)
    );

    alert(
        `"${produk.nama}" berhasil ditambahkan ke keranjang!`
    );
}

// =====================================
// DASHBOARD ADMIN
// =====================================

function updateDashboard() {

    const produk = getDaftarProduk();
    const pesanan = getDaftarPesanan();

    const totalProduk = document.getElementById("totalProduk");

    if (totalProduk) {
        totalProduk.textContent = produk.length;
    }

    const totalPesanan = document.getElementById("totalPesanan");

    if (totalPesanan) {
        totalPesanan.textContent = pesanan.length;
    }

    const pesananMenunggu = document.getElementById("pesananMenunggu");

    if (pesananMenunggu) {
        pesananMenunggu.textContent = pesanan.filter(
            p => (p.status || "").toLowerCase() === "menunggu"
        ).length;
    }
}

// =====================================
// SINKRONISASI ANTAR TAB
// =====================================

window.addEventListener("storage", function(event) {

    if (
        event.key === "queuePesanan" ||
        event.key === "daftarProduk"
    ) {
        updateDashboard();
    }

});

// =====================================
// MENJALANKAN DASHBOARD
// =====================================

document.addEventListener("DOMContentLoaded", function() {
    updateDashboard();
});
