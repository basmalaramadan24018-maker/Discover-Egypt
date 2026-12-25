<?php
$pageTitle = $pageTitle ?? "Administration";
$basePath = "../";
include "../inc/header.php";
?>
<div class="container my-4">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="btn btn-outline-dark" href="index.php">Dashboard</a>
        <a class="btn btn-outline-dark" href="categories.php">Categories</a>
        <a class="btn btn-outline-dark" href="add_category.php">Add Category</a>
        <a class="btn btn-outline-dark" href="posts.php">Manage Posts</a>
        <a class="btn btn-egypt" href="add_post.php">Add Post</a>
    </div>
