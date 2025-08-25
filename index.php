<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">


<?php 
include 'config.php';

$redirect = 'login.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['role'] === 'admin') {
            $redirect = 'admin_dashboard.php';
        } else {
            $redirect = 'dashboard.php';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Flower Shop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: 'Quicksand', sans-serif;
    background: url('images/bg5.jpeg') no-repeat center center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}
.overlay {
    background: rgba(0,0,0,0.4);
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
}
.content {
    position: relative;
    z-index: 2;
}
h1 {
    font-family: 'Pacifico', cursive;
    font-size: 3rem;
    margin-bottom: 15px;
}
p {
    font-size: 1.3rem;
    margin-bottom: 25px;
}
.btn-custom {
    background: #e91e63;
    color: white;
    padding: 12px 30px;
    border-radius: 30px;
    font-size: 18px;
    font-weight: bold;
    transition: 0.3s;
    text-decoration: none;
}
.btn-custom:hover {
    background: #c2185b;
}
</style>
</head>
<body>
<div class="overlay"></div>
<div class="content">
    <h1>CRAFTED WITH LOVE</h1>
    <p>Check our new collection</p>
    <a href="<?php echo $redirect; ?>" class="btn-custom">Shop Now</a>
</div>
</body>
</html>
