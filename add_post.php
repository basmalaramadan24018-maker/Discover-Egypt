
<?php
require "../inc/db.php";

$pageTitle = "Add Post";
$error = "";

$title = "";
$content = "";
$categoryId = "";
$status = "published";

$categories = $pdo->query(
    "SELECT id, name FROM categories ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? "");
    $content = trim($_POST['content'] ?? "");
    $categoryId = $_POST['category_id'] ?? "";
    $status = $_POST['status'] ?? "published";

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

    } elseif (
        !isset($_FILES['image']) ||
        $_FILES['image']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = "Please choose an image.";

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

                $imageName = basename($_FILES['image']['name']);
                $imagePath = "../uploads/" . $imageName;

                if (file_exists($imagePath)) {
                    $error = "An image with this name already exists. Please rename your image.";

                } else {

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {

                        $statement = $pdo->prepare(
                            "INSERT INTO posts (title, content, image, category_id, status)
                             VALUES (:title, :content, :image, :category_id, :status)"
                        );

                        $statement->execute([
                            'title' => $title,
                            'content' => $content,
                            'image' => $imageName,
                            'category_id' => $categoryId,
                            'status' => $status
                        ]);

                        header("Location: posts.php?added=1");
                        exit;

                    } else {
                        $error = "Image upload failed.";
                    }
                }
            }
        }
    }
}

include "header.php";
?>

<div class="admin-panel">

    <h1 class="section-title">Add New Post</h1>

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
            <label for="image" class="form-label">Post Image</label>
            <input
                type="file"
                class="form-control"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.gif,.webp"
                required
            >
            <small class="text-muted">Maximum image size: 5 MB.</small>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select
                class="form-select"
                id="category_id"
                name="category_id"
                required
            >
                <option value="">Choose a category</option>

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

        <button type="submit" class="btn btn-egypt">Save Post</button>

        <a href="posts.php" class="btn btn-secondary">Cancel</a>

    </form>

</div>

<?php include "footer.php"; ?>
