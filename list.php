<?php include ("koneksi.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student data</title>
    <script src="_https://kit.fontawesome.com/b99e675b6e.js_"></script>
    <link rel="stylesheet" href="list.css"
</head>
<body>
    <div class="wrapper">
        <div class="header">
        <p>LIBRARY SMK TELKOM BANJARBARU</p>
    </div>
    <div class="nav">
        <ul>
        <li><a href="tambah.php">input data</a></li>
        <li><a href="cetak.php">print</a></li>
        <li><a href="index.php">Back</a></li>
        </ul>
    </div>
    <form action="list.php" method="get">
        <label>search:</label>
        <input type = "text" name ="search">
        <input type = "submit" value="search">
    </form>
        <?php
        if(isset($_GET['search'])){
            $search = $_GET['search'];
        }
        ?>
    <table border=1>
        <tr> 
            <th>No</th>
            <th>book code</th>
            <th>book title</th>
            <th>publisher</th>
            <th>book category</th>
            <th>borrower's name</th>
            <th>loan date</th>
            <th>date of return</th>
            <th>action</th>
        </tr>
<?php
$no = 0;
if (isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM informasi_perpustakaan WHERE id like '%$search%' OR code_buku like '%$search' OR judul_buku like '%$search' OR penerbit like '%$search%' OR kategori_buku like '%$search%' OR nama_peminjam like '%$search%' OR tanggal_peminjaman like '%$search%' OR tanggal_pengembalian like '%$search'";
} else {
    $query = "SELECT * FROM informasi_perpustakaan";
}
$query = mysqli_query($db, $query);
while ($informasi_perpustakaan = mysqli_fetch_array($query)){
    $no++;
    echo "<tr>";
    echo "<td>". $no."</td>";
    echo "<td>". $informasi_perpustakaan ['code_buku']."</td>";
    echo "<td>". $informasi_perpustakaan['judul_buku']."</td>";
    echo "<td>". $informasi_perpustakaan ['penerbit']."</td>";
    echo "<td>". $informasi_perpustakaan ['kategori_buku']."</td>";
    echo "<td>". $informasi_perpustakaan ['nama_peminjam']."</td>";
    echo "<td>". $informasi_perpustakaan ['tanggal_peminjaman']."</td>";
    echo "<td>". $informasi_perpustakaan ['tanggal_pengembalian']."</td>";
    echo "<td>";
    echo "<a href='form_edit.php?id=" . $informasi_perpustakaan['id'] . "'>EDIT</a> |";
    echo "<a href='delete.php?id=" . $informasi_perpustakaan['id'] . "'>DELETE</a>";
    echo "</td>";
}
?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</table>
</body>
  </html>

