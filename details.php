
<?php
require "inc/db.php";

$pageTitle = "Destination Details";
$basePath = "";

if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {

    $statement = $pdo->prepare(
        "SELECT posts.title, posts.content, posts.image, posts.created_at,
                categories.name AS category_name
         FROM posts
         INNER JOIN categories ON posts.category_id = categories.id
         WHERE posts.id = :id AND posts.status = 'published'"
    );

    $statement->execute(['id' => $_GET['id']]);

    $post = $statement->fetch(PDO::FETCH_ASSOC);
}

include "inc/header.php";
?>

<main class="container my-5">

    <div class="content-panel">

        <?php if (isset($post) && $post): ?>

            <?php
            $image = !empty($post['image'])
                ? $post['image']
                : 'slide-2.jpg';

            if (file_exists("uploads/" . $image)) {
                $imagePath = "uploads/" . $image;
            } else {
                $imagePath = "images/" . $image;
            }
            ?>

            <span class="category-pill">
                <?= htmlspecialchars($post['category_name']) ?>
            </span>

            <h1 class="section-title mt-3">
                <?= htmlspecialchars($post['title']) ?>
            </h1>

            <p class="text-muted">
                Added: <?= htmlspecialchars($post['created_at']) ?>
            </p>

            <img
                class="detail-image"
                src="<?= htmlspecialchars($imagePath) ?>"
                alt="<?= htmlspecialchars($post['title']) ?>"
            >

            <p class="fs-5" style="white-space:pre-line;line-height:2">
                <?= htmlspecialchars($post['content']) ?>
            </p>

            <a href="index.php" class="btn btn-egypt mt-3">
                Back to Destinations
            </a>

        <?php else: ?>

            <div class="alert alert-warning">
                The requested destination was not found.
            </div>

            <a href="index.php" class="btn btn-egypt">
                Back to Home
            </a>

        <?php endif; ?>

    </div>

</main>

<?php include "inc/footer.php"; ?>
