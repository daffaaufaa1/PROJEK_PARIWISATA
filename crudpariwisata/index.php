<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['username'])) {
header("location:login.php?pesan=logindulu");
exit;
}
$sql = "SELECT * FROM nover";
$query = mysqli_query($koneksi,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data pembeli</title>
    
</head>
<body>
    <h1>>SELAMAT DATANG DI NOVEL></h1><br>

    <a href="tambah.php"><button>tambah</button></a><br><br>
        <table border ="1">
            <tr>
                <th>no</th>
                <th>judul</th>
                <th>pengarang</th>
                <th>harga</th>
                <th>Aksi</th>
            </tr>
        <?php while ($nover = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?= $nover['no'];?></td>
                <td><?= $nover['judul'];?></td>
                <td><?= $nover['pengarang'];?></td>
                <td><?= $nover['harga'];?></td>
                <td>
                <a href="edit.php?no=<?= $nover['no']?>">Edit</a>
                <a href="hapus.php?no=<?= $nover['no']?>">Hapus</a>

                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>