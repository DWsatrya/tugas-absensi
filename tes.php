<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Role - Login</title>
  <link rel="stylesheet" href="tes.css">
</head>
<body>
  <div class="container">
    <!-- Halaman pilih role -->
    <div id="role-page">
      <h2>Pilih Role</h2>
      <div class="role-options">
        <div class="role-card" onclick="showLogin('mpk')">
          <img src="https://cdn-icons-png.flaticon.com/512/201/201818.png" alt="MPK">
          MPK
        </div>
        <div class="role-card" onclick="showLogin('guru')">
          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Guru">
          Guru
        </div>
        <div class="role-card" onclick="showLogin('ortu')">
          <img src="https://cdn-icons-png.flaticon.com/512/921/921347.png" alt="Ortu">
          Orang Tua
        </div>
      </div>
    </div>

<!-- Login MPK -->
<div id="login-mpk" class="login-box">
  <form action="proses_login.php" method="post">
    <img src="https://img.freepik.com/free-vector/young-student-boy_24877-76416.jpg" alt="MPK">
    <h2>Login MPK</h2>
    <input type="text" placeholder="Username" name="username" required>
    <br><br>
    <input type="password" placeholder="Password" name="password" required>
    <br><br>
    <button type="submit">Login MPK</button>
    <button type="button" class="back-btn" onclick="goBack()">Kembali</button>
  </form>
</div>

<!-- Login Guru -->
<div id="login-guru" class="login-box">
  <form action="proses_login2.php" method="post">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Guru">
    <h2>Login Guru</h2>
    <input type="text" placeholder="Username" name="username" required>
    <br><br>
    <input type="password" placeholder="Password" name="password" required>
    <br><br>
    <button type="submit">Login Guru</button>
    <button type="button" class="back-btn" onclick="goBack()">Kembali</button>
  </form>
</div>

<!-- Login Orang Tua -->
<div id="login-ortu" class="login-box">
  <form action="proses_login2.php" method="post">
    <img src="https://static.vecteezy.com/system/resources/previews/060/399/951/non_2x/thoughtful-elderly-man-in-flat-design-style-showcasing-contemplation-in-art-vector.jpg" alt="Ortu">
    <h2>Login Orang Tua</h2>
    <input type="text" placeholder="Username" name="username" required>
    <br><br>
    <input type="password" placeholder="Password" name="password" required>
    <br>
    <button type="submit">Login Ortu</button>
    <button type="button" class="back-btn" onclick="goBack()">Kembali</button>
  </form>
</div>

<script>
function showLogin(role) {
  document.getElementById("role-page").style.display = "none";
  document.getElementById("login-mpk").style.display = "none";
  document.getElementById("login-guru").style.display = "none";
  document.getElementById("login-ortu").style.display = "none";
  document.getElementById("login-" + role).style.display = "flex";
}
function goBack() {
  document.getElementById("role-page").style.display = "block";
  document.getElementById("login-mpk").style.display = "none";
  document.getElementById("login-guru").style.display = "none";
  document.getElementById("login-ortu").style.display = "none";
}
</script>
</body>
</html>
