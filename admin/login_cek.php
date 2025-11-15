<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']); // password terenkripsi MD5

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) > 0){
    // Login berhasil, buat session
    $_SESSION['admin_login'] = true;
    $_SESSION['username'] = $username;

    // Alert login berhasil, redirect ke admin
    echo "<script>
        alert('Login Berhasil');
        window.location='halaman_edmin.php';
    </script>";

} else {
    // Login gagal, alert dan tetap ke login
    echo "<script>
        alert('Login gagal! Username atau password salah.');
        window.location='index.php';
    </script>";
}
?>
