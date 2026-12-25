
<?php
require "inc/db.php";

$pageTitle = "Discover Egypt";
$basePath = "";

$sql = "SELECT posts.id, posts.title, posts.content, posts.image, posts.created_at,
               categories.name AS category_name
        FROM posts
        INNER JOIN categories ON posts.category_id = categories.id
        WHERE posts.status = 'published'
        ORDER BY posts.created_at DESC";

$posts = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

include "inc/header.php";
?>

<header class="hero">
    <div class="container">
        <div class="hero-kicker">A journey through time</div>

        <h1>DISCOVER<br>THE SOUL OF EGYPT</h1>

        <p>
            From timeless monuments to the sparkling shores of the Red Sea,
            explore the places that make Egypt unforgettable.
        </p>

        <a href="#destinations" class="btn btn-egypt mt-3">
            Explore Destinations
        </a>
    </div>
</header>

<main class="container" id="destinations">

    <section class="intro">
        <div class="eyebrow">Explore • Experience • Remember</div>

        <h2 class="section-title mt-2">Iconic Places of Egypt</h2>

        <p>Find inspiration for your next Egyptian adventure.</p>
    </section>

    <div class="row g-4 pb-5">

        <?php if (count($posts) > 0): ?>

            <?php foreach ($posts as $post): ?>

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

                <div class="col-md-6 col-lg-4">

                    <article class="card post-card">

                        <img
                            src="<?= htmlspecialchars($imagePath) ?>"
                            alt="<?= htmlspecialchars($post['title']) ?>"
                        >

                        <div class="card-body">

                            <span class="category-pill">
                                <?= htmlspecialchars($post['category_name']) ?>
                            </span>

                            <h3 class="card-title">
                                <?= htmlspecialchars($post['title']) ?>
                            </h3>

                            <p class="card-text">
                                <?= htmlspecialchars(substr($post['content'], 0, 135)) ?>...
                            </p>

                            <a
                                class="btn btn-egypt"
                                href="details.php?id=<?= (int)$post['id'] ?>"
                            >
                                Discover More
                            </a>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <p class="alert alert-info">
                    There are no published posts yet.
                </p>
            </div>

        <?php endif; ?>

    </div>

</main>

<?php include "inc/footer.php"; ?>
