<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="edmin.css">
</head>
<body>
<form action="login_cek.php" method="POST">
    <div class="login-card">
      <h2>Login Admin</h2>
      <div class="input-group">
        <label>Username</label>
        <input type="text" name="username" required placeholder="Masukkan username"/>
      </div>
      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" required placeholder="Masukkan password"/>
      </div>
      <button type="submit" class="btn-login">Masuk</button>
      <div class="footer-text">© SMK 1 SUKAWATI</div>
    </div>
</form>
</body>
</html>
