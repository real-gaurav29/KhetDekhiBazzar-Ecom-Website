<?php
$page_title = "Products";
require_once __DIR__ . "/includes/config.php";
require_login();

if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: products.php");
    exit;
}

$category_filter = (int) ($_GET["category"] ?? 0);
$search = trim($_GET["search"] ?? "");
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

$query = "SELECT products.*, categories.name AS category_name FROM products LEFT JOIN categories ON products.category_id = categories.id WHERE 1";

if ($search !== "") {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $query .= " AND products.name LIKE '%$safe_search%'";
}

if ($category_filter > 0) {
    $query .= " AND products.category_id = $category_filter";
}

$query .= " ORDER BY products.id DESC";
$products = mysqli_query($conn, $query);

require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/sidebar.php";
?>
<div class="page-head">
    <h1>Product Management</h1>
</div>

<section class="management-stack">
    <div class="panel-note">
        <h2>Listing Review</h2>
        <p class="muted">Products are created by farmers. Admins can monitor listings and remove inappropriate or invalid products.</p>
    </div>

    <div class="table-box">
        <form class="filters" method="get">
            <input name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="category">
                <option value="0">All Categories</option>
                <?php mysqli_data_seek($categories, 0); while ($cat = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $cat["id"]; ?>" <?php echo $category_filter === (int) $cat["id"] ? "selected" : ""; ?>><?php echo htmlspecialchars($cat["name"]); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Filter</button>
        </form>
        <div class="table-scroll">
            <table class="products-table">
                <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Action</th></tr>
                <?php while ($product = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td><?php if ($product["image"]): ?><img class="thumb" src="../<?php echo htmlspecialchars($product["image"]); ?>" alt=""></td><?php else: ?><td><span class="muted">No image</span></td><?php endif; ?>
                        <td><?php echo htmlspecialchars($product["name"]); ?></td>
                        <td><?php echo htmlspecialchars($product["category_name"] ?? ""); ?></td>
                        <td>Rs. <?php echo number_format($product["price"], 2); ?></td>
                        <td><span class="badge <?php echo $product["stock_quantity"] == 0 ? "stop" : ($product["stock_quantity"] <= 5 ? "warn" : "ok"); ?>"><?php echo $product["stock_quantity"] . " " . htmlspecialchars($product["unit_type"]); ?></span></td>
                        <td><?php echo htmlspecialchars($product["status"]); ?></td>
                        <td class="actions">
                            <a class="btn small danger" href="products.php?delete=<?php echo $product["id"]; ?>" onclick="return confirm('Remove this listing from the platform?')">Remove</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
