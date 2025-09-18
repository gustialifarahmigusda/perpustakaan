<!DOCTYPE HTML>
<html>
    <head>
        <title>Tambah data</title>
        <link rel="stylesheet" href="formregister.css">
    </head>
    <body>
    <div class="wrap">
            <div class="container">
        <h1>SMK TELKOM BANJARBARU</h1>
        <h2>Register Page</h2>
        <h3>Input Student Data</h3>
        <form method="POST" action="register_proses.php">
            <table>
            <tr>
                <td>Name:</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Register" name="simpan"></td>
            </tr>
            </table>
        </form>
    </body>
</html>