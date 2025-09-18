<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "perpustakaan";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db){
    die ("gagal Terhubung ke Database : " . mysqli_connect_error());
}
?>