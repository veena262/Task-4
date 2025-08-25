<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">


<?php
session_start();
session_unset(); // Clear session variables
session_destroy(); // Destroy session completely

// Optional: Redirect with a message
header("Location: login.php");
exit();
