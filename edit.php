<?php
include("koneksi.php");

if(!isset($_GET['id'])){
    header('Location: list.php');
}

$id = $_GET['id'];

$sql = "SELECT * FROM informasi_perpustakaan WHERE id=$id";
$query = mysqli_query($db, $sql);
$informasi_perpustakaan = mysqli_fetch_assoc($query);
?>


<!DOCTYPE html>
<html>
    <head>
        <title>Edit Data</title>
    </head>
    <body>
        <h2>informasi perpustakaan</h2>
        <br>
        <br>
        <h3>Tambah Data Siswa</h3>
        <form method="POST" action="proses_edit.php">
            <table>
            <tr>
                <td>Book Code</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $informasi_perpustakaan['id'] ?>">
                    <input type="number" name="code_buku" value="<?php echo $informasi_perpustakaan['code_buku'] ?>">
                </td>
            </tr>
            <tr>
                <td>Book Title </td>
                <td>
                    <input type="text" name="judul_buku" value="<?php echo $informasi_perpustakaan['judul_buku'] ?>">
                </td>
            </tr>
            <tr>
                <td>publisher</td>
                <td>
                    <input type="text" name="penerbit" value="<?php echo $informasi_perpustakaan['penerbit'] ?>">
                </td>
            </tr>
            <tr>
                <td>Book category</td>
                <td>
                    <input type="text" name="kategori_buku" value="<?php echo $informasi_perpustakaan['kategori_buku'] ?>">
                </td>
            </tr>
            <tr>
                <td>Borrower's Name</td>
                <td>
                    <input type="text" name="nama_peminjam" value="<?php echo $informasi_perpustakaan['nama_peminjam'] ?>">
                </td>
            </tr>
            <tr>
                <td>Loan Date</td>
                <td>
                    <input type="date" name="tanggal_peminjaman" value="<?php echo $informasi_perpustakaan['tanggal_peminjaman'] ?>">
                </td>
            </tr>
            <tr>
                <td>date of return</td>
                <td>
                    <input type="date" name="tanggal_pengembalian" value="<?php echo $informasi_perpustakaan['tanggal_pengembalian'] ?>">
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