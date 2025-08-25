<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">


<?php 
include 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// Fetch all posts from editors
$stmt = $conn->prepare("SELECT p.*, u.username FROM posts p 
                        JOIN users u ON p.user_id = u.id 
                        ORDER BY p.created_at DESC");
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | Flower Shop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root {
    --soft-pink: #f8cdd2;
    --medium-pink: #f497a0;
    --dark-pink: #e67284;
}
body {
    background: url('images/flowers-dashboard.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', sans-serif;
}
.navbar {
    background-color: var(--medium-pink);
}
.navbar-brand, .nav-link, .navbar-text {
    color: white !important;
    font-weight: 500;
}
.btn-pink {
    background-color: var(--medium-pink);
    border: none;
    color: white;
    border-radius: 20px;
    padding: 8px 20px;
    font-weight: 500;
}
.btn-pink:hover {
    background-color: var(--dark-pink);
}
.card {
    border-radius: 15px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
}
.card-title {
    color: var(--dark-pink);
    font-weight: 600;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🌸 User Dashboard</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">

  <h4 class="mb-3 text-dark">All Posts</h4>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
    <?php if ($posts): ?>
      <?php foreach ($posts as $post): ?>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <?php if (!empty($post['image'])): ?>
              <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="card-img-top img-thumbnail" style="height:200px; object-fit:cover;" alt="Post Image">
            <?php endif; ?>
            <div class="card-body p-2">
              <h6 class="card-title mb-1"><?php echo htmlspecialchars($post['title']); ?></h6>
              <small class="text-muted">Posted by <?php echo htmlspecialchars($post['username']); ?> on <?php echo htmlspecialchars($post['created_at']); ?></small>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No posts yet.</p>
    <?php endif; ?>
</div>

</div>

</body>
</html>
