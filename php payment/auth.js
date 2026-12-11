// Autentikasi DEMO berbasis localStorage. Bukan autentikasi produksi/server.
var KEY_SESI = "sesiLogin";
var KEY_USER = "daftarUser";
var AKUN_ADMIN = {
    nama: "Admin Toko",
    email: "admin@toko.com",
    password: "admin123",
    role: "admin"
};

var HALAMAN_ADMIN = "admin-dashboard.html";
var HALAMAN_USER = "katalog.html";

function ambilSesi() {
    try {
        return JSON.parse(localStorage.getItem(KEY_SESI) || "null");
    } catch (error) {
        return null;
    }
}

function ambilDaftarUser() {
    try {
        var users = JSON.parse(localStorage.getItem(KEY_USER) || "[]");
        return Array.isArray(users) ? users : [];
    } catch (error) {
        return [];
    }
}

function simpanSesi(akun) {
    var sesi = {
        nama: akun.nama,
        email: akun.email,
        role: akun.role,
        telepon: akun.telepon || "",
        alamat: akun.alamat || ""
    };

    localStorage.setItem(KEY_SESI, JSON.stringify(sesi));
    // Backward compatibility untuk halaman lama yang membaca userLogin.
    localStorage.setItem("userLogin", JSON.stringify(sesi));
}

function halamanUtama(role) {
    return role === "admin" ? HALAMAN_ADMIN : HALAMAN_USER;
}

function requireRole(role) {
    var sesi = ambilSesi();

    if (!sesi) {
        window.location.replace("akun.html");
        return null;
    }

    if (sesi.role !== role) {
        window.location.replace(halamanUtama(sesi.role));
        return null;
    }

    return sesi;
}

function keluar() {
    if (!window.confirm("Yakin ingin keluar?")) return;
    localStorage.removeItem(KEY_SESI);
    localStorage.removeItem("userLogin");
    window.location.href = "akun.html";
}
