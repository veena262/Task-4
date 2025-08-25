<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">


<?php 
include 'config.php';
session_start(); // ✅ Required for sessions

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'editor') {
    header("Location: login.php");
    exit();
}

$error = '';
// Handle image upload if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image']) && isset($_POST['title'])) {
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
                header("Location: editor_dashboard.php"); // reload
                exit();
            } else {
                $error = "Error uploading your image. Try again.";
            }
        }
    } else {
        $error = "Please select an image to upload.";
    }
}

// Fetch all posts for current editor
$stmt = $conn->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Editor Dashboard | Flower Shop</title>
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
    <a class="navbar-brand" href="#">🌸 Editor Dashboard</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">

  <!-- Upload Form -->
  <div class="card p-4 mb-4">
    <h4 class="mb-3">Upload New Post</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <input type="text" name="title" class="form-control" placeholder="Post Title" required>
      </div>
      <div class="mb-3">
        <input type="file" name="image" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-pink">Upload</button>
    </form>
  </div>

  <!-- Posts List -->
  <h4 class="mb-3 text-dark">Your Posts</h4>
  <div class="row">
    <?php if ($posts): ?>
      <?php foreach ($posts as $post): ?>
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="card-img-top" alt="Post Image">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
              <p class="card-text"><small class="text-muted">Posted on <?php echo htmlspecialchars($post['created_at']); ?></small></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No posts yet. Start by uploading one above!</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
