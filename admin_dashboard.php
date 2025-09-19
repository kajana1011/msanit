<?php
session_start();
require_once 'db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle announcement create, edit, delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        if ($title && $content) {
            $stmt = $pdo->prepare("INSERT INTO announcements (title, content, posted_by) VALUES (?, ?, ?)");
            $stmt->execute([$title, $content, $user_id]);
        }
    } elseif (isset($_POST['edit'])) {
        $id = intval($_POST['id']);
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        if ($id && $title && $content) {
            $stmt = $pdo->prepare("UPDATE announcements SET title = ?, content = ? WHERE id = ?");
            $stmt->execute([$title, $content, $id]);
        }
    } elseif (isset($_POST['delete'])) {
        $id = intval($_POST['id']);
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
            $stmt->execute([$id]);
        }
    }
    header("Location: admin_dashboard.php");
    exit();
}

// Fetch announcements
$stmt = $pdo->query("SELECT a.*, u.full_name AS admin_name FROM announcements a JOIN users u ON a.posted_by = u.id ORDER BY a.date_posted DESC");
$announcements = $stmt->fetchAll();

// Fetch registered students
$stmt = $pdo->query("SELECT id, full_name, registration_number, course, academic_year, phone_number FROM users WHERE role = 'student' ORDER BY full_name ASC");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - MSANIT Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">MSANIT Student Portal</a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Manage Announcements</h2>
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" required />
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" id="content" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" name="create" class="btn btn-success">Create Announcement</button>
    </form>

    <h3>Existing Announcements</h3>
    <?php if (empty($announcements)): ?>
        <p>No announcements found.</p>
    <?php else: ?>
        <div class="list-group mb-4">
            <?php foreach ($announcements as $announcement): ?>
                <div class="list-group-item">
                    <form method="POST" class="mb-2">
                        <input type="hidden" name="id" value="<?php echo $announcement['id']; ?>" />
                        <div class="mb-2">
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($announcement['title']); ?>" required />
                        </div>
                        <div class="mb-2">
                            <textarea name="content" class="form-control" rows="2" required><?php echo htmlspecialchars($announcement['content']); ?></textarea>
                        </div>
                        <small class="text-muted">Posted by <?php echo htmlspecialchars($announcement['admin_name']); ?> on <?php echo date('d M Y', strtotime($announcement['date_posted'])); ?></small>
                        <div class="mt-2">
                            <button type="submit" name="edit" class="btn btn-primary btn-sm me-2">Save</button>
                            <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this announcement?');">Delete</button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2>Registered Students</h2>
    <?php if (empty($students)): ?>
        <p>No students registered yet.</p>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Registration Number</th>
                    <th>Course</th>
                    <th>Academic Year</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['registration_number']); ?></td>
                        <td><?php echo htmlspecialchars($student['course']); ?></td>
                        <td><?php echo htmlspecialchars($student['academic_year']); ?></td>
                        <td><?php echo htmlspecialchars($student['phone_number']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
