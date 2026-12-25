
<?php
require "../inc/db.php";

$pageTitle = "Manage Posts";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && filter_var($_POST['delete_id'], FILTER_VALIDATE_INT)) {
    $deleteStatement = $pdo->prepare("DELETE FROM posts WHERE id = :id");
    $deleteStatement->execute(['id' => $_POST['delete_id']]);

    header("Location: posts.php?deleted=1");
    exit;
}

include "header.php";

$posts = $pdo->query("SELECT posts.id, posts.title, posts.image, posts.status, categories.name AS category_name
                      FROM posts INNER JOIN categories ON posts.category_id = categories.id
                      ORDER BY posts.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-panel">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h1 class="section-title">Manage Posts</h1>
        <a href="add_post.php" class="btn btn-egypt">Add Post</a>
    </div>

    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success">Post added successfully.</div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Post deleted successfully.</div>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Post updated successfully.</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($posts as $post): ?>

                    <?php
                    $image = !empty($post['image']) ? $post['image'] : 'slide-2.jpg';

                    if (file_exists("../uploads/" . $image)) {
                        $imagePath = "../uploads/" . $image;
                    } else {
                        $imagePath = "../images/" . $image;
                    }
                    ?>

                    <tr>

                        <td>
                            <img src="<?= htmlspecialchars($imagePath) ?>"
                                 alt="Post Image"
                                 width="80"
                                 height="60"
                                 style="object-fit: cover; border-radius: 5px;">
                        </td>

                        <td><?= htmlspecialchars($post['title']) ?></td>

                        <td><?= htmlspecialchars($post['category_name']) ?></td>

                        <td><?= htmlspecialchars($post['status']) ?></td>

                        <td>
                            <a href="view_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-info">View</a>

                            <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-warning">Edit</a>

                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                <input type="hidden" name="delete_id" value="<?= $post['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (count($posts) === 0): ?>
                    <tr>
                        <td colspan="5">No posts have been added.</td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

<?php include "footer.php"; ?>
