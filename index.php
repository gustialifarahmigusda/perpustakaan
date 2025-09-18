  <?php
    session_start();
    if($_SESSION['status']!="login"){
        header("location:login.php?belum_login");
    }
?>
<?php include ("koneksi.php"); ?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Welcome to library SMK TELKOM BANJARBARU</title>
        <link rel="stylesheet" href="index.css" />
    </head>
<body>
    <h1>LIBRARY SMK TELKOM BANJARBARU</h1>
    <h3>WELCOME <?php echo $_SESSION['username'];?>! you have successfully logged in. </h3>
    <div class="nav">
        <ul>
        <li><a href="list.php">Student data</a></li>
        <li><a href="tambah.php">Input Student data</a></li>
        <li><a href="logout.php">LogOut</a></li>
        </ul>
    </div>
</body>
</html>


