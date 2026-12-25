<?php
require "../inc/db.php";
$pageTitle = "Admin Dashboard";
include "header.php";
$categoriesCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$postsCount = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
?>
<div class="admin-panel">
    <h1 class="section-title">Administration</h1>
    <p class="text-muted">Manage the categories and posts displayed on Discover Egypt.</p>
    <div class="row g-3 mt-2">
        <div class="col-md-6"><div class="p-4 rounded bg-light"><h2 class="h5">Categories</h2><p class="display-6 mb-0"><?= $categoriesCount ?></p><a href="categories.php">View categories</a></div></div>
        <div class="col-md-6"><div class="p-4 rounded bg-light"><h2 class="h5">Posts</h2><p class="display-6 mb-0"><?= $postsCount ?></p><a href="posts.php">Manage posts</a></div></div>
    </div>
    <p class="alert alert-warning mt-4 mb-0">For local school-project use only. Do not publish this administration section online without adding administrator protection.</p>
</div>
<?php include "footer.php"; ?>
