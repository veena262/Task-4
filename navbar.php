<?php 
include 'config.php';

$dashboardLink = "dashboard.php"; // default
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user && $user['role'] === 'admin') {
        $dashboardLink = "admin_dashboard.php";
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm"> 
  <div class="container">
    <a class="navbar-brand" href="index.php" style="font-family: 'Pacifico', cursive;">My Flower Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo $dashboardLink; ?>">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
