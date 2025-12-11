<?php
session_start();
include "../koneksi/koneksi.php";
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO user (username,password) VALUES ('$username','$password')";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("Location:../login/login.php?daftar=sukses");
    exit;
} else {
    header("Location:daftar.php?daftar=gagal");
    exit;
}
