<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

// cek login MPK
$sql = "SELECT * FROM mpk WHERE username='$username' AND password='$password'";
$query = mysqli_query($koneksi, $sql);
$cek = mysqli_num_rows($query);

if($cek > 0) {
    $data = mysqli_fetch_assoc($query);

    // Ambil nama kelas
    $id_kelas = $data['id_kelas'];
    $qKelas = mysqli_query($koneksi, "SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas'");
    $kelas = mysqli_fetch_assoc($qKelas);

    // simpan session
    $_SESSION['username'] = $data['username'];
    $_SESSION['login'] = true;
    $_SESSION['id_kelas'] = $id_kelas;
    $_SESSION['nama_kelas'] = $kelas['nama_kelas'];

    echo "<script>
        alert('Login Berhasil');
        window.location.href = 'absen4.php';
    </script>";
} else {
    echo "<script>
        alert('Login gagal! Username atau password salah.');
        window.location.href='tes.php';
    </script>";
}
?>    