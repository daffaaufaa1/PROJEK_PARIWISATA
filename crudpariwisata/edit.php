<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['username'])) {
header("location:login.php?pesan=logindulu");
exit;
}
$no = $_GET['no'];
$sql = "SELECT * FROM nover WHERE no = '$no'";
$query =mysqli_query($koneksi,$sql);

while ($nover = mysqli_fetch_assoc($query)) { 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>proses Edit</title>
</head>
<body>
    <h1>EDIT</h1>
    <form action="proses_edit.php" method="get">
        <input type="hidden" name="no" value="<?= $nover['no']?>"><br><br>

        <label for="">judul</label>
        <input type="text" name="judul" id="" value="<?= $nover['judul']?>"><br>

        <label for="">pengarang</label>
        <input type="text" name="pengarang" id="" value="<?= $nover['pengarang']?>"><br><br>

        <label for="">harga</label>
        <input type="number" name="harga" id="" value="<?= $nover['harga']?>"><br><br>

        <input type="submit" value="Update">
    </form>


</body>
</html>
<?php } ?>