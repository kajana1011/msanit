<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration_number = trim($_POST['registration_number']);
    $password = $_POST['password'];

    if (empty($registration_number) || empty($password)) {
        $_SESSION['error'] = "Both fields are required.";
        header("Location: login.html");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE registration_number = ?");
    $stmt->execute([$registration_number]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: student_dashboard.php");
        }
        exit();
    } else {
        $_SESSION['error'] = "Invalid registration number or password.";
        header("Location: login.html");
        exit();
    }
} else {
    header("Location: login.html");
    exit();
}
?>
