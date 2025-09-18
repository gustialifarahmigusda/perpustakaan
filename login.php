<!DOCTYPE html>
<html>
<head>
    <title>LOGIN PAGE</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <center>
    <div class="wrap">
            <div class="container">
    <h1>LOGIN PAGE - SMK TELKOM BANJARBARU</h1>
    <form method="POST" action="login_proses.php">
        <table>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" placeholder="Username"></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" placeholder="Password"></td>
            </tr>
            <td></td>
            <td><input type="submit" name="login" value="LOGIN"></td>
        </table>
    </form>
    <p>Don't have an account,please click <a href="form_register.php">Register</a></p>
    </center>
</body>
</html>