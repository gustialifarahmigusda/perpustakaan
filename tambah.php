<!DOCTYPE html>
<html>
    <head>       
        <title>Add Data</title>
        <link rel="stylesheet" href="tambah.css">
    </head>
    <body>
        <div class="wrap">
            <div class="container">
        <h1>SMK TELKOM BANJARBARU</h1>
        <h2>Library</h2>
        <form method="POST" action="tambah_proses.php">
            <table>
            <tr>
                <td>Book Code: </td>
                <td><input type="number" name="code_buku" placeholder="book_code"></td>
            </tr>
            <tr>
                <td>Book Title: </td>
                <td><input type="text" name="judul_buku" placeholder="Book_Title"></td>
            </tr>
            <tr>
                <td>Publisher: </td>
                <td><input type="text" name="penerbit" placeholder="Publisher"></td>
            </tr>
            <tr>
                <td>Book Category: </td>
                <td><input type="text" name="kategori_buku" placeholder="Book_Category"></td>
            </tr>
            <tr>
                <td>Borrower's name: </td>
                <td><input type="text" name="nama_peminjam" placeholder="Borrower's_name"></td>
            </tr>
            <tr>
                <td>Loan date:</td>
               <td><input type="date" name="tanggal_peminjaman" placeholder="Loan_date"></td>
            </tr>
            <tr>
                <td>Date of return: </td>
                <td><input type="date" name="tanggal_pengembalian" placeholder="Date of return"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="submit">Submit</button>
                <button type="reset" name="reset">Reset</button
                </td>
            </tr>
         </form>
         </div>
         </div>
        </table>
    </body>
</html>
