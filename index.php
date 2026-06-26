<?php
require_once __DIR__ . "/includes/auth.php";

$search = trim($_GET["search"] ?? "");
$category = (int) ($_GET["category"] ?? 0);

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

$query = "SELECT products.*, categories.name AS category_name
          FROM products
          LEFT JOIN categories ON products.category_id = categories.id
          WHERE products.status = 'Available' AND products.stock_quantity > 0";

if ($search !== "") {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $query .= " AND products.name LIKE '%$safe_search%'";
}

if ($category > 0) {
    $query .= " AND products.category_id = $category";
}

$query .= " ORDER BY products.id DESC";
$products = mysqli_query($conn, $query);
$cart_success = $_SESSION["cart_success"] ?? "";
$cart_error = $_SESSION["cart_error"] ?? "";
unset($_SESSION["cart_success"], $_SESSION["cart_error"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>KhetDekhiBazaar</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="assets/auth.css">
</head>
<body>

<?php include __DIR__ . "/includes/navbar.php"; ?>

<?php if ($cart_success): ?><p class="floating-message success"><?php echo htmlspecialchars($cart_success); ?> <a href="cart.php">View Cart</a></p><?php endif; ?>
<?php if ($cart_error): ?><p class="floating-message error"><?php echo htmlspecialchars($cart_error); ?></p><?php endif; ?>

<section class="hero">
<div class="hero-content">
<h1>Fresh From Farm To Your Home</h1>
<p>Shop clean, local fruits and vegetables with a simple ordering experience.</p>
<button onclick="scrollToProducts()">Shop Now</button>
</div>
</section>

<section class="controls">
<form class="store-filters" method="get">
<input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
<select name="category">
<option value="0">All Categories</option>
<?php while ($cat = mysqli_fetch_assoc($categories)): ?>
<option value="<?php echo $cat["id"]; ?>" <?php echo $category === (int) $cat["id"] ? "selected" : ""; ?>>
<?php echo htmlspecialchars($cat["name"]); ?>
</option>
<?php endwhile; ?>
</select>
<button type="submit">Search</button>
</form>
</section>

<section class="products" id="products">
<?php if (mysqli_num_rows($products) === 0): ?>
<div class="empty-state">
<h2>No products found</h2>
<p>Try another search or category.</p>
</div>
<?php endif; ?>

<?php while ($product = mysqli_fetch_assoc($products)): ?>
<div class="card">
<a href="product-details.php?id=<?php echo $product["id"]; ?>">
<img src="<?php echo htmlspecialchars($product["image"] ?: "images/apple.jpg"); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
</a>
<h3><?php echo htmlspecialchars($product["name"]); ?></h3>
<p><?php echo htmlspecialchars($product["description"]); ?></p>
<p class="stock-text"><?php echo htmlspecialchars($product["category_name"]); ?> | Stock: <?php echo $product["stock_quantity"]; ?> <?php echo htmlspecialchars($product["unit_type"]); ?></p>
<h4>Rs. <?php echo number_format($product["price"], 2); ?>/<?php echo htmlspecialchars($product["unit_type"]); ?></h4>
<form method="post" action="cart-add.php" class="add-cart-form">
<input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
<input type="hidden" name="return_url" value="index.php#products">
<input type="number" name="quantity" value="1" min="1" max="<?php echo $product["stock_quantity"]; ?>">
<button type="submit">Add To Cart</button>
</form>
</div>
<?php endwhile; ?>
</section>

<section class="features" id="about">
<div class="feature-box"><h3>Fresh Sourcing</h3><p>Direct from farms.</p></div>
<div class="feature-box"><h3>Quality Produce</h3><p>Clean and reliable.</p></div>
<div class="feature-box"><h3>Simple Ordering</h3><p>Cash on delivery, easy order placement.</p></div>
</section>

<footer>
<p>&copy; 2026 KhetDekhiBazaar</p>
</footer>

<script src="script.js"></script>
<script src="assets/auth.js"></script>
</body>
</html>
