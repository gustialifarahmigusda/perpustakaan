<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Data</title>
    </head>
    <body>
        <h2>informasi perpustakaan</h2>
        <br>
        <br>
        <h3>Tambah Data Siswa</h3>
        <form method="POST" action="tambah_proses.php">
            <table>
            <tr>
                <td>id</td>
                <td><input type="text" name="id" placeholder="id"></td>
            </tr>
            <tr>
                <td>Kode Buku</td>
                <td><input type="number" name="code_buku" placeholder="code_buku"></td>
            </tr>
            <tr>
                <td>judul buku</td>
                <td><input type="text" name="judul_buku" placeholder="judul_buku"></td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td><input type="text" name="penerbit" placeholder="penerbit"></td>
            </tr>
            <tr>
                <td>kategori Buku</td>
                <td><input type="text" name="kategori_buku" placeholder="kategori_buku"></td>
            </tr>
            <tr>
                <td>nama peminjam</td>
                <td><input type="text" name="nama_peminjam" placeholder="nama_peminjam"></td>
            </tr>
            <tr>
                <td>tanggal peminjaman</td>
                <td><input type="date" name="tanggal_peminjaman" placeholder="tanggal_peminjaman"></td>
            </tr>
            <tr>
                <td>tanggal pengembalian</td>
                <td><input type="date" name="tanggal_pengembalian" placeholder="tanggal_pemgembalian"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="SUBMIT" name="submit"></td>
            </tr>
        </form>
        </table>
    </body>
</html>