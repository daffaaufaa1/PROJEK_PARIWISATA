<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];


if ($username == "root" && $password == "admin123") {
    $_SESSION['status'] = " super administrator" ;
    header("location:index.php?login=sukses");
}else {
    header("location:login.php?login=gagal");
}
?>