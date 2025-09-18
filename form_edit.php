<?php
include("koneksi.php");

if(!isset($_GET['id'])){
    header('location: list.php');
}

$id = $_GET['id'];

$sql = "SELECT * FROM informasi_perpustakaan WHERE id=$id";
$query = mysqli_query ($db, $sql);
$informasi_perpustakaan = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
    <head>      
         <title>Tambah Data</title>
         <link rel="stylesheet" href="formedit.css">
    </head> 
    <body>
    <div class="wrap">
            <div class="container">
        <h1>SMK TELKOM BANJARBARU</h1>
        <a href="index.php">Back</a>
        <h2>Input Student Data</h2>
        <form method="POST" action="edit_proses.php">
            <table>
            <tr>
                <td>code buku </td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $informasi_perpustakaan ['id'] ?>"/>
                    <input type="text" name="code_buku" value="<?php echo $informasi_perpustakaan ['code_buku'] ?>"/>
                </td>
            </tr>
            <tr>
                <td>Title Book </td>
                    <td><input type="text" name="judul_buku" value="<?php echo $informasi_perpustakaan ['judul_buku'] ?>"/>
                </td>
            </tr>
            <tr>
                <td>Publisher </td>
                <td>
                    <input type="text" name="penerbit" value="<?php echo $informasi_perpustakaan ['penerbit'] ?>"/>
                </td>
            </tr>
            <tr>
                <td>Book category </td>
                    <td><input type="text" name="kategori_buku" value="<?php echo $informasi_perpustakaan ['kategori_buku'] ?>"/>
                </td>
            </tr>
            <tr>
                <td>Borrower's Name </td>
                <td>
                    <input type="text" name="nama_peminjam" value="<?php echo $informasi_perpustakaan ['nama_peminjam'] ?>"/>
                </td>
            </tr>
            <tr>
                <td>Loan Date </td>
                    <td><input type="date" name="tanggal_peminjaman" value="<?php echo $informasi_perpustakaan ['tanggal_peminjaman'] ?>"/>
                </td>
            </tr>
            <tr>
                <td>Return Of date </td>
                <td>
                    <input type="date" name="tanggal_pengembalian" value="<?php echo $informasi_perpustakaan ['tanggal_pengembalian'] ?>"/>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="SUBMIT" name="simpan"></td>
            </tr>
         </form>
         </table>
    </body>
</html>