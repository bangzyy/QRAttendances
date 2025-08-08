<?php
session_start();
require_once '../config/database.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$db = new Database();
$conn = $db->getConnection();

$query = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$query->execute([$username]);
$admin = $query->fetch(PDO::FETCH_ASSOC);

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['username'] = $admin['username'];
    $_SESSION['role'] = 'admin';
header("Location: index.php?url=admin/dashboard");
    exit;
}
$query = $conn->prepare("SELECT * FROM kepala_sekolah WHERE username = ?");
$query->execute([$username]);
$kepala = $query->fetch(PDO::FETCH_ASSOC);

if ($kepala && trim($password) == trim($kepala['password'])) {
    $_SESSION['username'] = $kepala['username'];  // <-- yang bener ini bro
    $_SESSION['role'] = 'kepala';
    header("Location: index.php?url=kepala/dashboard");
    exit;
}


// Cek di tabel guru
$query = $conn->prepare("SELECT * FROM guru WHERE username = ?");
$query->execute([$username]);
$guru = $query->fetch(PDO::FETCH_ASSOC);

if ($guru && trim($password) == trim($guru['password'])) {
    $_SESSION['username'] = $guru['username'];
    $_SESSION['role']     = 'guru';
    $_SESSION['kelompok'] = $guru['kelompok']; // <-- ambil dari tabel guru langsung

    header("Location: index.php?url=guru/dashboard");
    exit;
}


// ==== Cek di tabel bendahara ====
$query = $conn->prepare("SELECT * FROM bendahara WHERE username = ?");
$query->execute([$username]);
$bendahara = $query->fetch(PDO::FETCH_ASSOC);

if ($bendahara && password_verify($password, $bendahara['password'])) {
    $_SESSION['username'] = $bendahara['username'];
    $_SESSION['role']     = 'bendahara';
    header("Location: index.php?url=bendahara/dashboard");
    exit;
}

// ==== Cek di tabel orangtua ====
$query = $conn->prepare("SELECT * FROM orangtua WHERE username = ?");
$query->execute([$username]);
$ortu = $query->fetch(PDO::FETCH_ASSOC);

if ($ortu && password_verify($password, $ortu['password'])) {
    $_SESSION['username'] = $ortu['username'];
    $_SESSION['role']     = 'orangtua';
    $_SESSION['no_kk']    = $ortu['no_kk']; // kalau nanti mau dipakai buat filter data anak
    header("Location: index.php?url=orangtua/dashboard");
    exit;
}

// Kalau semua gagal
$_SESSION['error'] = "Username atau password salah!";
header("Location: login.php");
exit;
?>
