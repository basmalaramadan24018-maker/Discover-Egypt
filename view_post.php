
<?php
require "../inc/db.php";

$pageTitle = "View Post";

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid post ID.");
}

$statement = $pdo->prepare(
    "SELECT posts.*, categories.name AS category_name
     FROM posts
     INNER JOIN categories ON posts.category_id = categories.id
     WHERE posts.id = :id"
);

$statement->execute(['id' => $_GET['id']]);
$post = $statement->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

$image = !empty($post['image']) ? $post['image'] : 'slide-2.jpg';

if (file_exists("../uploads/" . $image)) {
    $imagePath = "../uploads/" . $image;
} else {
    $imagePath = "../images/" . $image;
}

include "header.php";
?>

<div class="admin-panel">

    <h1 class="section-title">Post Details</h1>

    <h2><?= htmlspecialchars($post['title']) ?></h2>

    <div class="mb-4">
        <strong>Post Image:</strong>
        <br>

        <img
            src="<?= htmlspecialchars($imagePath) ?>"
            alt="<?= htmlspecialchars($post['title']) ?>"
            style="width: 100%; max-width: 450px; height: 280px; object-fit: cover; border-radius: 10px; margin-top: 10px;"
        >
    </div>

    <p>
        <strong>Category:</strong>
        <?= htmlspecialchars($post['category_name']) ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?= htmlspecialchars($post['status']) ?>
    </p>

    <p>
        <strong>Created At:</strong>
        <?= htmlspecialchars($post['created_at']) ?>
    </p>

    <p>
        <strong>Content:</strong>
    </p>

    <div class="p-3 bg-light rounded" style="white-space: pre-line;">
        <?= htmlspecialchars($post['content']) ?>
    </div>

    <a
        href="edit_post.php?id=<?= (int)$post['id'] ?>"
        class="btn btn-warning mt-3"
    >
        Edit
    </a>

    <a href="posts.php" class="btn btn-secondary mt-3">
        Back to Posts
    </a>

</div>

<?php include "footer.php"; ?>
