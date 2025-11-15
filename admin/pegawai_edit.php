<?php
include "../koneksi.php";

// Cek apakah ada ID pegawai di URL
if (!isset($_GET['id'])) {
    header("Location: index.php?page=pegawai");
    exit;
}

$id = $_GET['id'];

// Ambil data pembayaran berdasarkan ID
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai=$id"));

// Proses update data
if (isset($_POST['update'])) {
  $nama_pegawai= $_POST['nama_pegawai'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat    = $_POST['alamat'];
     $telp   = $_POST['telp'];
     $username    = $_POST['username'];
     
    mysqli_query($koneksi, "UPDATE pegawai SET 
        nama_pegawai='$nama_pegawai',
        tgl_lahir='$tgl_lahir',
        alamat='$alamat',
        telp='$telp',
        username='$username',
        WHERE id_pembayaran=$id");

    header("Location: index.php?page=pegawai&pesan=edit");
    exit;
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h2 class="mb-4">Edit Data pegawai</h2>

    <form method="post">
        <div class="row">
         <div class="col-md-3 mb-3">
                <label class="form-label">nama pegawai</label>
                <input type="date" name="nama_pegawai" class="form-control" value="<?= $data['nama_pegawai'] ?>" required>
            </div>


            <div class="col-md-3 mb-3">
                <label class="form-label">tgl lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" value="<?= $data['tgl_lahir'] ?>" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">alamat</label>
                <input type="text" name="alamat" class="form-control" value="<?= $data['alamat'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">telp</label>
            <input type="text" name="telp" class="form-control" value="<?= $data['telp'] ?>" required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">username</label>
                <input type="text" name="username" class="form-control" maxlength="15" value="<?= $data['username'] ?>" required>
            </div>

<div class="row">
    <div class="col-auto">
        <button type="submit" name="update" class="btn btn-success">Update</button>
    </div>
    <div class="col-auto">
        <a href="index.php?page=pegawai" class="btn btn-secondary">Kembali</a>
    </div>
</div>
    
    </form>
</div>
