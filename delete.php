<?php

include("koneksi.php");

if(isset($_GET['id'])){
    $id     =$_GET['id'];

    $sql    ="DELETE FROM informasi_perpustakaan WHERE id=$id";
    $query  =mysqli_query($db, $sql);

    if($query){
        header('Location: list.php');
    } else {
        die("Gagal menghapus...");
    }
} else {
    die("Akses dilarang...");
}
?>