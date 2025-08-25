<?php 
include 'config.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Handle upload (admin & editor only)
if (($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'editor') && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image']) && isset($_POST['title'])) {
    $title = htmlspecialchars(trim($_POST['title']));
    $imageName = null;

    if ($_FILES['image']['name']) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG, and GIF images are allowed.";
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $error = "Image must be less than 2MB.";
        } else {
            $imageName = uniqid('img_') . "." . $ext;
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir,0777,true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                $stmt = $conn->prepare("INSERT INTO posts (user_id, title, image) VALUES (?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $title, $imageName]);
                header("Location: admin_dashboard.php"); // reload to clear form
                exit();
            } else {
                $error = "Error uploading your image. Try again.";
            }
        }
    } else {
        $error = "Please select an image to upload.";
    }
}

// Pagination setup
$postsPerPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $postsPerPage;

$stmt = $conn->prepare("SELECT * FROM posts ORDER BY created_at DESC LIMIT ?, ?");
$stmt->bindValue(1, $start, PDO::PARAM_INT);
$stmt->bindValue(2, $postsPerPage, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

// Total posts for pagination
$totalPosts = $conn->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalPages = ceil($totalPosts / $postsPerPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🌸 Admin Dashboard | My Flower Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .btn-pink { background-color: #ff7eb9; color: white; border: none; }
    .btn-pink:hover { background-color: #ff61a3; color: white; }
    .link-pink { color: #ff61a3; text-decoration: none; }
    .link-pink:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="navbar d-flex justify-content-between align-items-center p-3 border-bottom">
    <h3 class="m-0">🌸 Admin Dashboard</h3>
    <div>
      <span class="me-3">Role: <?= $_SESSION['role'] ?></span>
      <a href="logout.php">🚪 Logout</a>
    </div>
  </div>

  <div class="container my-4">
    <!-- Upload form (admin & editor only) -->
    <?php if($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'editor'): ?>
      <div class="card mb-4">
        <h4 class="text-center mb-3">Upload New Flower Arrangement</h4>
        <?php if($error): ?>
          <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Arrangement Name</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Pink Roses Bouquet" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Flower Photo</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
          </div>
          <button type="submit" class="btn btn-pink w-100">Upload</button>
        </form>
      </div>
    <?php endif; ?>

    <!-- Posts list -->
    <h4 class="text-center mb-3">All Posts</h4>
    <?php if (empty($posts)): ?>
      <p class="text-center">No flower images yet. Start by posting one! 🌸</p>
    <?php else: ?>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
        <?php foreach ($posts as $post): ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <?php if (!empty($post['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($post['image']) ?>" class="card-img-top img-thumbnail" style="height:200px; object-fit:cover;" alt="Flower Arrangement">
              <?php endif; ?>
              <div class="card-body p-2">
                <h6 class="card-title mb-1"><?= htmlspecialchars($post['title']) ?></h6>
                <small class="text-muted"><?= htmlspecialchars($post['created_at']) ?></small>
              </div>
              <div class="card-footer p-2 text-center">
                <?php if($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'editor'): ?>
                  <a href="edit_post.php?id=<?= $post['id'] ?>" class="link-pink me-2">✏️</a>
                <?php endif; ?>

                <?php if($_SESSION['role'] === 'admin'): ?>
                  <a href="delete_post.php?id=<?= $post['id'] ?>" class="link-pink" onclick="return confirm('Are you sure?')">🗑️</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <nav>
        <ul class="pagination justify-content-center mt-4">
          <?php for ($i=1; $i<=$totalPages; $i++): ?>
            <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
              <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</body>
</html>
