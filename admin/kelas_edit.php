<?php
include "../koneksi.php";

// Cek apakah ada ID absensi di URL
if (!isset($_GET['id'])) {
    header("Location: index.php?page=kelas");
    exit;
}

$id = $_GET['id'];

// Ambil data absensi berdasarkan ID
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas=$id"));

// Proses update data
if (isset($_POST['update'])) {
  $nama_kelas = $_POST['nama_kelas'];
    $id_guru = $_POST['id_guru'];
    $id_jurusan    = $_POST['id_jurusan'];

    mysqli_query($koneksi, "UPDATE kelas SET 
        nama_kelas='$nama_kelas',
        id_guru='$id_guru',
        id_jurusan='$id_jurusan'
        WHERE id_kelas=$id");

    header("Location: index.php?page=kelas&pesan=edit");
    exit;
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h2 class="mb-4">Edit Data kelas</h2>

    <form method="post">
        <div class="row">

             <div class="col-md-3 mb-3">
                <label class="form-label">nama kelas</label>
                <input type="text" name="nama_kelas" class="form-control" value="<?= $data['nama_kelas'] ?>" required>
            </div>
        </div>

           <div class="mb-3">
            <label class="form-label">guru</label>
            <select name="id_guru" class="form-control" required>
                <option value="">-- Pilih guru --</option>
                <?php
                $qguru = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
                while ($guru = mysqli_fetch_assoc($qguru)) {
                    $selected = ($guru['id_guru'] == $data['id_guru']) ? "selected" : "";
                    echo "<option value='{$guru['id_guru']}' $selected>{$guru['nama_guru']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">jurusan</label>
            <select name="id_jurusan" class="form-control" required>
                <option value="">-- Pilih jurusan --</option>
                <?php
                $qjurusan = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
                while ($jurusan = mysqli_fetch_assoc($qjurusan)) {
                    $selected = ($jurusan['id_jurusan'] == $data['id_jurusan']) ? "selected" : "";
                    echo "<option value='{$jurusan['id_jurusan']}' $selected>{$jurusan['nama_jurusan']}</option>";
                }
                ?>
            </select>
        </div>


       
<div class="row">
    <div class="col-auto">
        <button type="submit" name="update" class="btn btn-success">Update</button>
    </div>
    <div class="col-auto">
        <a href="index.php?page=kelas" class="btn btn-secondary">Kembali</a>
    </div>
</div>
    
    </form>
</div>
