<?php
require_once __DIR__ . "/includes/config.php";

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    $valid_password = false;

    if ($admin) {
        $valid_password = password_verify($password, $admin["password"]);

        // The sample database uses SHA-256 so beginners can import it directly.
        // Newer projects can store password_hash() values in the same column.
        if (!$valid_password) {
            $valid_password = hash_equals($admin["password"], hash("sha256", $password));
        }
    }

    if ($admin && $valid_password) {
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];
        header("Location: index.php");
        exit;
    }

    $error = "Invalid username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body class="login-page">
    <form class="login-box" method="post">
        <h1>Admin Login</h1>
        <?php if ($error): ?><p class="alert error"><?php echo $error; ?></p><?php endif; ?>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
        <p class="hint">Default: admin / admin123</p>
    </form>
</body>
</html>
