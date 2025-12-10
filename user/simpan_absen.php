<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['login'])){
    header("Location: tes.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){

    $tanggal = $_POST['tanggal'];
    $kehadiran = $_POST['kehadiran'];

    foreach($kehadiran as $id_siswa => $ket){
        mysqli_query($koneksi,
            "INSERT INTO absensi (id_siswa, tgl_absensi, keterangan)
             VALUES ('$id_siswa', '$tanggal', '$ket')"
        );
    }

    echo "<script>
        alert('Absensi berhasil disimpan!');
        window.location.href='absen4.php';
    </script>";

} else {
    echo "<script>
        alert('Akses tidak valid!');
        window.location.href='absen4.php';
    </script>";
}
?>
