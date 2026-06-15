<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['login'])){

    $nis = $_POST['nis'];
    $password = $_POST['password'];

    $q = mysqli_query($conn,
    "SELECT * FROM users WHERE nis='$nis'");

    $data = mysqli_fetch_assoc($q);

    if($data && password_verify($password,$data['password'])){

        $_SESSION['id'] = $data['id'];
        $_SESSION['role'] = $data['role'];

        if($data['role']=="siswa"){
            header("Location:siswa/dashboard.php");
            exit;
        }else{
            header("Location:walikelas/dashboard.php");
            exit;
        }

    } else {
        echo "Login gagal";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Absensi</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">

    <label>NIS</label><br>
    <input type="text" name="nis" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>

</body>
</html>