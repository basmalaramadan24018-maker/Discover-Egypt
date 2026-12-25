<?php
require "../inc/db.php";
$pageTitle = "Categories";
include "header.php";
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="admin-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2"><h1 class="section-title">Categories</h1><a href="add_category.php" class="btn btn-egypt">Add Category</a></div>
    <?php if (isset($_GET['added'])): ?><div class="alert alert-success">Category added successfully.</div><?php endif; ?>
    <div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>ID</th><th>Category Name</th></tr></thead><tbody>
    <?php foreach ($categories as $category): ?>
        <tr><td><?= $category['id'] ?></td><td><?= htmlspecialchars($category['name']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</div>
<?php include "footer.php"; ?>
