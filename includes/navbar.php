<?php
require_once __DIR__ . "/auth.php";
$base_path = basename(dirname($_SERVER["SCRIPT_NAME"])) === "auth" ? "../" : "";
?>
<nav class="site-navbar">
    <a class="site-logo" href="<?php echo $base_path; ?>index.php">KhetDekhiBazaar</a>
    <button class="menu-toggle" type="button" onclick="toggleMenu()">Menu</button>
    <ul class="site-links" id="siteMenu">
        <li><a href="<?php echo $base_path; ?>index.php">Home</a></li>
        <li><a href="<?php echo $base_path; ?>index.php#products">Products</a></li>
        <?php if (!is_user_logged_in()): ?>
            <li><a href="<?php echo $base_path; ?>about.html">About</a></li>
        <?php endif; ?>
        <?php if (is_user_logged_in()): ?>
            <?php if (is_seller()): ?>
                <li><a href="<?php echo $base_path; ?>seller-dashboard.php">Seller Dashboard</a></li>
                <li><a href="<?php echo $base_path; ?>seller-products.php">My Products</a></li>
            <?php else: ?>
                <li><a href="<?php echo $base_path; ?>user-dashboard.php">Dashboard</a></li>
                <li><a href="<?php echo $base_path; ?>my-orders.php">My Orders</a></li>
            <?php endif; ?>
            <li><a href="<?php echo $base_path; ?>profile.php"><?php echo htmlspecialchars($_SESSION["user_name"]); ?></a></li>
            <li><a href="<?php echo $base_path; ?>auth/logout.php" data-logout-link>Logout</a></li>
        <?php else: ?>
            <li><a href="<?php echo $base_path; ?>auth/login.php">Login</a></li>
            <li><a href="<?php echo $base_path; ?>auth/register.php">Register</a></li>
        <?php endif; ?>
        <li><a href="<?php echo $base_path; ?>cart.php">Cart (<?php echo cart_count(); ?>)</a></li>
        <?php if (isset($_SESSION["admin_id"])): ?>
            <li><a class="admin-nav-link" href="<?php echo $base_path; ?>admin/index.php">Admin</a></li>
        <?php endif; ?>
    </ul>
</nav>
