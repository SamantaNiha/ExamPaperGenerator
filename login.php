<?php
session_start();
require 'db_connect.php';

if (isset($_POST['staff_id']) && isset($_POST['password'])) {
  $staff_id = $_POST['staff_id'];
  $password = $_POST['password'];
  // For now, using simple password check (in production, use password_hash/password_verify)
  $stmt = $pdo->prepare("SELECT id, name, role FROM staff_accounts WHERE staff_id = ? AND password_hash = ?");
  $stmt->execute([$staff_id, md5($password)]); // Using MD5 for simplicity, use password_hash in production
  $staff = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($staff) {
    $_SESSION['staff_id'] = $staff_id;
    $_SESSION['staff_name'] = $staff['name'];
    $_SESSION['staff_role'] = $staff['role'];
    $_SESSION['logged_in'] = true;
    header('Location: mainpage.html');
    exit();
  } else {
    $error = "Invalid Staff ID or Password";
  }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $error = "Please enter Staff ID and Password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Error - UCSI</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Login Failed</h1>
    <p style="color: red;"><?= htmlspecialchars($error ?? 'Login failed') ?></p>
    <a href="account.html" class="back-btn">← Back to Login</a>
  </div>
  <div class="footer">
    <p>&copy; 2025 UCSI PaperLab</p>
  </div>
</body>
</html>