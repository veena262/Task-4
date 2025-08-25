<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">


<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Fetch logged-in user's role
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userRole = $stmt->fetchColumn();

// Only allow admin/editor to create posts
if ($userRole !== 'admin' && $userRole !== 'editor') {
    die("❌ You do not have permission to create posts.");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));

    // --- Validate title ---
    if (strlen($title) < 3 || strlen($title) > 100) {
        $error = "Title must be between 3 and 100 characters.";
    } elseif (!preg_match("/^[a-zA-Z0-9\s\-\_.,!?]+$/", $title)) {
        $error = "Title contains invalid characters.";
    } else {
        $imageName = null;

        if (!empty($_FILES['image']['name'])) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($ext, $allowed)) {
                $error = "Only JPG, JPEG, PNG, and GIF formats are allowed.";
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $error = "Image size must be less than 2MB.";
            } else {
                $imageName = uniqid("img_") . "." . $ext;
                $target_file = $target_dir . $imageName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $error = "Failed to upload image. Try again.";
                }
            }
        }

        // --- Insert post if no errors ---
        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO posts (user_id, title, image) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $title, $imageName]);

            header("Location: dashboard.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Upload Flower Arrangement</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
<div class="container">
  <h2>Upload Flower Arrangement</h2>

  <?php if(!empty($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Arrangement Name:</label>
    <input name="title" placeholder="e.g., Pink Peony Bunch" required>
    <label>Flower Photo:</label>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit">Upload</button>
  </form>
  
  <p><a href="dashboard.php">Back to Arrangements</a></p>
</div>
</body>
</html>
