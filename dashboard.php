<?php
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION["user_name"];
$user_email = $_SESSION["user_email"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Login System</title>

    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

    <div class="dashboard-container">

        <div class="dashboard-card">

            <h1>Welcome, <?php echo $user_name; ?> 👋</h1>

            <p class="dashboard-text">
                You are successfully logged in.
            </p>

            <div class="user-info">
                <p><strong>Name:</strong> <?php echo $user_name; ?></p>
                <p><strong>Email:</strong> <?php echo $user_email; ?></p>
            </div>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </div>

</body>
</html>