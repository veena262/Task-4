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
    die("❌ You do not have permission to edit this post.");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $imageName = $post['image'];

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (!in_array($ext, $allowed)) {
            $error = "Allowed image types: JPG, JPEG, PNG, GIF.";
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $error = "Image must be less than 2MB.";
        } else {
            // Delete old image if exists
            if (!empty($post['image']) && file_exists("uploads/{$post['image']}")) {
                unlink("uploads/{$post['image']}");
            }
            // Save new image
            $imageName = uniqid('img_').".".$ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$imageName);
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE posts SET title=?, image=? WHERE id=?");
        $stmt->execute([$title, $imageName, $id]);
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: url('images/floral-edit.jpg') no-repeat center center fixed;
    background-size: cover;
}
.card {
    background: rgba(255,255,255,0.95);
}
</style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow p-4" style="max-width: 500px; width: 100%;">
    <h3 class="mb-3 text-center text-primary">Edit Post</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label>Current Image</label><br>
        <?php if (!empty($post['image'])): ?>
          <img src="uploads/<?= htmlspecialchars($post['image']) ?>" class="img-fluid mb-2" style="max-height:200px;">
        <?php else: ?>
          <p class="text-muted">No image uploaded.</p>
        <?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Change Image (optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <button class="btn btn-primary w-100">Update</button>
    </form>
    <p class="mt-3 text-center"><a href="dashboard.php">Back to Dashboard</a></p>
  </div>
</div>
</body>
</html>
