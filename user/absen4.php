<?php
// DEBUG: aktifkan sementara (matikan di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

// pastikan koneksi ada
if (!isset($koneksi)) {
    die("Error: koneksi database tidak ditemukan. Periksa file koneksi.php.");
}

// pastikan login
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header("Location: tes.php");
    exit;
}

// ambil id_kelas dari session
if(!isset($_SESSION['id_kelas']) || empty($_SESSION['id_kelas'])){
    // session id_kelas tidak ada — redirect ke login agar tidak error
    header("Location: tes.php");
    exit;
}

$id_kelas = mysqli_real_escape_string($koneksi, $_SESSION['id_kelas']);

// ambil nama_kelas jika belum disimpan di session
if(isset($_SESSION['nama_kelas']) && !empty($_SESSION['nama_kelas'])){
    $nama_kelas = $_SESSION['nama_kelas'];
} else {
    $qKelas = mysqli_query($koneksi, "SELECT nama_kelas FROM kelas WHERE id_kelas = '$id_kelas' LIMIT 1");
    if(!$qKelas){
        die("Query gagal (ambil nama kelas): " . mysqli_error($koneksi));
    }
    $kelasData = mysqli_fetch_assoc($qKelas);
    if($kelasData && isset($kelasData['nama_kelas'])){
        $nama_kelas = $kelasData['nama_kelas'];
        // simpan ke session supaya tidak query berulang
        $_SESSION['nama_kelas'] = $nama_kelas;
    } else {
        $nama_kelas = "Unknown";
    }
}

// ambil daftar siswa dengan pengecekan error
$sql_siswa = "SELECT * FROM siswa WHERE id_kelas = '$id_kelas' ORDER BY nama_siswa ASC";
$result_siswa = mysqli_query($koneksi, $sql_siswa);
if($result_siswa === false){
    die("Query gagal (ambil siswa): " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Absensi Kelas <?= htmlspecialchars($nama_kelas); ?></title>
<style>
  /* ===== FONT ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

/* ===== ANIMASI ===== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== BODY ===== */
body {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
    background-image: url('https://smkn1sukawati.sch.id/wp-content/uploads/2024/02/425996025_3252541441716822_1155328759207391667_n-1.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    animation: fadeIn 1s ease;
    position: relative;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5); /* Menambahkan efek gelap */
    z-index: -1;
    animation: fadeIn 1.5s ease;
}

/* ===== CARD MENU ===== */
.card {
    background: rgba(255, 255, 255, 0.95);
    padding: 30px 25px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 450px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.card h2 {
    font-weight: 700;
    margin-bottom: 25px;
    font-size: 1.5rem;
    color: #333;
}

/* ===== BUTTON MENU ===== */
.btn-menu {
    display: block;
    width: 100%;
    background: #f7c400; /* Kuning elegan */
    color: #fff;
    border: none;
    padding: 12px 0;
    margin: 10px 0;
    border-radius: 10px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    text-align: center;
}

.btn-menu:hover {
    background: #f7a400; /* Warna kuning lebih gelap */
    transform: translateY(-2px);
}

/* ===== LOGOUT ===== */
.logout {
    margin-top: 15px;
    color: #ef4444;
    cursor: pointer;
    font-weight: 600;
    transition: color 0.3s, transform 0.2s;
}

.logout:hover {
    color: #b91c1c;
    transform: scale(1.05);
}

/* ===== FORM ABSENSI ===== */
.form-box {
    background: rgba(255, 255, 255, 0.95);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 700px;
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    animation: fadeIn 0.6s ease;
}

.form-box h2 {
    margin-bottom: 20px;
    font-weight: 600;
    font-size: 1.3rem;
    color: #333;
}

/* INPUT STYLES */
.form-box label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-box input[type="date"] {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 20px;
    font-size: 1rem;
    pointer-events: none; /* Membuat tanggal tidak bisa diubah */
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th, table td {
    padding: 12px 10px;
    text-align: left;
    border: 1px solid #e2e8f0;
}

table th {
    background: #f7c400; /* Kuning elegan */
    font-weight: 600;
    color: #fff;
}

select {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1rem;
    cursor: pointer;
    transition: border-color 0.3s;
    width: 100%;
}

select:focus {
    border-color: #f7c400; /* Kuning elegan */
    outline: none;
}

/* ===== SUBMIT BUTTON ===== */
.submit-btn {
    display: block;
    width: 100%;
    padding: 12px 0;
    background: #f7c400; /* Kuning elegan */
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.3s, transform 0.2s;
}

.submit-btn:hover {
    background: #f7a400; /* Warna kuning lebih gelap */
    transform: translateY(-2px);
}

/* ===== BACK BUTTON ===== */
.back-btn {
    cursor: pointer;
    background-color: #f7c400; /* Kuning elegan */
    color: #fff;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 15px;
    display: inline-block;
    transition: background-color 0.3s, transform 0.2s;
}

.back-btn:hover {
    background-color: #f7a400; /* Warna kuning lebih gelap */
    transform: translateX(-3px);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    body {
        padding: 20px 10px;
    }
    .card, .form-box {
        width: 100%;
        padding: 20px;
    }
    table th, table td {
        font-size: 0.85rem;
        padding: 8px;
    }
}
</style>
</head>
<body>

<div class="overlay"></div>

<div class="card">
    <h2>Selamat Datang MPK Kelas <?= htmlspecialchars($nama_kelas); ?> 👋</h2>

    <button class="btn-menu" onclick="showForm()">📋 Form Absensi</button>
    <button class="btn-menu" onclick="window.location.href='history_absen.php'">📚 History Absensi</button>
    <div class="logout" onclick="window.location.href='logout.php'">Logout</div>
</div>

<div class="form-box" id="formAbsensi" style="display:none;">
    <div class="back-btn" onclick="hideForm()">⬅ Kembali</div>

    <h2>Form Absensi Kelas <?= htmlspecialchars($nama_kelas); ?></h2>

    <form action="simpan_absen.php" method="POST">
        <label for="tanggal">Pilih Tanggal:</label><br>
        <input type="date" id="tanggal" name="tanggal" required>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            if(mysqli_num_rows($result_siswa) > 0){
                // reset pointer just in case
                mysqli_data_seek($result_siswa, 0);
                while($s = mysqli_fetch_assoc($result_siswa)){
                    $id_s = htmlspecialchars($s['id_siswa']);
                    $nama_s = htmlspecialchars($s['nama_siswa']);
                    echo "<tr>
                            <td>{$no}</td>
                            <td>{$nama_s}</td>
                            <td>
                                <select name=\"kehadiran[{$id_s}]\" required>
                                    <option value=\"\">-- Pilih --</option>
                                    <option value=\"Hadir\">Hadir</option>
                                    <option value=\"Izin\">Izin</option>
                                    <option value=\"Sakit\">Sakit</option>
                                    <option value=\"Alpa\">Alpa</option>
                                </select>
                            </td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='3'>Belum ada data siswa di kelas ini.</td></tr>";
            }
            ?>
            </tbody>
        </table>

        <button class="submit-btn" type="submit">Simpan Absensi</button>
    </form>
</div>

<script>
/// tampilkan form
function showForm(){
    document.getElementById('formAbsensi').style.display = 'block';

    // SEMBUNYIKAN CARD MENU
    document.querySelector('.card').style.display = 'none';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// sembunyikan form
function hideForm(){
    document.getElementById('formAbsensi').style.display = 'none';

    // TAMPILKAN KEMBALI CARD MENU
    document.querySelector('.card').style.display = 'block';
}

// set tanggal hari ini jika input ada
window.addEventListener('DOMContentLoaded', function(){
    var t = document.getElementById('tanggal');
    if(t){
        var today = new Date().toISOString().split('T')[0];
        t.value = today;
    }
});
</script>

</body>
</html>
