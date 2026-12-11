// auth.js - sesi login sederhana (demo, tersimpan di localStorage)
var KEY_SESI = "sesiLogin";
var KEY_USER = "daftarUser";
var AKUN_ADMIN = { nama: "Admin Toko", email: "admin@toko.com", password: "admin123", role: "admin" };

function ambilSesi() {
    try { return JSON.parse(localStorage.getItem(KEY_SESI)); } catch (e) { return null; }
}

function ambilDaftarUser() {
    try { return JSON.parse(localStorage.getItem(KEY_USER)) || []; } catch (e) { return []; }
}

// Halaman tujuan setelah login. Ganti nama file sesuai halaman produk milikmu.
var HALAMAN_ADMIN = "admin-dashboard.html";
var HALAMAN_USER = "produk.html";

function halamanUtama(role) {
    return role === "admin" ? HALAMAN_ADMIN : HALAMAN_USER;
}

// Dipakai di halaman yang dilindungi. role: "admin" atau "user"
function requireRole(role) {
    var sesi = ambilSesi();
    if (!sesi) { window.location.replace("akun.html"); return null; }
    if (sesi.role !== role) { window.location.replace(halamanUtama(sesi.role)); return null; }
    return sesi;
}

function keluar() {
    if (!confirm("Yakin ingin keluar?")) return;
    localStorage.removeItem(KEY_SESI);
    window.location.href = "katalog.html";
}
