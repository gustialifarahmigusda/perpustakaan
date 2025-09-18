<?php

include("koneksi.php");

if(isset($_POST['simpan'])){

    $id                     =$_POST['id'];
    $code_buku              =$_POST['code_buku'];
    $judul_buku             =$_POST['judul_buku'];
    $penerbit               =$_POST['penerbit'];
    $kategori_buku          =$_POST['kategori_buku'];
    $nama_peminjam          =$_POST['nama_peminjam'];
    $tanggal_peminjaman     =$_POST['tanggal_peminjaman'];
    $tanggal_pengembalian   =$_POST['tanggal_pengembalian'];


    $sql = "UPDATE informasi_perpustakaan SET code_buku='$code_buku', judul_buku='$judul_buku', penerbit='$penerbit', kategori_buku='$kategori_buku', nama_peminjam='$nama_peminjam', tanggal_peminjaman='$tanggal_peminjaman', tanggal_pengembalian='$tanggal_pengembalian' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: list.php');
    } else {
        die("Gagal Menyimpan perubahan");
    }

} else {
    die ("Akses dilarang...");
}

?>