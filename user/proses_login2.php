<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

 
$sql = "SELECT * FROM guru WHERE username='$username' AND password='$password'";


$query = mysqli_query($koneksi, $sql);
$cek = mysqli_num_rows($query);

if($cek > 0) {
    $data = mysqli_fetch_assoc($query);

    //simpan session
    $_SESSION['username'] = $data['username'];
    $_SESSION['login'] = true;

    echo"<script>
        alert('Login Berhasil');
        window.location.href = 'jurnall.php';
        </script>";
} else {
    echo"<script>
        alert('Login Gagal, Username atau Password Salah');
        window.location.href = 'tes.php';
        </script>";
   

}
?>
