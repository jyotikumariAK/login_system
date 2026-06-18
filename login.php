<?php
include "config.php";

$error = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($email == "" || $password == "") {
        $error = "Email and password are required.";
    } else {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Login System</title>

    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

    <div class="auth-container">

        <div class="auth-card">

            <h1>Login</h1>
            <p class="subtitle">Welcome back, please login</p>

            <?php if ($error != "") { ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                    >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                    >
                </div>

                <button type="submit" name="login" class="submit-btn">
                    Login
                </button>

            </form>

            <p class="bottom-text">
                Do not have an account?
                <a href="register.php">Register here</a>
            </p>

        </div>

    </div>

</body>
</html>