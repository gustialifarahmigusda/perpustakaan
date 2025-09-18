<?php
include ("koneksi.php");

if(isset($_POST['submit'])){

    $code_buku                  =$_POST['code_buku'];
    $judul_buku                 =$_POST['judul_buku'];
    $penerbit                   =$_POST['penerbit'];
    $kategori_buku              =$_POST['kategori_buku'];
    $nama_peminjam              =$_POST['nama_peminjam'];
    $tanggal_peminjaman         =$_POST['tanggal_peminjaman'];
    $tanggal_pengembalian       =$_POST['tanggal_pengembalian'];


    $sql = "INSERT INTO informasi_perpustakaan (code_buku, judul_buku, penerbit, kategori_buku, nama_peminjam, tanggal_peminjaman, tanggal_pengembalian) VALUE ('$code_buku', '$judul_buku', '$penerbit', '$kategori_buku', '$nama_peminjam', '$tanggal_peminjaman', '$tanggal_pengembalian')";
    $query = mysqli_query($db, $sql);

    if ($query){
        header('Location: list.php?status=sukses');
    }else{
        header('Location: list.php?status=gagal');
    }
} else {
    die ("Akses dilarang.....");
}
?>