// Inisialisasi katalog demo dan statistik dashboard.
const produkAwal = [
    {id:"P001",nama:"Laptop Asus Vivobook 14",harga:8500000,stok:10,kategori:"Elektronik",unggulan:true,gambar:"https://placehold.co/400x300/2563eb/ffffff?text=Laptop+Asus",deskripsi:"Laptop ringan untuk kuliah dan kerja. Prosesor Core i5, RAM 8GB, SSD 512GB NVMe, layar Full HD Anti-Glare."},
    {id:"P002",nama:"Mouse Wireless Logitech",harga:150000,stok:25,kategori:"Aksesoris",unggulan:false,gambar:"https://placehold.co/400x300/0f172a/ffffff?text=Mouse+Wireless",deskripsi:"Mouse nirkabel ergonomis dengan sensor optik presisi tinggi."},
    {id:"P003",nama:"Keyboard Mechanical RGB",harga:450000,stok:15,kategori:"Aksesoris",unggulan:true,gambar:"https://placehold.co/400x300/4f46e5/ffffff?text=Keyboard+RGB",deskripsi:"Keyboard mekanikal dengan lampu RGB."},
    {id:"P004",nama:"Headset Gaming Surround",harga:320000,stok:8,kategori:"Audio",unggulan:false,gambar:"https://placehold.co/400x300/059669/ffffff?text=Headset+Gaming",deskripsi:"Headset gaming dengan suara jernih."},
    {id:"P005",nama:"Monitor LED IPS 24 Inch",harga:1750000,stok:5,kategori:"Elektronik",unggulan:true,gambar:"https://placehold.co/400x300/d97706/ffffff?text=Monitor+24+Inch",deskripsi:"Monitor IPS 24 inch."}
];

function bacaArrayStorage(key) {
    try {
        const value = JSON.parse(localStorage.getItem(key) || "[]");
        return Array.isArray(value) ? value : [];
    } catch (error) {
        console.error("Data localStorage tidak valid:", key, error);
        return [];
    }
}

if (!localStorage.getItem("daftarProduk")) {
    localStorage.setItem("daftarProduk", JSON.stringify(produkAwal));
}

function getDaftarProduk() {
    return bacaArrayStorage("daftarProduk");
}

function getDaftarPesanan() {
    return bacaArrayStorage("queuePesanan");
}

function formatRupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
}

function tambahKeKeranjang(idProduk) {
    const produk = getDaftarProduk().find(p => String(p.id) === String(idProduk));

    if (!produk || Number(produk.stok) <= 0) {
        alert("Maaf, stok produk habis atau produk tidak ditemukan.");
        return;
    }

    const keranjang = bacaArrayStorage("keranjangBelanja");
    const item = keranjang.find(p => String(p.id) === String(idProduk));
    const jumlahSaatIni = item ? Number(item.qty) || 0 : 0;

    if (jumlahSaatIni >= Number(produk.stok)) {
        alert("Jumlah di keranjang sudah mencapai stok yang tersedia.");
        return;
    }

    if (item) {
        item.qty = jumlahSaatIni + 1;
    } else {
        keranjang.push({
            id: produk.id,
            nama: produk.nama,
            harga: Number(produk.harga),
            gambar: produk.gambar || "",
            qty: 1
        });
    }

    localStorage.setItem("keranjangBelanja", JSON.stringify(keranjang));
    alert('"' + produk.nama + '" berhasil ditambahkan ke keranjang.');
}

async function updateDashboard() {
    const produk = getDaftarProduk();
    const totalProduk = document.getElementById("totalProduk");
    const totalPesanan = document.getElementById("totalPesanan");
    const pesananMenunggu = document.getElementById("pesananMenunggu");

    if (totalProduk) totalProduk.textContent = produk.length;

    if (!totalPesanan || !pesananMenunggu) return;

    try {
        const response = await fetch("pesanan_api.php?action=stats", {cache:"no-store"});
        if (!response.ok) throw new Error("HTTP " + response.status);
        const data = await response.json();
        if (data.status !== "success") throw new Error(data.message || "Gagal membaca statistik.");
        totalPesanan.textContent = data.total;
        pesananMenunggu.textContent = data.menunggu;
    } catch (error) {
        console.error("Statistik pesanan tidak dapat dimuat:", error);
        totalPesanan.textContent = "—";
        pesananMenunggu.textContent = "—";
    }
}

window.addEventListener("storage", event => {
    if (event.key === "daftarProduk") updateDashboard();
});

document.addEventListener("DOMContentLoaded", updateDashboard);
