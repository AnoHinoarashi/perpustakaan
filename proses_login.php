<?php
session_start();
require_once 'koneksi.php';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$sql = "SELECT id, username, password, nama_lengkap FROM user WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);


if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    header("location: data.php");
    exit;
}
$_SESSION['login_error'] = "username atau password salah.";
header("location: login.php");
exit;