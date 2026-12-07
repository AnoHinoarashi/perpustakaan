<?php
<h2>
    Wellcome, echo htmlspecialchars($_SESSION['nama_lengkap']); to the Anggota Management System
</h2>
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}