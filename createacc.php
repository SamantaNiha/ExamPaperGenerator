<?php
session_start();

try {
    // Connect to database - update username and password accordingly
    $pdo = new PDO("mysql:host=localhost;dbname=examgen", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Collect and sanitize form inputs
    $staff_id = trim($_POST['staff_id'] ?? '');
    $name = trim($_POST['first_name'] ?? ''); // Use only first name
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['staff_email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'lecturer';

    // Basic validation
    if (!$staff_id || strlen($staff_id) !== 5) {
        die("Staff ID must be exactly 5 characters.");
    }
    if (!$name) {
        die("First Name is required.");
    }
    if (!$address) {
        die("Address is required.");
    }
    if (!$password) {
        die("Password is required.");
    }
    if (!in_array($role, ['lecturer', 'admin'])) {
        die("Invalid role selected.");
    }

    // Check uniqueness of staff_id & email (if given)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM staff_accounts WHERE staff_id = ? OR (email = ? AND ? != '')");
    $stmt->execute([$staff_id, $email, $email]);
    if ($stmt->fetchColumn() > 0) {
        die("Staff ID or Email already exists.");
    }

    // Hash password with md5 to remain compatible with login.php
    $password_hash = md5($password);

    // Insert the new staff account
    $stmt = $pdo->prepare("INSERT INTO staff_accounts (staff_id, name, address, email, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$staff_id, $name, $address, $email, $password_hash, $role]);

    // Log in the user automatically after registration
    $_SESSION['staff_id'] = $staff_id;
    $_SESSION['staff_name'] = $name;
    $_SESSION['staff_role'] = $role;
    $_SESSION['logged_in'] = true;
    header("Location: mainpage.html");
    exit();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
