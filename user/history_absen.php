<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: tes.php");
    exit;
}

$id_kelas = $_SESSION['id_kelas'];
$nama_kelas = $_SESSION['nama_kelas'];

$sql = "SELECT a.*, s.nama_siswa, k.nama_kelas
        FROM absensi a
        JOIN siswa s ON a.id_siswa=s.id_siswa
        JOIN kelas k ON s.id_kelas=k.id_kelas
        WHERE s.id_kelas='$id_kelas'
        ORDER BY a.tgl_absensi DESC, s.nama_siswa ASC";

$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>History Kelas <?= $nama_kelas ?></title>
<link rel="stylesheet" href="historyy.css">
</head>
<body>

<div class="overlay"></div>

<div class="form-box" style="display:block;">
    <div class="back-btn" onclick="window.location.href='absen4.php'">⬅ Kembali</div>

    <h2>History Absensi Kelas <?= $nama_kelas ?></h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
        </tr>

        <?php
        if(mysqli_num_rows($result)>0){
            $no=1;
            while($row=mysqli_fetch_assoc($result)){
                echo "
                <tr>
                    <td>$no</td>
                    <td>{$row['nama_siswa']}</td>
                    <td>{$row['nama_kelas']}</td>
                    <td>{$row['tgl_absensi']}</td>
                    <td>{$row['keterangan']}</td>
                </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada data</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
