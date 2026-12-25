
<?php
require "../inc/db.php";

$pageTitle = "Edit Post";
$error = "";

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid post ID.");
}

$id = $_GET['id'];

$statement = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$statement->execute(['id' => $id]);
$post = $statement->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

$title = $post['title'];
$content = $post['content'];
$categoryId = $post['category_id'];
$status = $post['status'];
$image = $post['image'];

$categories = $pdo->query(
    "SELECT id, name FROM categories ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

if (!empty($image) && file_exists("../uploads/" . $image)) {
    $imagePath = "../uploads/" . $image;
} elseif (!empty($image) && file_exists("../images/" . $image)) {
    $imagePath = "../images/" . $image;
} else {
    $imagePath = "../images/slide-2.jpg";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? "");
    $content = trim($_POST['content'] ?? "");
    $categoryId = $_POST['category_id'] ?? "";
    $status = $_POST['status'] ?? "";

    $validCategory = false;

    foreach ($categories as $category) {
        if ((string)$category['id'] === (string)$categoryId) {
            $validCategory = true;
            break;
        }
    }

    if (
        $title === "" ||
        $content === "" ||
        !$validCategory ||
        !in_array($status, ['published', 'draft'], true)
    ) {
        $error = "Please complete all fields correctly.";

    } else {

        $newImage = $image;

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";

            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $error = "Image size must not exceed 5 MB.";

            } else {

                $imageInfo = getimagesize($_FILES['image']['tmp_name']);

                if ($imageInfo === false) {
                    $error = "Please choose a valid image.";

                } else {

                    $allowedTypes = [
                        IMAGETYPE_JPEG => "jpg",
                        IMAGETYPE_PNG => "png",
                        IMAGETYPE_GIF => "gif",
                        IMAGETYPE_WEBP => "webp"
                    ];

                    $imageType = $imageInfo[2];

                    if (!isset($allowedTypes[$imageType])) {
                        $error = "Only JPG, PNG, GIF and WEBP images are allowed.";

                    } else {

                        $newImage = basename($_FILES['image']['name']);
                        $newImagePath = "../uploads/" . $newImage;

                        if (file_exists($newImagePath)) {
                            $error = "An image with this name already exists. Please rename your image.";

                        } elseif (
                            move_uploaded_file(
                                $_FILES['image']['tmp_name'],
                                $newImagePath
                            )
                        ) {
                           
                        } else {
                            $error = "Image upload failed.";
                        }
                    }
                }
            }
        }

        if ($error === "") {

            $update = $pdo->prepare(
                "UPDATE posts
                 SET title = :title,
                     content = :content,
                     image = :image,
                     category_id = :category_id,
                     status = :status
                 WHERE id = :id"
            );

            $update->execute([
                'title' => $title,
                'content' => $content,
                'image' => $newImage,
                'category_id' => $categoryId,
                'status' => $status,
                'id' => $id
            ]);

            header("Location: posts.php?updated=1");
            exit;
        }
    }
}

include "header.php";
?>

<div class="admin-panel">

    <h1 class="section-title">Edit Post</h1>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label for="title" class="form-label">Post Title</label>
            <input
                type="text"
                class="form-control"
                id="title"
                name="title"
                value="<?= htmlspecialchars($title) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Post Content</label>
            <textarea
                class="form-control"
                id="content"
                name="content"
                rows="6"
                required
            ><?= htmlspecialchars($content) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label>
            <div>
                <img
                    src="<?= htmlspecialchars($imagePath) ?>"
                    alt="<?= htmlspecialchars($title) ?>"
                    style="width: 180px; height: 120px; object-fit: cover; border-radius: 8px;"
                >
            </div>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Choose a New Image (Optional)</label>
            <input
                type="file"
                class="form-control"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.gif,.webp"
            >
            <small class="text-muted">
                Leave this field empty to keep the current image.
                Maximum size: 5 MB.
            </small>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select
                class="form-select"
                id="category_id"
                name="category_id"
                required
            >
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= $category['id'] ?>"
                        <?= (string)$categoryId === (string)$category['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>
                    Published
                </option>

                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>
                    Draft
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-egypt">Update Post</button>

        <a href="posts.php" class="btn btn-secondary">Cancel</a>

    </form>

</div>

<?php include "footer.php"; ?>
