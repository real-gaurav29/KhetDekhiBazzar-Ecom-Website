<?php
require_once __DIR__ . "/includes/auth_check.php";

$user_id = (int) $_SESSION["user_id"];
$success = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = clean_input($_POST["full_name"] ?? "");
    $phone = clean_input($_POST["phone"] ?? "");

    if ($full_name === "") {
        $errors[] = "Full name is required.";
    }

    if ($phone === "" || strlen($phone) < 7) {
        $errors[] = "Please enter a valid phone number.";
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $full_name, $phone, $user_id);
        mysqli_stmt_execute($stmt);
        $_SESSION["user_name"] = $full_name;
        $success = "Profile updated successfully.";
    }
}

$stmt = mysqli_prepare($conn, "SELECT full_name, email, phone, created_at FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>My Profile</h1>
        <p class="muted">Manage your customer information.</p>

        <?php if ($success): ?><p class="alert success"><?php echo $success; ?></p><?php endif; ?>
        <?php foreach ($errors as $error): ?><p class="alert error"><?php echo $error; ?></p><?php endforeach; ?>

        <form method="post">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user["full_name"]); ?>" required>

            <label>Email</label>
            <input type="email" value="<?php echo htmlspecialchars($user["email"]); ?>" disabled>

            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user["phone"]); ?>" required>

            <button type="submit">Update Profile</button>
        </form>

        <p class="switch-link">Member since <?php echo $user["created_at"]; ?></p>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
