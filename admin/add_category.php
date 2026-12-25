<?php
require "../inc/db.php";
$pageTitle = "Add Category";
$error = "";
$name = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? "");
    if ($name === "") {
        $error = "Please enter a category name.";
    } else {
        $statement = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
        $statement->execute(['name' => $name]);
        header("Location: categories.php?added=1");
        exit;
    }
}
include "header.php";
?>
<div class="admin-panel">
    <h1 class="section-title">Add Category</h1>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3"><label for="name" class="form-label">Category Name</label><input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required></div>
        <button type="submit" class="btn btn-egypt">Save Category</button>
        <a href="categories.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include "footer.php"; ?>
