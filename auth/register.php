<?php
require_once __DIR__ . "/../includes/auth.php";
redirect_logged_in_user();

$errors = [];
$success = "";
$full_name = "";
$email = "";
$phone = "";
$role = "consumer";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = clean_input($_POST["full_name"] ?? "");
    $email = clean_input($_POST["email"] ?? "");
    $phone = clean_input($_POST["phone"] ?? "");
    $role = clean_input($_POST["role"] ?? "consumer");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($full_name === "") {
        $errors[] = "Full name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($phone === "" || strlen($phone) < 7) {
        $errors[] = "Please enter a valid phone number.";
    }

    if (!in_array($role, ["consumer", "seller"], true)) {
        $errors[] = "Please choose a valid account role.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $existing_user = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($existing_user) > 0) {
            $errors[] = "An account with this email already exists.";
        } else {
            // Store only the secure hash, never the plain password.
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $phone, $hashed_password, $role);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registration successful. You can now login.";
                $full_name = "";
                $email = "";
                $phone = "";
                $role = "consumer";
            } else {
                $errors[] = "Registration failed. Please try again.";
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
    <title>Register - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="../assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/../includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>Create Account</h1>
        <p class="muted">Join KhetDekhiBazaar and shop fresh produce easily.</p>

        <?php if ($success): ?><p class="alert success" data-toast><?php echo $success; ?></p><?php endif; ?>
        <?php foreach ($errors as $error): ?><p class="alert error" data-toast><?php echo $error; ?></p><?php endforeach; ?>

        <form method="post" onsubmit="return validateRegisterForm()">
            <label>Full Name</label>
            <input type="text" name="full_name" id="full_name" value="<?php echo $full_name; ?>" required>

            <label>Email</label>
            <input type="email" name="email" id="email" value="<?php echo $email; ?>" required>

            <label>Phone Number</label>
            <input type="text" name="phone" id="phone" value="<?php echo $phone; ?>" required>

            <label>Account Role</label>
            <select name="role" id="role" required>
                <option value="consumer" <?php echo $role === "consumer" ? "selected" : ""; ?>>Consumer</option>
                <option value="seller" <?php echo $role === "seller" ? "selected" : ""; ?>>Seller</option>
            </select>

            <label>Password</label>
            <input type="password" name="password" id="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required>

            <p class="client-error" id="registerError"></p>
            <button type="submit">Register</button>
        </form>

        <p class="switch-link">Already have an account? <a href="login.php">Login</a></p>
    </section>
</main>
<script src="../assets/auth.js"></script>
</body>
</html>
