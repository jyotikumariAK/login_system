<?php
include "config.php";

$error = "";
$success = "";

if (isset($_POST["register"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    if ($name == "" || $email == "" || $password == "" || $confirm_password == "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password != $confirm_password) {
        $error = "Password and confirm password do not match.";
    } else {
        $check_sql = "SELECT * FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $insert_stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($insert_stmt, "sss", $name, $email, $hashed_password);

            if (mysqli_stmt_execute($insert_stmt)) {
                $success = "Registration successful. You can now login.";

                $name = "";
                $email = "";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Login System</title>

    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

    <div class="auth-container">

        <div class="auth-card">

            <h1>Create Account</h1>
            <p class="subtitle">Register to access your dashboard</p>

            <?php if ($error != "") { ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php } ?>

            <?php if ($success != "") { ?>
                <p class="success-message"><?php echo $success; ?></p>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your name"
                        value="<?php echo isset($name) ? $name : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?php echo isset($email) ? $email : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter password"
                    >
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm password"
                    >
                </div>

                <button type="submit" name="register" class="submit-btn">
                    Register
                </button>

            </form>

            <p class="bottom-text">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </div>

    </div>

</body>
</html>