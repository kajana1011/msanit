<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $registration_number = trim($_POST['registration_number']);
    $course = trim($_POST['course']);
    $academic_year = trim($_POST['academic_year']);
    $phone_number = trim($_POST['phone_number']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($full_name) || empty($registration_number) || empty($course) || empty($academic_year) || empty($phone_number) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: register.html");
        exit();
    }

    // Check if registration number already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE registration_number = ?");
    $stmt->execute([$registration_number]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Registration number already registered.";
        header("Location: register.html");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (full_name, registration_number, course, academic_year, phone_number, password, role) VALUES (?, ?, ?, ?, ?, ?, 'student')");
    $result = $stmt->execute([$full_name, $registration_number, $course, $academic_year, $phone_number, $hashed_password]);

    if ($result) {
        $_SESSION['success'] = "Registration successful. Please login.";
        header("Location: login.html");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: register.html");
        exit();
    }
} else {
    header("Location: register.html");
    exit();
}
?>
