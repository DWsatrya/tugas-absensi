<?php
session_start();

// Proteksi halaman admin
if(!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true){
    header("Location: index.php"); // redirect ke login jika session tidak ada
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Halaman Admin</title>
  <link rel="stylesheet" href="stylee.css">
</head>
<body>
<div class="content">
    <header>
        <h1 class="judul">RPL-SMK Negeri 1 Sukawati</h1>
        <h3 class="deskripsi">Membuat Halaman Web Dinamis dengan PHP</h3>
    </header>

    <div class="menu">
        <ul>
            <li><a href="halaman_edmin.php?page=home">HOME</a></li>
            <li><a href="halaman_edmin.php?page=guru">GURU</a></li>
            <li><a href="halaman_edmin.php?page=pegawai">PEGAWAI</a></li>
            <li><a href="halaman_edmin.php?page=jurusan">JURUSAN</a></li>
            <li><a href="halaman_edmin.php?page=kelas">KELAS</a></li>
            <li><a href="halaman_edmin.php?page=mpk">MPK</a></li>
            <li><a href="halaman_edmin.php?page=jurnal">JURNAL</a></li>
            <li><a href="halaman_edmin.php?page=pembayaran">PEMBAYARAN</a></li>
            <li><a href="halaman_edmin.php?page=siswa">SISWA</a></li>
            <li><a href="halaman_edmin.php?page=absensi">ABSENSI</a></li>
        </ul>
    </div>

    <div class="badan">
    <?php
    if(isset($_GET['page'])){
        $page = $_GET['page'];
        switch($page){
            case 'home': include "home.php"; break;
            case 'guru': include "guru.php"; break;
            case 'pegawai': include "pegawai.php"; break;
            case 'jurusan': include "jurusan.php"; break;
            case 'kelas': include "kelas.php"; break;
            case 'mpk': include "mpk.php"; break;
            case 'jurnal': include "jurnal.php"; break;
            case 'pembayaran': include "pembayaran.php"; break;
            case 'siswa': include "siswa.php"; break;
            case 'absensi': include "absensi.php"; break;
            default:
                echo "<center><h3>Maaf, halaman tidak ditemukan</h3></center>";
        }
    } else {
        include "home.php";
    }
    ?>
    </div>
</div>
</body>
</html>
