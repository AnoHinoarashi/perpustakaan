<?php
session_start();
require_once 'koneksi.php';
require_once 'auth.php';
$sql = "SELECT * FROM anggota order by id desc";
$hasil = mysqli_query($koneksi, $sql);
//echo mysqli_num_rows($hasil) . '<br>';
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data</title>
    <style>
        th {
            background-color: #82cdff;
        }
        td {
            text-align: center;
            background-color: #e6fffe;
        }
    </style>
</head>
<body>
    <h2>Data Anggota </h2>
   <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>No Anggota</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr><td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($baris['no_anggota']); ?></td>
        <td><?php echo htmlspecialchars($baris['nama_lengkap']); ?></td>
        <td><?php echo htmlspecialchars($baris['email']); ?></td>
        <td><?php echo htmlspecialchars($baris['no_hp']); ?></td>
        <td><?php echo htmlspecialchars($baris['jenis_anggota']); ?></td>
        <td><?php echo htmlspecialchars($baris['alamat']); ?></td>
        <td><a href="edit.php?id=<?php echo (int) $baris["id"]; ?>">Edit</a>
        <form class="inline" action="hapus.php" method="post"
        onsubmit="return confirm('yakin ingin menghapus data ini?');">
        <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
        <input type="submit" value="Hapus">
        </form>
        </td>
    </tr>
        <?php } ?>
    </table><br>
    <a href="form_anggota.php">Tambah anggota</a>
    <form action="logout.php" method="post" style="display: inline;">
        <onsubmit="return confirm('yakin ingin logout?');">
            <button type="submit">Logout</button>
        </onsubmit>
    </form>
</body>
</html>