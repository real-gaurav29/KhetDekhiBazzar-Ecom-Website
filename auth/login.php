<?php
require_once __DIR__ . "/../includes/auth.php";
redirect_logged_in_user();

$error = "";
$success = isset($_GET["logged_out"]) ? "Logged out successfully." : "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = clean_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Please enter your email and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password, role FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["full_name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["user_role"] = $user["role"];
            $dashboard = $user["role"] === "seller" ? "seller-dashboard.php" : "user-dashboard.php";
            header("Location: ../" . $dashboard);
            exit;
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="../assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/../includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>Welcome Back</h1>
        <p class="muted">Login to manage your orders and profile.</p>

        <?php if ($success): ?><p class="alert success" data-toast><?php echo $success; ?></p><?php endif; ?>
        <?php if ($error): ?><p class="alert error" data-toast><?php echo $error; ?></p><?php endif; ?>

        <form method="post" onsubmit="return validateLoginForm()">
            <label>Email</label>
            <input type="email" name="email" id="email" value="<?php echo $email; ?>" required>

            <label>Password</label>
            <input type="password" name="password" id="password" required>

            <p class="client-error" id="loginError"></p>
            <button type="submit">Login</button>
        </form>

        <p class="switch-link">New customer? <a href="register.php">Create an account</a></p>
    </section>
</main>
<script src="../assets/auth.js"></script>
</body>
</html>
