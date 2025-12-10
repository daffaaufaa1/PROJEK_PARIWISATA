<?php
include "koneksi.php";
session_start();
$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    header("location: login.php?login=kosong");
    exit;
}


$sql = "SELECT * FROM user WHERE username = '$username' AND password = MD5('$password')";
$query = mysqli_query($koneksi, $sql);


if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    if ($data['role'] == "custumer") {
        $_SESSION['username'] = $data['username'];
        $_SESSION['id_user'] = $data['id_user'];
        header("location: home.php?login=sukses");
        exit;
    } else if ($data['role'] == "admin") {
        $_SESSION['admin'] = $data['username'];
        $_SESSION['id_user'] = $data['id_user'];
        header("location: home.php?loginAdmin=sukses");
        exit;
    }
} else {
    header("location: login.php?login=gagal");
    exit;
}
?>
