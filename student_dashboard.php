<?php
session_start();
require_once 'db.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user details including academic year
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get announcements
$stmt = $pdo->prepare("SELECT * FROM announcements ORDER BY date_posted DESC");
$stmt->execute();
$announcements = $stmt->fetchAll();

// Get WhatsApp group link for user's academic year
$stmt = $pdo->prepare("SELECT whatsapp_group_link FROM wgroups WHERE academic_year = ?");
$stmt->execute([$user['academic_year']]);
$group = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - MSANIT Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">MSANIT Student Portal</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($user['full_name']); ?></span>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <h2>Announcements</h2>
                <?php if (empty($announcements)): ?>
                    <p>No announcements available.</p>
                <?php else: ?>
                    <?php foreach ($announcements as $announcement): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($announcement['title']); ?></h5>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
                                <small class="text-muted">Posted on <?php echo date('d M Y', strtotime($announcement['date_posted'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <h3>WhatsApp Group</h3>
                <?php if ($group): ?>
                    <p>Join your <?php echo htmlspecialchars($user['academic_year']); ?> WhatsApp group:</p>
                    <a href="<?php echo htmlspecialchars($group['whatsapp_group_link']); ?>" class="btn btn-success" target="_blank">Join Group</a>
                <?php else: ?>
                    <p>No WhatsApp group available for your academic year.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
