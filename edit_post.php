<?php
$base = '../';
require '../includes/db.php';

$message = '';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: posts.php");
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'published';
    $image = trim($_POST['image'] ?? '');

    if ($title && $content && $category > 0 &&
        in_array($status, ['published', 'draft'], true)) {

        $stmt = $pdo->prepare(
            "UPDATE posts
             SET title = ?, content = ?, category_id = ?, status = ?, image = ?
             WHERE id = ?"
        );

        $stmt->execute([$title, $content, $category, $status, $image, $id]);
        $message = "Post updated successfully.";

        $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch();
    }
}

require '../includes/header.php';
require '../includes/sidebar.php';
?>

    <h1>Edit Post</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">
        <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">

        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control mb-3"
               value="<?= e($post['title']) ?>" required>

        <label class="form-label">Content</label>
        <textarea name="content" class="form-control mb-3" rows="5" required><?= e($post['content']) ?></textarea>

        <label class="form-label">Category</label>
        <select name="category_id" class="form-select mb-3" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>" <?= $category['id'] == $post['category_id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="form-label">Image Path</label>
        <input type="text" name="image" class="form-control mb-3"
               value="<?= e($post['image']) ?>" placeholder="images/pyramids.jpg">


        <label class="form-label">Status</label>
        <select name="status" class="form-select mb-3">
            <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>

        <button class="btn btn-dark">Update Post</button>
        <a href="posts.php" class="btn btn-secondary">Cancel</a>
    </form>
</main>
</div>
</div>

<?php require '../includes/footer.php'; ?>
