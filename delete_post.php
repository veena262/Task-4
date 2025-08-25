<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">


<?php 
include 'config.php';
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Validate and sanitize ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("❌ Invalid request.");
}

// Fetch logged-in user's role
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userRole = $stmt->fetchColumn();

// Fetch the post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("❌ Post not found.");
}

// Authorization check: post owner OR admin
if ($post['user_id'] != $_SESSION['user_id'] && $userRole !== 'admin') {
    die("❌ You do not have permission to delete this post.");
}

// Delete image if exists
if (!empty($post['image']) && file_exists("uploads/" . $post['image'])) {
    unlink("uploads/" . $post['image']);
}

// Delete post
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit();
?>
