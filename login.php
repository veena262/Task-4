<?php  
include 'config.php';
session_start();

// Initialize error variable
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } elseif ($user['role'] === 'editor') {
                    header("Location: editor_dashboard.php");
                } elseif ($user['role'] === 'user') {
                    header("Location: user_dashboard.php");
                } else {
                    $error = "Invalid role assigned.";
                }
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } catch (PDOException $e) {
            $error = "Something went wrong. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | My Flower Shop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root {
    --soft-pink: #f8cdd2;
    --medium-pink: #f497a0;
    --dark-pink: #e67284;
}

body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

.btn-pink {
    background-color: var(--medium-pink);
    border: none;
    color: white;
    border-radius: 25px;
    font-weight: 500;
}
.btn-pink:hover { background-color: var(--dark-pink); }

.link-pink {
    color: var(--medium-pink);
    text-decoration: none;
}
.link-pink:hover { color: var(--dark-pink); text-decoration: underline; }

.card {
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    padding: 2rem;
}

/* Left image column */
.bg-image {
    background: url('images/bg10.jpg') no-repeat center center;
    background-size: cover;
    height: 100vh;
}

/* Right image column with blur */
.login-right {
    position: relative;
    background: url('images/bg11.jpg') no-repeat center center;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.login-right::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: inherit;
    filter: blur(6px);
    transform: scale(1.05);
    z-index: 0;
}

/* Card stays on top */
.login-right .card {
    position: relative;
    z-index: 1;
}

/* Pink login heading */
.login-title {
    color: var(--medium-pink);
    font-family: 'Segoe UI', sans-serif;
}
</style>
</head>
<body>

<div class="container-fluid">
  <div class="row" style="min-height: 100vh;">

    <!-- Left Image -->
    <div class="col-md-6 d-none d-md-block p-0">
      <div class="bg-image"></div>
    </div>

    <!-- Right Blurred Image Column -->
    <div class="col-md-6 login-right">
      <div class="card shadow" style="max-width: 400px; width: 100%;">
        <h2 class="text-center mb-3 login-title">Login</h2>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
          </div>
          <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
          </div>
          <button type="submit" class="btn btn-pink w-100">Login</button>
        </form>

        <p class="mt-3 text-center">
          Don't have an account? <a href="register.php" class="link-pink">Register</a>
        </p>
      </div>
    </div>

  </div>
</div>

</body>
</html>
