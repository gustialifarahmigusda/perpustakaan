<?php include ("koneksi.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>
    <?php
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=perpustakaan_smk_telkom.xls");
    ?>
    <h1>SMK TELKOM BANJARBARU</h1>
    <table border="1">
        <tr>
            <th>No</th>
            <th>book code</th>
            <th>book title</th>
            <th>publisher</th>
            <th>book category</th>
            <th>borrower's name</th>
            <th>loan date</th>
            <th>date of return</th>
        </tr>
        <?php
         $sql = "SELECT * FROM informasi_perpustakaan";
         $query =mysqli_query($db, $sql);
         while ($informasi_perpustakaan = mysqli_fetch_array($query)) {
             echo "<tr>";
             echo "<td>". $informasi_perpustakaan ['id']."</td>";
             echo "<td>". $informasi_perpustakaan ['code_buku']."</td>";
             echo "<td>". $informasi_perpustakaan ['judul_buku']."</td>";
             echo "<td>". $informasi_perpustakaan ['penerbit']."</td>";
             echo "<td>". $informasi_perpustakaan ['kategori_buku']."</td>";
             echo "<td>". $informasi_perpustakaan ['nama_peminjam']."</td>";
             echo "<td>". $informasi_perpustakaan ['tanggal_peminjaman']."</td>";
             echo "<td>". $informasi_perpustakaan ['tanggal_pengembalian']."</td>";
             echo "<td>";
             echo "</td>";
            }
            ?>
        </table>
</body>
</html>