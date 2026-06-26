<?php
$page_title = "Categories";
require_once __DIR__ . "/includes/config.php";
require_login();

$edit_category = null;

if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: categories.php");
    exit;
}

if (isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];
    $stmt = mysqli_prepare($conn, "SELECT * FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit_category = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    $name = trim($_POST["name"]);

    if ($id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE categories SET name = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $name, $id);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $name);
    }

    mysqli_stmt_execute($stmt);
    header("Location: categories.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/sidebar.php";
?>
<div class="page-head"><h1>Category Management</h1></div>
<section class="two-col">
    <div class="form-box">
        <h2><?php echo $edit_category ? "Edit Category" : "Add Category"; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $edit_category["id"] ?? 0; ?>">
            <label>Category Name</label>
            <input name="name" value="<?php echo htmlspecialchars($edit_category["name"] ?? ""); ?>" required>
            <button type="submit">Save Category</button>
        </form>
    </div>
    <div class="table-box">
        <table>
            <tr><th>Name</th><th>Actions</th></tr>
            <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($category["name"]); ?></td>
                    <td class="actions">
                        <a class="btn small secondary" href="categories.php?edit=<?php echo $category["id"]; ?>">Edit</a>
                        <a class="btn small danger" href="categories.php?delete=<?php echo $category["id"]; ?>" onclick="return confirm('Delete this category?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</section>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
