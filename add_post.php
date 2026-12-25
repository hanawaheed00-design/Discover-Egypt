<?php
$base = '../';
require '../includes/db.php';

$message = '';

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
            "INSERT INTO posts (title, content, category_id, status, image)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([$title, $content, $category, $status, $image]);
        $message = "Post added successfully.";
    }
}

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<h1>Add New Post</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">

        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control mb-3" required>

        <label class="form-label">Content</label>
        <textarea name="content" class="form-control mb-3" rows="5" required></textarea>

        <label class="form-label">Category</label>
        <select name="category_id" class="form-select mb-3" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="form-label">Image Path</label>
        <input type="text" name="image" class="form-control mb-3"
               placeholder="images/pyramids.jpg">

    

        <label class="form-label">Status</label>
        <select name="status" class="form-select mb-3">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>

        <button class="btn btn-dark">Save Post</button>
    </form>
        </main>
    </div>
</div>

<?php require '../includes/footer.php'; ?>